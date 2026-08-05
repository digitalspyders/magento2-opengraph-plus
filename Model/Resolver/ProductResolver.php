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
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\Helper\Data as PricingHelper;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Resolves OG metadata for product pages.
 */
class ProductResolver extends AbstractResolver
{
    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var ImageHelper
     */
    private $imageHelper;

    /**
     * @var PricingHelper
     */
    private $pricingHelper;

    /**
     * @var \Magento\Catalog\Api\Data\ProductInterface|null
     */
    private $product;

    /**
     * @param \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository
     * @param \DigitalSpyders\OpenGraphPlus\Model\Config $config
     * @param StoreManagerInterface $storeManager
     * @param RequestInterface $request
     * @param UrlInterface $urlBuilder
     * @param ProductRepositoryInterface $productRepository
     * @param ImageHelper $imageHelper
     * @param PricingHelper $pricingHelper
     */
    public function __construct(
        \DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface $metadataRepository,
        \DigitalSpyders\OpenGraphPlus\Model\Config $config,
        StoreManagerInterface $storeManager,
        RequestInterface $request,
        UrlInterface $urlBuilder,
        ProductRepositoryInterface $productRepository,
        ImageHelper $imageHelper,
        PricingHelper $pricingHelper
    ) {
        parent::__construct($metadataRepository, $config, $storeManager, $request, $urlBuilder);
        $this->productRepository = $productRepository;
        $this->imageHelper = $imageHelper;
        $this->pricingHelper = $pricingHelper;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityType(): string
    {
        return MetadataInterface::ENTITY_TYPE_PRODUCT;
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
     * Get the current product.
     *
     * @return \Magento\Catalog\Api\Data\ProductInterface|null
     */
    private function getProduct(): ?\Magento\Catalog\Api\Data\ProductInterface
    {
        if ($this->product === null) {
            $id = $this->getEntityId();
            if ($id === 0) {
                return null;
            }
            try {
                $this->product = $this->productRepository->getById($id);
            } catch (NoSuchEntityException $e) {
                $this->product = null;
            }
        }
        return $this->product;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityName(): ?string
    {
        $product = $this->getProduct();
        return $product ? (string) $product->getName() : null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityDescription(): ?string
    {
        $product = $this->getProduct();
        if (!$product) {
            return null;
        }
        $shortDescription = $product->getShortDescription();
        if ($shortDescription) {
            return strip_tags((string) $shortDescription);
        }
        return null;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityImage(): ?string
    {
        $product = $this->getProduct();
        if (!$product) {
            return null;
        }
        $imageUrl = $this->imageHelper->init($product, 'product_base_image')->getUrl();
        return $imageUrl ?: null;
    }

    /**
     * @inheritDoc
     */
    protected function getCanonicalUrl(): ?string
    {
        $product = $this->getProduct();
        return $product ? (string) $product->getProductUrl() : null;
    }

    /**
     * @inheritDoc
     */
    protected function getOgType(): string
    {
        return 'product';
    }

    /**
     * @inheritDoc
     */
    protected function resolveExtraFields(ResolvedMetadata $metadata, int $storeId): void
    {
        $product = $this->getProduct();
        if (!$product) {
            return;
        }

        // Product price.
        $priceInfo = $product->getPriceInfo();
        $finalPrice = $priceInfo->getPrice(FinalPrice::PRICE_CODE);
        $amount = $finalPrice->getAmount();
        if ($amount && $amount->getValue() > 0) {
            $metadata->set('product_price_amount', (string) $amount->getValue());
            $store = $this->storeManager->getStore($storeId);
            $currencyCode = $store->getCurrentCurrencyCode();
            if ($currencyCode) {
                $metadata->set('product_price_currency', (string) $currencyCode);
            }
        }
    }
}
