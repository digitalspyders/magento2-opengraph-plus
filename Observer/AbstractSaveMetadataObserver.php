<?php
/**
 * Digital Spyders - OpenGraph Plus
 *
 * @category  DigitalSpyders
 * @package   DigitalSpyders_OpenGraphPlus
 * @author    Digital Spyders Development Team
 * @copyright Copyright (c) 2026 Digital Spyders
 */

declare(strict_types=1);

namespace DigitalSpyders\OpenGraphPlus\Observer;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface;
use DigitalSpyders\OpenGraphPlus\Model\Config;
use DigitalSpyders\OpenGraphPlus\Model\ImageUploader;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;

/**
 * Base observer that persists OpenGraph Plus metadata when an entity is saved in the admin.
 *
 * Concrete subclasses set the entity type and extract the entity ID + OG data from the request.
 */
abstract class AbstractSaveMetadataObserver implements ObserverInterface
{
    /**
     * @var MetadataRepositoryInterface
     */
    protected $metadataRepository;

    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var Config
     */
    protected $config;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var ImageUploader
     */
    protected $imageUploader;

    /**
     * @param MetadataRepositoryInterface $metadataRepository
     * @param RequestInterface $request
     * @param Config $config
     * @param LoggerInterface $logger
     * @param ImageUploader $imageUploader
     */
    public function __construct(
        MetadataRepositoryInterface $metadataRepository,
        RequestInterface $request,
        Config $config,
        LoggerInterface $logger,
        ImageUploader $imageUploader
    ) {
        $this->metadataRepository = $metadataRepository;
        $this->request = $request;
        $this->config = $config;
        $this->logger = $logger;
        $this->imageUploader = $imageUploader;
    }

    /**
     * The entity type this observer handles.
     *
     * @return string
     */
    abstract protected function getEntityType(): string;

    /**
     * Extract the entity ID from the observer event.
     *
     * @param Observer $observer
     * @return int
     */
    abstract protected function getEntityId(Observer $observer): int;

