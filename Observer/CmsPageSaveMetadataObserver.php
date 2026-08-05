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
 * Persists OpenGraph Plus metadata when a CMS page is saved in the admin.
 */
class CmsPageSaveMetadataObserver extends AbstractSaveMetadataObserver
{
    /**
     * @inheritDoc
     */
    protected function getEntityType(): string
    {
        return MetadataInterface::ENTITY_TYPE_CMS_PAGE;
    }

    /**
     * @inheritDoc
     */
    protected function getEntityId(Observer $observer): int
    {
        $page = $observer->getEvent()->getObject();
        if ($page) {
            return (int) $page->getId();
        }
        return 0;
    }

    /**
     * @inheritDoc
     */
    protected function getPostKey(): string
    {
        return 'page';
    }
}
