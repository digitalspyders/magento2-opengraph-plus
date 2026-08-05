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

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use Magento\Framework\Model\AbstractModel;

/**
 * OpenGraph Plus metadata entity model.
 */
class Metadata extends AbstractModel implements MetadataInterface
{
    /**
     * @var string
     */
    protected $_eventPrefix = 'digitalspyders_opengraph_plus_metadata';

    /**
     * @var string
     */
    protected $_eventObject = 'metadata';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(ResourceModel\Metadata::class);
    }

    /**
     * @inheritDoc
     */
    public function getMetadataId(): ?int
    {
        $id = $this->getData(self::METADATA_ID);
        return $id === null ? null : (int) $id;
    }

    /**
     * @inheritDoc
     */
    public function setMetadataId(int $metadataId): MetadataInterface
    {
        return $this->setData(self::METADATA_ID, $metadataId);
    }

    /**
     * @inheritDoc
     */
    public function getEntityType(): string
    {
        return (string) $this->getData(self::ENTITY_TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setEntityType(string $entityType): MetadataInterface
    {
        return $this->setData(self::ENTITY_TYPE, $entityType);
    }

    /**
     * @inheritDoc
     */
    public function getEntityId()
    {
        return (int) $this->getData(self::ENTITY_ID);
    }

    /**
     * @inheritDoc
     */
    public function setEntityId($entityId)
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getStoreId(): int
    {
        return (int) $this->getData(self::STORE_ID);
    }

    /**
     * @inheritDoc
     */
    public function setStoreId(int $storeId): MetadataInterface
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    /**
     * @inheritDoc
     */
    public function getOgTitle(): ?string
    {
        $value = $this->getData(self::OG_TITLE);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setOgTitle(?string $ogTitle): MetadataInterface
    {
        return $this->setData(self::OG_TITLE, $ogTitle);
    }

    /**
     * @inheritDoc
     */
    public function getOgDescription(): ?string
    {
        $value = $this->getData(self::OG_DESCRIPTION);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setOgDescription(?string $ogDescription): MetadataInterface
    {
        return $this->setData(self::OG_DESCRIPTION, $ogDescription);
    }

    /**
     * @inheritDoc
     */
    public function getOgImage(): ?string
    {
        $value = $this->getData(self::OG_IMAGE);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setOgImage(?string $ogImage): MetadataInterface
    {
        return $this->setData(self::OG_IMAGE, $ogImage);
    }

    /**
     * @inheritDoc
     */
    public function getOgImageAlt(): ?string
    {
        $value = $this->getData(self::OG_IMAGE_ALT);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setOgImageAlt(?string $ogImageAlt): MetadataInterface
    {
        return $this->setData(self::OG_IMAGE_ALT, $ogImageAlt);
    }

    /**
     * @inheritDoc
     */
    public function getOgSiteName(): ?string
    {
        $value = $this->getData(self::OG_SITE_NAME);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setOgSiteName(?string $ogSiteName): MetadataInterface
    {
        return $this->setData(self::OG_SITE_NAME, $ogSiteName);
    }

    /**
     * @inheritDoc
     */
    public function getTwitterCard(): ?string
    {
        $value = $this->getData(self::TWITTER_CARD);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setTwitterCard(?string $twitterCard): MetadataInterface
    {
        return $this->setData(self::TWITTER_CARD, $twitterCard);
    }

    /**
     * @inheritDoc
     */
    public function getTwitterTitle(): ?string
    {
        $value = $this->getData(self::TWITTER_TITLE);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setTwitterTitle(?string $twitterTitle): MetadataInterface
    {
        return $this->setData(self::TWITTER_TITLE, $twitterTitle);
    }

    /**
     * @inheritDoc
     */
    public function getTwitterDescription(): ?string
    {
        $value = $this->getData(self::TWITTER_DESCRIPTION);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setTwitterDescription(?string $twitterDescription): MetadataInterface
    {
        return $this->setData(self::TWITTER_DESCRIPTION, $twitterDescription);
    }

    /**
     * @inheritDoc
     */
    public function getTwitterImage(): ?string
    {
        $value = $this->getData(self::TWITTER_IMAGE);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setTwitterImage(?string $twitterImage): MetadataInterface
    {
        return $this->setData(self::TWITTER_IMAGE, $twitterImage);
    }

    /**
     * @inheritDoc
     */
    public function getTwitterImageAlt(): ?string
    {
        $value = $this->getData(self::TWITTER_IMAGE_ALT);
        return $value === null || $value === '' ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setTwitterImageAlt(?string $twitterImageAlt): MetadataInterface
    {
        return $this->setData(self::TWITTER_IMAGE_ALT, $twitterImageAlt);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt(): ?string
    {
        $value = $this->getData(self::CREATED_AT);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt(string $createdAt): MetadataInterface
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt(): ?string
    {
        $value = $this->getData(self::UPDATED_AT);
        return $value === null ? null : (string) $value;
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt(string $updatedAt): MetadataInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}
