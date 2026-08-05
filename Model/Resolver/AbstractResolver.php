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

namespace DigitalSpyders\OpenGraphPlus\Model\Resolver;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface;
use DigitalSpyders\OpenGraphPlus\Model\Config;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Base resolver with shared fallback logic for all entity types.
 */
abstract class AbstractResolver implements MetadataResolverInterface, ArgumentInterface
{
    /**
     * @var MetadataRepositoryInterface
     */
    protected $metadataRepository;

    /**
     * @var Config
     */
    protected $config;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * @param MetadataRepositoryInterface $metadataRepository
     * @param Config $config
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param UrlInterface $urlBuilder
     */
    public function __construct(
        MetadataRepositoryInterface $metadataRepository,
        Config $config,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        UrlInterface $urlBuilder
    ) {
        $this->metadataRepository = $metadataRepository;
        $this->config = $config;
        $this->storeManager = $storeManager;
        $this->request = $request;
        $this->urlBuilder = $urlBuilder;
    }

    /**
     * The entity type this resolver handles.
     *
     * @return string
     */
    abstract protected function getEntityType(): string;

    /**
     * Get the entity ID from the current request context.
     *
     * @return int
     */
    abstract protected function getEntityId(): int;

    /**
     * Get the entity's default name (for title fallback).
     *
     * @return string|null
     */
    abstract protected function getEntityName(): ?string;

    /**
     * Get the entity's default description (for description fallback).
     *
     * @return string|null
     */
    abstract protected function getEntityDescription(): ?string;

    /**
     * Get the entity's default image URL (for image fallback).
     *
     * @return string|null
     */
    abstract protected function getEntityImage(): ?string;

    /**
     * Get the canonical URL for the current page.
     *
     * @return string|null
     */
    abstract protected function getCanonicalUrl(): ?string;

    /**
     * Get the OG type for this entity.
     *
     * @return string
     */
    abstract protected function getOgType(): string;

    /**
     * @inheritDoc
     */
    public function resolve(int $storeId): ResolvedMetadata
    {
        $metadata = new ResolvedMetadata();
        $entityId = $this->getEntityId();

        if ($entityId === 0) {
            return $metadata;
        }

        // Set the OG type.
        $metadata->set('og_type', $this->getOgType());

        // Set the canonical URL.
        $url = $this->getCanonicalUrl();
        if ($url) {
            $metadata->set('og_url', $url);
        }

        // Load manual metadata (store-specific, then default scope).
        $manual = $this->loadManualMetadata($this->getEntityType(), $entityId, $storeId);

        // Resolve title: manual → entity default → config pattern.
        $title = $this->resolveField($manual, 'og_title', 'getOgTitle', $this->getEntityName());
        if ($title === null) {
            $title = $this->applyPattern(
                $this->config->getFallbackTitlePattern($storeId),
                $this->getEntityName(),
                $this->getStoreName($storeId)
            );
        }
        $metadata->set('og_title', $title);

        // Resolve description: manual → entity default → config pattern.
        $description = $this->resolveField($manual, 'og_description', 'getOgDescription', $this->getEntityDescription());
        if ($description === null) {
            $description = $this->applyPattern(
                $this->config->getFallbackDescriptionPattern($storeId),
                $this->getEntityName(),
                $this->getStoreName($storeId)
            );
        }
        $metadata->set('og_description', $description);

        // Resolve image: manual upload → entity default → config fallback.
        $image = null;
        if ($manual) {
            $manualImage = $manual->getOgImage();
            if ($manualImage !== null && $manualImage !== '') {
                $image = $this->prefixUploadPath($manualImage);
            }
        }
        if ($image === null) {
            $image = $this->getEntityImage();
        }
        if ($image === null || $image === '') {
            $image = $this->config->getFallbackImage($storeId);
        }
        if ($image) {
            $metadata->set('og_image', $this->resolveImageUrl($image, $storeId));
            $alt = $this->resolveField($manual, 'og_image_alt', 'getOgImageAlt', null);
            $metadata->set('og_image_alt', $alt);
        }

        // Resolve site name: manual → config default → store name.
        $siteName = $this->resolveField($manual, 'og_site_name', 'getOgSiteName', null);
        if ($siteName === null) {
            $siteName = $this->config->getDefaultSiteName($storeId);
        }
        if ($siteName === null) {
            $siteName = $this->getStoreName($storeId);
        }
        $metadata->set('og_site_name', $siteName);

        // Resolve locale.
        $metadata->set('og_locale', $this->getLocale($storeId));

        // Resolve Twitter fields.
        $twitterCard = $this->resolveField($manual, 'twitter_card', 'getTwitterCard', null);
        if ($twitterCard === null) {
            $twitterCard = $this->config->getDefaultTwitterCard($storeId);
        }
        $metadata->set('twitter_card', $twitterCard);

        $twitterTitle = $this->resolveField($manual, 'twitter_title', 'getTwitterTitle', $title);
        $metadata->set('twitter_title', $twitterTitle);

        $twitterDescription = $this->resolveField($manual, 'twitter_description', 'getTwitterDescription', $description);
        $metadata->set('twitter_description', $twitterDescription);

        $twitterImage = null;
        if ($manual) {
            $manualTwitterImage = $manual->getTwitterImage();
            if ($manualTwitterImage !== null && $manualTwitterImage !== '') {
                $twitterImage = $this->prefixUploadPath($manualTwitterImage);
            }
        }
        if ($twitterImage === null) {
            $twitterImage = $image;
        }
        if ($twitterImage) {
            $metadata->set('twitter_image', $this->resolveImageUrl($twitterImage, $storeId));
        }
        $twitterImageAlt = $this->resolveField($manual, 'twitter_image_alt', 'getTwitterImageAlt', null);
        $metadata->set('twitter_image_alt', $twitterImageAlt);

        // Entity-specific extra fields (price, dates, etc.).
        $this->resolveExtraFields($metadata, $storeId);

        return $metadata;
    }

