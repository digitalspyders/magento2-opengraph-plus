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

namespace DigitalSpyders\OpenGraphPlus\Plugin\Block;

use DigitalSpyders\OpenGraphPlus\Model\Config;
use Magento\Catalog\Block\Product\View as ProductViewBlock;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Suppresses Magento's native Open Graph output by returning empty HTML
 * from the core product view block's OG template when suppression is enabled.
 *
 * This works in conjunction with the layout XML removal, providing a
 * config-driven fallback that also handles edge cases where the block
 * is rendered outside the standard layout handle.
 */
class SuppressCoreOpenGraphPlugin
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
     * Suppress the core OG block output when the module is enabled and suppression is on.
     *
     * @param ProductViewBlock $subject
     * @param string $result
     * @return string
     */
    public function afterToHtml(ProductViewBlock $subject, string $result): string
    {
        $template = $subject->getTemplate();
        if ($template && strpos($template, 'opengraph/general.phtml') !== false) {
            $storeId = $this->getCurrentStoreId();
            if ($this->config->isEnabled($storeId) && $this->config->isSuppressCoreOg($storeId)) {
                return '';
            }
        }
        return $result;
    }

    /**
     * Get the current store ID.
     *
     * @return int
     */
    private function getCurrentStoreId(): int
    {
        try {
            return (int) $this->storeManager->getStore()->getId();
        } catch (\Exception $e) {
            return 0;
        }
    }
}
