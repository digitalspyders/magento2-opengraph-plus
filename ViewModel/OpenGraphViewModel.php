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

namespace DigitalSpyders\OpenGraphPlus\ViewModel;

use DigitalSpyders\OpenGraphPlus\Model\Config;
use DigitalSpyders\OpenGraphPlus\Model\Resolver\MetadataResolverInterface;
use DigitalSpyders\OpenGraphPlus\Model\Resolver\ResolvedMetadata;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

/**
 * ViewModel for the OpenGraph Plus head block.
 * The resolver is set by the block from layout XML arguments.
 */
class OpenGraphViewModel implements ArgumentInterface
{
    /**
     * @var Config
     */
    private $config;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     * @var MetadataResolverInterface|null
     */
    private $resolver;

    /**
     * @var ResolvedMetadata|null
     */
    private $metadata;

    /**
     * @var int|null
     */
    private $storeId;

    /**
     * @param Config $config
     * @param StoreManagerInterface $storeManager
     */
    public function __construct(
        Config $config,
        StoreManagerInterface $storeManager
    ) {
        $this->config = $config;
        $this->storeManager = $storeManager;
    }

    /**
     * Set the resolver (called by the block from layout XML data).
     *
     * @param MetadataResolverInterface $resolver
     * @return $this
     */
    public function setResolver(MetadataResolverInterface $resolver): self
    {
        $this->resolver = $resolver;
        $this->metadata = null; // Reset cache.
        return $this;
    }

    /**
     * Check if the module is enabled for the current store.
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->config->isEnabled($this->getStoreId());
    }

    /**
     * Get the resolved metadata for the current page.
     *
     * @return ResolvedMetadata
     */
    public function getMetadata(): ResolvedMetadata
    {
        if ($this->metadata === null) {
            if ($this->resolver === null) {
                return new ResolvedMetadata();
            }
            $this->metadata = $this->resolver->resolve($this->getStoreId());
        }
        return $this->metadata;
    }

    /**
     * Get all non-empty OG/Twitter tags as an array of tag definitions.
     *
     * @return array
     */
    public function getTags(): array
    {
        $metadata = $this->getMetadata();
        $tags = [];

        // Open Graph tags.
        $ogMapping = [
            'og:title' => $metadata->get('og_title'),
            'og:description' => $metadata->get('og_description'),
            'og:image' => $metadata->get('og_image'),
            'og:image:alt' => $metadata->get('og_image_alt'),
            'og:url' => $metadata->get('og_url'),
            'og:type' => $metadata->get('og_type'),
            'og:site_name' => $metadata->get('og_site_name'),
            'og:locale' => $metadata->get('og_locale'),
        ];

        foreach ($ogMapping as $property => $value) {
            if ($value !== null && $value !== '') {
                $tags[] = ['attribute' => 'property', 'name' => $property, 'content' => (string) $value];
            }
        }

        // Product-specific OG tags.
        if ($metadata->get('product_price_amount')) {
            $tags[] = ['attribute' => 'property', 'name' => 'product:price:amount', 'content' => (string) $metadata->get('product_price_amount')];
        }
        if ($metadata->get('product_price_currency')) {
            $tags[] = ['attribute' => 'property', 'name' => 'product:price:currency', 'content' => (string) $metadata->get('product_price_currency')];
        }

        // Article-specific OG tags (CMS pages).
        if ($metadata->get('article_published_time')) {
            $tags[] = ['attribute' => 'property', 'name' => 'article:published_time', 'content' => (string) $metadata->get('article_published_time')];
        }
        if ($metadata->get('article_modified_time')) {
            $tags[] = ['attribute' => 'property', 'name' => 'article:modified_time', 'content' => (string) $metadata->get('article_modified_time')];
        }

        // Twitter Card tags.
        $twitterMapping = [
            'twitter:card' => $metadata->get('twitter_card'),
            'twitter:title' => $metadata->get('twitter_title'),
            'twitter:description' => $metadata->get('twitter_description'),
            'twitter:image' => $metadata->get('twitter_image'),
            'twitter:image:alt' => $metadata->get('twitter_image_alt'),
        ];

        foreach ($twitterMapping as $name => $value) {
            if ($value !== null && $value !== '') {
                $tags[] = ['attribute' => 'name', 'name' => $name, 'content' => (string) $value];
            }
        }

        return $tags;
    }

    /**
     * Get the current store ID.
     *
     * @return int
     */
    private function getStoreId(): int
    {
        if ($this->storeId === null) {
            try {
                $this->storeId = (int) $this->storeManager->getStore()->getId();
            } catch (\Exception $e) {
                $this->storeId = 0;
            }
        }
        return $this->storeId;
    }
}