    /**
     * Resolve entity-specific extra fields (price for products, dates for CMS, etc.).
     *
     * @param ResolvedMetadata $metadata
     * @param int $storeId
     * @return void
     */
    protected function resolveExtraFields(ResolvedMetadata $metadata, int $storeId): void
    {
        // Default: no extra fields. Override in subclasses.
    }

    /**
     * Load manual metadata, trying store-specific first, then default scope.
     *
     * @param string $entityType
     * @param int $entityId
     * @param int $storeId
     * @return MetadataInterface|null
     */
    protected function loadManualMetadata(string $entityType, int $entityId, int $storeId): ?MetadataInterface
    {
        if ($storeId > 0) {
            try {
                return $this->metadataRepository->get($entityType, $entityId, $storeId);
            } catch (NoSuchEntityException $e) {
                // Fall through to default scope.
            }
        }
        try {
            return $this->metadataRepository->get($entityType, $entityId, 0);
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }

    /**
     * Resolve a single field using the fallback chain.
     *
     * @param MetadataInterface|null $manual
     * @param string $manualField
     * @param string $manualGetter
     * @param string|null $entityDefault
     * @return string|null
     */
    protected function resolveField(
        ?MetadataInterface $manual,
        string $manualField,
        string $manualGetter,
        ?string $entityDefault
    ): ?string {
        // 1. Manual value.
        if ($manual) {
            $value = $manual->$manualGetter();
            if ($value !== null && $value !== '') {
                return $value;
            }
        }
        // 2. Entity default.
        if ($entityDefault !== null && $entityDefault !== '') {
            return $entityDefault;
        }
        // 3. Config default handled by caller.
        return null;
    }

    /**
     * Apply a pattern with {{entity_name}} and {{store_name}} placeholders.
     *
     * @param string|null $pattern
     * @param string|null $entityName
     * @param string|null $storeName
     * @return string|null
     */
    protected function applyPattern(?string $pattern, ?string $entityName, ?string $storeName): ?string
    {
        if ($pattern === null || $pattern === '') {
            return null;
        }
        $result = str_replace(
            ['{{entity_name}}', '{{store_name}}'],
            [$entityName ?? '', $storeName ?? ''],
            $pattern
        );
        $result = trim($result);
        return $result === '' ? null : $result;
    }

    /**
     * Get the store name for the current store.
     *
     * @param int $storeId
     * @return string|null
     */
    protected function getStoreName(int $storeId): ?string
    {
        try {
            $store = $this->storeManager->getStore($storeId);
            $name = $store->getName();
            return $name ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get the locale code for the current store.
     *
     * @param int $storeId
     * @return string|null
     */
    protected function getLocale(int $storeId): ?string
    {
        try {
            $store = $this->storeManager->getStore($storeId);
            $localeCode = $store->getConfig('general/locale/code');
            if ($localeCode) {
                // Convert en_US to en_US (already correct format for OG).
                return $localeCode;
            }
        } catch (\Exception $e) {
            // Ignore.
        }
        return null;
    }

    /**
     * Prefix a manually uploaded image path with the module's media directory.
     *
     * @param string $path
     * @return string
     */
    protected function prefixUploadPath(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $path = ltrim($path, '/');
        if (strpos($path, 'opengraph_plus/') !== 0) {
            $path = 'opengraph_plus/' . $path;
        }
        return $path;
    }

    /**
     * Resolve a relative image path to an absolute URL.
     *
     * @param string $image
     * @param int $storeId
     * @return string
     */
    protected function resolveImageUrl(string $image, int $storeId): string
    {
        // If already a full URL, return as-is.
        if (preg_match('#^https?://#i', $image)) {
            return $image;
        }

        try {
            $store = $this->storeManager->getStore($storeId);
            $baseUrl = $store->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
            return $baseUrl . ltrim($image, '/');
        } catch (\Exception $e) {
            return $image;
        }
    }
}
