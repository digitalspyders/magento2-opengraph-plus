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

namespace DigitalSpyders\OpenGraphPlus\Observer;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use Magento\Framework\Event\Observer;

/**
 * Persists OpenGraph Plus metadata when a product is saved in the admin.
 */
class ProductSaveMetadataObserver extends AbstractSaveMetadataObserver
{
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
    protected function getEntityId(Observer $observer): int
    {
        $product = $observer->getEvent()->getProduct();
        if ($product) {
            return (int) $product->getId();
        }
        return 0;
    }

    /**
     * @inheritDoc
     */
    protected function getPostKey(): string
    {
        return 'product';
    }
}
