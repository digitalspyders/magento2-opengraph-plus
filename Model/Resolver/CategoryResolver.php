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
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Resolves OG metadata for category pages.
 */
class CategoryResolver extends AbstractResolver
{
    /**
     * @var CategoryRepositoryInterface
     */
    private $categoryRepository;

    /**
     * @var \Magento\Catalog\Api\Data\CategoryInterface|null
     */
    private $category;

    /**
     * @param \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository
     * @param \DigitalSpyders\OpenGraphPlus\Model\Config $config
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param UrlInterface $urlBuilder
     * @param CategoryRepositoryInterface $categoryRepository
     */
    public function __construct(
        \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository,
        \DigitalSpyders\OpenGraphPlus\Model\Config $config,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        UrlInterface $urlBuilder,
        CategoryRepositoryInterface $categoryRepository
    ) {
        parent::__construct($metadataRepository, $config, $storeManager, $request, $urlBuilder);
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityType(): string
    {
        return MetadataInterface::ENTITY_TYPE_CATEGORY;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityId(): int
    {
        $id = $this->request->getParam('id');
        return $id ? (int) $id : 0;
    }

    /**
     * Get the current category.
     *
     * @return \Magento\Catalog\Api\Data\CategoryInterface|null
     */
    private function getCategory(): ?\Magento\Catalog\Api\Data\CategoryInterface
    {
        if ($this->category === null) {
            $id = $this->getEntityId();
            if ($id === 0) {
                return null;
            }
            try {
                $this->category = $this->categoryRepository->get($id);
            } catch (NoSuchEntityException $e) {
                $this->category = null;
            }
        }
        return $this->category;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityName(): ?string
    {
        $category = $this->getCategory();
        return $category ? (string) $category->getName() : null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityDescription(): ?string
    {
        $category = $this->getCategory();
        if (!$category) {
            return null;
        }
        $description = $category->getDescription();
        if ($description) {
            return strip_tags((string) $description);
        }
        return null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityImage(): ?string
    {
        $category = $this->getCategory();
        if (!$category) {
            return null;
        }
        $image = $category->getImage();
        if (!$image) {
            return null;
        }
        return $this->resolveImageUrl($image, $this->getStoreIdForImage());
    }

    /**
     * @inheritDoc
     */
    protected function getCanonicalUrl(): ?string
    {
        $category = $this->getCategory();
        if (!$category) {
            return null;
        }
        $url = $category->getUrl();
        return $url ?: null;
    }

    /**
     * @inheritDoc
     */
    protected function getOgType(): string
    {
        return 'website';
    }

    /**
     * Get the current store ID for image URL resolution.
     *
     * @return int
     */
    private function getStoreIdForImage(): int
    {
        try {
            return (int) $this->storeManager->getStore()->getId();
        } catch (\Exception $e) {
            return 0;
        }
    }
}