    /**
     * The POST key under which the form data is submitted (e.g. 'product', 'category', 'page').
     *
     * @return string
     */
    abstract protected function getPostKey(): string;

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer): void
    {
        $postData = $this->request->getPostValue();
        if (!$postData) {
            return;
        }

        $postKey = $this->getPostKey();
        $ogData = null;

        // Fields are submitted under the form's POST key (e.g. product[og_title]);
        // category and CMS page forms post their data flat at the root.
        // Check if any OG field is present in the POST data. Only the manual
        // OG/Twitter fields are considered — the hidden bookkeeping fields are
        // derived from the event/request and are ignored here.
        $ogFields = [
            'og_title', 'og_description', 'og_image', 'og_image_alt', 'og_site_name',
            'twitter_card', 'twitter_title', 'twitter_description',
            'twitter_image', 'twitter_image_alt',
        ];

        $candidates = [];
        if (isset($postData[$postKey]['opengraph_plus'])
            && is_array($postData[$postKey]['opengraph_plus'])) {
            $candidates[] = $postData[$postKey]['opengraph_plus'];
        }
        if (isset($postData['opengraph_plus']) && is_array($postData['opengraph_plus'])) {
            $candidates[] = $postData['opengraph_plus'];
        }
        if (isset($postData[$postKey]) && is_array($postData[$postKey])) {
            $candidates[] = $postData[$postKey];
        }
        // Flat POST fallback (category and CMS page forms).
        $candidates[] = $postData;

        foreach ($candidates as $candidate) {
            $candidateData = [];
            foreach ($ogFields as $field) {
                if (array_key_exists($field, $candidate)) {
                    $candidateData[$field] = $candidate[$field];
                }
            }
            if ($candidateData !== []) {
                $ogData = $candidateData;
                break;
            }
        }

        if ($ogData === null) {
            return;
        }

        $entityId = $this->getEntityId($observer);
        if ($entityId === 0) {
            $this->logger->debug('[OpenGraphPlus] No entity ID, skipping metadata save');
            return;
        }

        $entityType = $this->getEntityType();
        $storeId = (int) ($this->request->getParam('store') ?? 0);

        $this->logger->debug(
            "[OpenGraphPlus] Saving {$entityType} #{$entityId} store #{$storeId}: " . json_encode($ogData)
        );

        // Validate in strict mode before persisting.
        if ($this->config->isStrictMode($storeId)) {
            $this->validateStrict($ogData, $storeId);
        }

        // Process image fields — fileUploader returns an array on new upload, or a string path.
        $ogData = $this->processImageField($ogData, 'og_image');
        $ogData = $this->processImageField($ogData, 'twitter_image');

        try {
            $this->saveMetadata($entityType, $entityId, $storeId, $ogData);
        } catch (CouldNotSaveException $e) {
            throw new LocalizedException(
                __('Failed to save OpenGraph metadata: %1', $e->getMessage()),
                $e
            );
        }
    }

    /**
     * Process an image field from the imageUploader component.
     *
     * On a new upload the component posts an array of file objects with a 'file'
     * key pointing at the tmp directory — the file is moved to the final path.
     * On re-save of an existing image it posts the preview data (a 'name' key),
     * which is kept as-is. An empty value clears the field.
     *
     * @param array $ogData
     * @param string $fieldName
     * @return array
     */
    private function processImageField(array $ogData, string $fieldName): array
    {
        if (!isset($ogData[$fieldName])) {
            return $ogData;
        }

        $value = $ogData[$fieldName];

        if (is_array($value)) {
            if (empty($value)) {
                $ogData[$fieldName] = null;
                return $ogData;
            }
            $first = reset($value);
            if (is_array($first) && isset($first['file'])) {
                // New upload sitting in the tmp directory — move it to the final path.
                try {
                    $ogData[$fieldName] = $this->imageUploader->moveFileFromTmp((string) $first['file']);
                } catch (\Exception $e) {
                    $this->logger->error(
                        '[OpenGraphPlus] Failed to move uploaded image from tmp: ' . $e->getMessage()
                    );
                    $ogData[$fieldName] = null;
                }
            } elseif (is_array($first) && isset($first['name'])) {
                // Existing image preview — keep the stored path.
                $ogData[$fieldName] = (string) $first['name'];
            } elseif (is_string($first)) {
                $ogData[$fieldName] = $first;
            } else {
                $ogData[$fieldName] = null;
            }
            return $ogData;
        }

        // String path or empty.
        if ($value === '' || $value === '[]') {
            $ogData[$fieldName] = null;
        }

        return $ogData;
    }

    /**
     * Save or update the metadata record.
     *
     * @param string $entityType
     * @param int $entityId
     * @param int $storeId
     * @param array $ogData
     * @return void
     */
    private function saveMetadata(string $entityType, int $entityId, int $storeId, array $ogData): void
    {
        // Check if all manual fields are empty — if so, delete any existing record.
        $hasData = $this->hasManualData($ogData);
        if (!$hasData) {
            try {
                $this->metadataRepository->deleteByEntity($entityType, $entityId);
            } catch (\Exception $e) {
                // Ignore — nothing to delete.
            }
            return;
        }

        // Try to load existing record for this store, or create new.
        try {
            $metadata = $this->metadataRepository->get($entityType, $entityId, $storeId);
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            $metadata = $this->metadataRepository->create();
            $metadata->setEntityType($entityType);
            $metadata->setEntityId($entityId);
            $metadata->setStoreId($storeId);
        }

        $metadata->setOgTitle($this->nullableString($ogData['og_title'] ?? null));
        $metadata->setOgDescription($this->nullableString($ogData['og_description'] ?? null));
        $metadata->setOgImage($this->nullableString($ogData['og_image'] ?? null));
        $metadata->setOgImageAlt($this->nullableString($ogData['og_image_alt'] ?? null));
        $metadata->setOgSiteName($this->nullableString($ogData['og_site_name'] ?? null));
        $metadata->setTwitterCard($this->nullableString($ogData['twitter_card'] ?? null));
        $metadata->setTwitterTitle($this->nullableString($ogData['twitter_title'] ?? null));
        $metadata->setTwitterDescription($this->nullableString($ogData['twitter_description'] ?? null));
        $metadata->setTwitterImage($this->nullableString($ogData['twitter_image'] ?? null));
        $metadata->setTwitterImageAlt($this->nullableString($ogData['twitter_image_alt'] ?? null));

        $this->metadataRepository->save($metadata);
    }

    /**
     * Check if any manual OG field has a non-empty value.
     *
     * @param array $ogData
     * @return bool
     */
    private function hasManualData(array $ogData): bool
    {
        $fields = [
            'og_title', 'og_description', 'og_image', 'og_image_alt', 'og_site_name',
            'twitter_card', 'twitter_title', 'twitter_description', 'twitter_image', 'twitter_image_alt',
        ];
        foreach ($fields as $field) {
            $value = $ogData[$field] ?? null;
            if ($value !== null && $value !== '' && $value !== '[]') {
                return true;
            }
        }
        return false;
    }

    /**
     * Convert a value to a nullable string (empty string becomes null).
     *
     * @param mixed $value
     * @return string|null
     */
    private function nullableString($value): ?string
    {
        if ($value === null || $value === '' || $value === '[]') {
            return null;
        }
        return (string) $value;
    }

    /**
     * Validate OG data in strict mode. Throws if limits are exceeded.
     *
     * @param array $ogData
     * @param int $storeId
     * @return void
     * @throws LocalizedException
     */
    private function validateStrict(array $ogData, int $storeId): void
    {
        $titleMax = $this->config->getTitleMaxLength($storeId);
        $descMax = $this->config->getDescriptionMaxLength($storeId);

        $ogTitle = $ogData['og_title'] ?? '';
        $ogDescription = $ogData['og_description'] ?? '';
        $twitterTitle = $ogData['twitter_title'] ?? '';
        $twitterDescription = $ogData['twitter_description'] ?? '';

        if ($ogTitle && mb_strlen($ogTitle) > $titleMax) {
            throw new LocalizedException(
                __('Open Graph title exceeds the maximum length of %1 characters.', $titleMax)
            );
        }
        if ($ogDescription && mb_strlen($ogDescription) > $descMax) {
            throw new LocalizedException(
                __('Open Graph description exceeds the maximum length of %1 characters.', $descMax)
            );
        }
        if ($twitterTitle && mb_strlen($twitterTitle) > $titleMax) {
            throw new LocalizedException(
                __('Twitter title exceeds the maximum length of %1 characters.', $titleMax)
            );
        }
        if ($twitterDescription && mb_strlen($twitterDescription) > $descMax) {
            throw new LocalizedException(
                __('Twitter description exceeds the maximum length of %1 characters.', $descMax)
            );
        }
    }
}
