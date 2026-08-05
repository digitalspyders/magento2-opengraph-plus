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

namespace DigitalSpyders\OpenGraphPlus\Plugin\Ui\DataProvider;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Base plugin that injects OpenGraph Plus metadata into an existing UI form data provider's result.
 *
 * Concrete subclasses set the entity type and request field name.
 */
abstract class AbstractOpenGraphDataProviderPlugin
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
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @param MetadataRepositoryInterface $metadataRepository
     * @param RequestInterface $request
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        MetadataRepositoryInterface $metadataRepository,
        RequestInterface $request,
        StoreManagerInterface $storeManager
    ) {
        $this->metadataRepository = $metadataRepository;
        $this->request = $request;
        $this->storeManager = $storeManager;
    }

    /**
     * The entity type this plugin handles (product, category, cms_page).
     *
     * @return string
     */
    abstract protected function getEntityType(): string;

    /**
     * The request parameter name that holds the entity ID.
     *
     * @return string
     */
    abstract protected function getRequestFieldName(): string;

    /**
     * The data scope key under which form fields live in the provider result
     * (e.g. 'product' for the product form). Null means the data is flat.
     *
     * @return string|null
     */
    protected function getDataScope(): ?string
    {
        return null;
    }

    /**
     * Inject OG metadata into the data provider result after it loads.
     *
     * @param \Magento\Ui\DataProvider\AbstractDataProvider $subject
     * @param array $result
     * @return array
     */
    public function afterGetData(\Magento\Ui\DataProvider\AbstractDataProvider $subject, array $result): array
    {
        $entityId = $this->request->getParam($this->getRequestFieldName());
        if (!$entityId) {
            return $result;
        }

        $entityId = (int) $entityId;
        $storeId = (int) ($this->request->getParam('store') ?? 0);
        $entityType = $this->getEntityType();

        $ogData = [
            'og_title' => null,
            'og_description' => null,
            'og_image' => null,
            'og_image_alt' => null,
            'og_site_name' => null,
            'twitter_card' => null,
            'twitter_title' => null,
            'twitter_description' => null,
            'twitter_image' => null,
            'twitter_image_alt' => null,
        ];

        // Try store-specific record first, then default scope.
        try {
            $metadata = $this->metadataRepository->get($entityType, $entityId, $storeId);
            $ogData = $this->extractData($metadata);
        } catch (NoSuchEntityException $e) {
            if ($storeId > 0) {
                try {
                    $metadata = $this->metadataRepository->get($entityType, $entityId, 0);
                    $ogData = $this->extractData($metadata);
                } catch (NoSuchEntityException $e2) {
                    // No metadata — leave nulls.
                }
            }
        }

        // Merge OG fields into the existing result, keyed by entity ID.
        $scope = $this->getDataScope();
        if ($scope !== null) {
            if (isset($result[$entityId][$scope]) && is_array($result[$entityId][$scope])) {
                $result[$entityId][$scope] = array_merge($result[$entityId][$scope], $ogData);
            } else {
                $result[$entityId][$scope] = $ogData;
            }
        } elseif (isset($result[$entityId]) && is_array($result[$entityId])) {
            $result[$entityId] = array_merge($result[$entityId], $ogData);
        } else {
            $result[$entityId] = $ogData;
        }

        return $result;
    }

    /**
     * Extract form data from a metadata entity.
     *
     * @param MetadataInterface $metadata
     * @return array
     */
    private function extractData(MetadataInterface $metadata): array
    {
        return [
            'og_title' => $metadata->getOgTitle(),
            'og_description' => $metadata->getOgDescription(),
            'og_image' => $this->prepareImageValue($metadata->getOgImage()),
            'og_image_alt' => $metadata->getOgImageAlt(),
            'og_site_name' => $metadata->getOgSiteName(),
            'twitter_card' => $metadata->getTwitterCard(),
            'twitter_title' => $metadata->getTwitterTitle(),
            'twitter_description' => $metadata->getTwitterDescription(),
            'twitter_image' => $this->prepareImageValue($metadata->getTwitterImage()),
            'twitter_image_alt' => $metadata->getTwitterImageAlt(),
        ];
    }

    /**
     * Convert a stored image path into the array format the imageUploader
     * component needs to render an existing image preview.
     *
     * The 'type' field is required so the file-uploader component classifies
     * the file as an image (type containing 'image') — otherwise it renders a
     * document placeholder, skips fetching the file size, and shows
     * "NaN undefined" in the preview metadata.
     *
     * @param string|null $path
     * @return array|null
     */
    private function prepareImageValue(?string $path): ?array
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            $url = $path;
        } else {
            try {
                $url = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
                    . 'opengraph_plus/' . ltrim($path, '/');
            } catch (\Exception $e) {
                return null;
            }
        }

        return [[
            'name' => basename($path),
            'url' => $url,
            'type' => $this->getMimeType(basename($path)),
        ]];
    }

    /**
     * Resolve a MIME type from the file extension.
     *
     * @param string $filename
     * @return string
     */
    private function getMimeType(string $filename): string
    {
        $extension = strtolower((string) pathinfo($filename, PATHINFO_EXTENSION));
        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];

        return $map[$extension] ?? 'image/jpeg';
    }
}
