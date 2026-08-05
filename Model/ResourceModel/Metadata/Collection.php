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

namespace DigitalSpyders\OpenGraphPlus\Model\ResourceModel\Metadata;

use DigitalSpyders\OpenGraphPlus\Model\Metadata as MetadataModel;
use DigitalSpyders\OpenGraphPlus\Model\ResourceModel\Metadata as MetadataResource;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Collection for the OpenGraph Plus metadata entity.
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'metadata_id';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            MetadataModel::class,
            MetadataResource::class
        );
    }
}
