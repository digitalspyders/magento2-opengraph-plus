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
 * Persists OpenGraph Plus metadata when a category is saved in the admin.
 */
class CategorySaveMetadataObserver extends AbstractSaveMetadataObserver
{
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
    protected function getEntityId(Observer $observer): int
    {
        $category = $observer->getEvent()->getCategory();
        if ($category) {
            return (int) $category->getId();
        }
        return 0;
    }

    /**
     * @inheritDoc
     */
    protected function getPostKey(): string
    {
        return 'category';
    }
}
