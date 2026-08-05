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

namespace DigitalSpyders\OpenGraphPlus\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Provides typed access to the module's system configuration values.
 */
class Config
{
    public const CONFIG_PATH_ENABLED = 'opengraph_plus/general/enabled';
    public const CONFIG_PATH_MANUAL_ONLY = 'opengraph_plus/general/manual_only';
    public const CONFIG_PATH_SUPPRESS_CORE = 'opengraph_plus/general/suppress_core_og';
    public const CONFIG_PATH_DEFAULT_SITE_NAME = 'opengraph_plus/defaults/site_name';
    public const CONFIG_PATH_DEFAULT_TWITTER_CARD = 'opengraph_plus/defaults/twitter_card';
    public const CONFIG_PATH_FALLBACK_TITLE = 'opengraph_plus/defaults/fallback_title_pattern';
    public const CONFIG_PATH_FALLBACK_DESCRIPTION = 'opengraph_plus/defaults/fallback_description_pattern';
    public const CONFIG_PATH_FALLBACK_IMAGE = 'opengraph_plus/defaults/fallback_image';
    public const CONFIG_PATH_VALIDATION_MODE = 'opengraph_plus/validation/mode';
    public const CONFIG_PATH_TITLE_MAX_LENGTH = 'opengraph_plus/validation/title_max_length';
    public const CONFIG_PATH_DESCRIPTION_MAX_LENGTH = 'opengraph_plus/validation/description_max_length';
    public const CONFIG_PATH_IMAGE_TARGET_WIDTH = 'opengraph_plus/validation/image_target_width';
    public const CONFIG_PATH_IMAGE_TARGET_HEIGHT = 'opengraph_plus/validation/image_target_height';
    public const CONFIG_PATH_IMAGE_MAX_FILESIZE = 'opengraph_plus/validation/image_max_filesize_kb';

    public const VALIDATION_MODE_SOFT = 'soft';
    public const VALIDATION_MODE_STRICT = 'strict';

    public const TWITTER_CARD_SUMMARY = 'summary';
    public const TWITTER_CARD_SUMMARY_LARGE_IMAGE = 'summary_large_image';
    public const TWITTER_CARD_APP = 'app';
    public const TWITTER_CARD_PLAYER = 'player';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }

    /**
     * Check if the module is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::CONFIG_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if manual-only mode is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isManualOnly(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::CONFIG_PATH_MANUAL_ONLY,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if core OG suppression is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isSuppressCoreOg(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::CONFIG_PATH_SUPPRESS_CORE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the default site name.
     *
     * @param int|null $storeId
     * @return string|null
     */
    public function getDefaultSiteName(?int $storeId = null): ?string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_DEFAULT_SITE_NAME,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * Get the default Twitter card type.
     *
     * @param int|null $storeId
     * @return string
     */
    public function getDefaultTwitterCard(?int $storeId = null): string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_DEFAULT_TWITTER_CARD,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value ?: self::TWITTER_CARD_SUMMARY_LARGE_IMAGE;
    }

    /**
     * Get the fallback title pattern.
     *
     * @param int|null $storeId
     * @return string|null
     */
    public function getFallbackTitlePattern(?int $storeId = null): ?string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_FALLBACK_TITLE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * Get the fallback description pattern.
     *
     * @param int|null $storeId
     * @return string|null
     */
    public function getFallbackDescriptionPattern(?int $storeId = null): ?string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_FALLBACK_DESCRIPTION,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * Get the fallback image path.
     *
     * @param int|null $storeId
     * @return string|null
     */
    public function getFallbackImage(?int $storeId = null): ?string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_FALLBACK_IMAGE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * Get the validation mode (soft or strict).
     *
     * @param int|null $storeId
     * @return string
     */
    public function getValidationMode(?int $storeId = null): string
    {
        $value = $this->scopeConfig->getValue(
            self::CONFIG_PATH_VALIDATION_MODE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
        return $value ?: self::VALIDATION_MODE_SOFT;
    }

    /**
     * Check if strict validation mode is enabled.
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isStrictMode(?int $storeId = null): bool
    {
        return $this->getValidationMode($storeId) === self::VALIDATION_MODE_STRICT;
    }

    /**
     * Get the maximum title length.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getTitleMaxLength(?int $storeId = null): int
    {
        return (int) $this->scopeConfig->getValue(
            self::CONFIG_PATH_TITLE_MAX_LENGTH,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the maximum description length.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getDescriptionMaxLength(?int $storeId = null): int
    {
        return (int) $this->scopeConfig->getValue(
            self::CONFIG_PATH_DESCRIPTION_MAX_LENGTH,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the target image width.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getImageTargetWidth(?int $storeId = null): int
    {
        return (int) $this->scopeConfig->getValue(
            self::CONFIG_PATH_IMAGE_TARGET_WIDTH,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the target image height.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getImageTargetHeight(?int $storeId = null): int
    {
        return (int) $this->scopeConfig->getValue(
            self::CONFIG_PATH_IMAGE_TARGET_HEIGHT,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get the maximum image file size in KB.
     *
     * @param int|null $storeId
     * @return int
     */
    public function getImageMaxFilesizeKb(?int $storeId = null): int
    {
        return (int) $this->scopeConfig->getValue(
            self::CONFIG_PATH_IMAGE_MAX_FILESIZE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
