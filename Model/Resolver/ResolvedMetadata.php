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

/**
 * Resolved social metadata value object.
 */
class ResolvedMetadata
{
    /**
     * @var array
     */
    private $data;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $defaults = [
            'og_title' => null,
            'og_description' => null,
            'og_image' => null,
            'og_image_width' => null,
            'og_image_height' => null,
            'og_image_alt' => null,
            'og_url' => null,
            'og_type' => 'website',
            'og_site_name' => null,
            'og_locale' => null,
            'twitter_card' => null,
            'twitter_title' => null,
            'twitter_description' => null,
            'twitter_image' => null,
            'twitter_image_alt' => null,
            'product_price_amount' => null,
            'product_price_currency' => null,
            'article_published_time' => null,
            'article_modified_time' => null,
        ];
        $this->data = array_merge($defaults, $data);
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return $this->data;
    }

    /**
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key)
    {
        return $this->data[$key] ?? null;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @return $this
     */
    public function set(string $key, $value): self
    {
        $this->data[$key] = $value;
        return $this;
    }
}
