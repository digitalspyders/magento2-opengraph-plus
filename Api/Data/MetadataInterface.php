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

namespace DigitalSpyders\OpenGraphPlus\Api\Data;

/**
 * Interface for the OpenGraph Plus metadata data transfer object.
 */
interface MetadataInterface
{
    public const METADATA_ID = 'metadata_id';
    public const ENTITY_TYPE = 'entity_type';
    public const ENTITY_ID = 'entity_id';
    public const STORE_ID = 'store_id';
    public const OG_TITLE = 'og_title';
    public const OG_DESCRIPTION = 'og_description';
    public const OG_IMAGE = 'og_image';
    public const OG_IMAGE_ALT = 'og_image_alt';
    public const OG_SITE_NAME = 'og_site_name';
    public const TWITTER_CARD = 'twitter_card';
    public const TWITTER_TITLE = 'twitter_title';
    public const TWITTER_DESCRIPTION = 'twitter_description';
    public const TWITTER_IMAGE = 'twitter_image';
    public const TWITTER_IMAGE_ALT = 'twitter_image_alt';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    public const ENTITY_TYPE_PRODUCT = 'product';
    public const ENTITY_TYPE_CATEGORY = 'category';
    public const ENTITY_TYPE_CMS_PAGE = 'cms_page';

    /**
     * @return int|null
     */
    public function getMetadataId(): ?int;

    /**
     * @param int $metadataId
     * @return $this
     */
    public function setMetadataId(int $metadataId): self;

    /**
     * @return string
     */
    public function getEntityType(): string;

    /**
     * @param string $entityType
     * @return $this
     */
    public function setEntityType(string $entityType): self;

    /**
     * @return int
     */
    public function getEntityId();

    /**
     * @param int $entityId
     * @return $this
     */
    public function setEntityId($entityId);

    /**
     * @return int
     */
    public function getStoreId(): int;

    /**
     * @param int $storeId
     * @return $this
     */
    public function setStoreId(int $storeId): self;

    /**
     * @return string|null
     */
    public function getOgTitle(): ?string;

    /**
     * @param string|null $ogTitle
     * @return $this
     */
    public function setOgTitle(?string $ogTitle): self;

    /**
     * @return string|null
     */
    public function getOgDescription(): ?string;

    /**
     * @param string|null $ogDescription
     * @return $this
     */
    public function setOgDescription(?string $ogDescription): self;

    /**
     * @return string|null
     */
    public function getOgImage(): ?string;

    /**
     * @param string|null $ogImage
     * @return $this
     */
    public function setOgImage(?string $ogImage): self;

    /**
     * @return string|null
     */
    public function getOgImageAlt(): ?string;

    /**
     * @param string|null $ogImageAlt
     * @return $this
     */
    public function setOgImageAlt(?string $ogImageAlt): self;

    /**
     * @return string|null
     */
    public function getOgSiteName(): ?string;

    /**
     * @param string|null $ogSiteName
     * @return $this
     */
    public function setOgSiteName(?string $ogSiteName): self;

    /**
     * @return string|null
     */
    public function getTwitterCard(): ?string;

    /**
     * @param string|null $twitterCard
     * @return $this
     */
    public function setTwitterCard(?string $twitterCard): self;

    /**
     * @return string|null
     */
    public function getTwitterTitle(): ?string;

    /**
     * @param string|null $twitterTitle
     * @return $this
     */
    public function setTwitterTitle(?string $twitterTitle): self;

    /**
     * @return string|null
     */
    public function getTwitterDescription(): ?string;

    /**
     * @param string|null $twitterDescription
     * @return $this
     */
    public function setTwitterDescription(?string $twitterDescription): self;

    /**
     * @return string|null
     */
    public function getTwitterImage(): ?string;

    /**
     * @param string|null $twitterImage
     * @return $this
     */
    public function setTwitterImage(?string $twitterImage): self;

    /**
     * @return string|null
     */
    public function getTwitterImageAlt(): ?string;

    /**
     * @param string|null $twitterImageAlt
     * @return $this
     */
    public function setTwitterImageAlt(?string $twitterImageAlt): self;

    /**
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * @param string $createdAt
     * @return $this
     */
    public function setCreatedAt(string $createdAt): self;

    /**
     * @return string|null
     */
    public function getUpdatedAt(): ?string;

    /**
     * @param string $updatedAt
     * @return $this
     */
    public function setUpdatedAt(string $updatedAt): self;
}
