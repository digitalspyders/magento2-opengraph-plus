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

namespace DigitalSpyders\OpenGraphPlus\Model\ResourceModel;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Resource model for the OpenGraph Plus metadata entity.
 */
class Metadata extends AbstractDb
{
    public const MAIN_TABLE = 'digitalspyders_opengraph_plus_metadata';

    /**
     * @inheritDoc
     */
    protected function _construct(): void
    {
        $this->_init(
            self::MAIN_TABLE,
            MetadataInterface::METADATA_ID
        );
    }

    /**
     * Load a metadata row by entity type, entity ID, and store ID.
     *
     * @param \DigitalSpyders\OpenGraphPlus\Model\Metadata $object
     * @param string $entityType
     * @param int $entityId
     * @param int $storeId
     * @return \DigitalSpyders\OpenGraphPlus\Model\Metadata
     */
    public function loadByKey(
        \DigitalSpyders\OpenGraphPlus\Model\Metadata $object,
        string $entityType,
        int $entityId,
        int $storeId
    ): \DigitalSpyders\OpenGraphPlus\Model\Metadata {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getMainTable())
            ->where('entity_type = ?', $entityType)
            ->where('entity_id = ?', $entityId)
            ->where('store_id = ?', $storeId)
            ->limit(1);

        $data = $connection->fetchRow($select);
        if ($data) {
            $object->setData($data);
        }

        return $object;
    }

    /**
     * Delete all rows for a given entity across all store views.
     *
     * @param string $entityType
     * @param int $entityId
     * @return int Number of rows deleted.
     */
    public function deleteByEntity(string $entityType, int $entityId): int
    {
        $connection = $this->getConnection();
        return $connection->delete(
            $this->getMainTable(),
            [
                'entity_type = ?' => $entityType,
                'entity_id = ?' => $entityId,
            ]
        );
    }

    /**
     * @inheritDoc
     */
    protected function _beforeSave(\Magento\Framework\Model\AbstractModel $object): self
    {
        if ($object->getData(MetadataInterface::ENTITY_TYPE)
            && $object->getData(MetadataInterface::ENTITY_ID)
        ) {
            // Ensure unique key constraint is satisfied by removing any conflicting row.
            $connection = $this->getConnection();
            $existing = $connection->fetchOne(
                $connection->select()
                    ->from($this->getMainTable(), [MetadataInterface::METADATA_ID])
                    ->where('entity_type = ?', $object->getData(MetadataInterface::ENTITY_TYPE))
                    ->where('entity_id = ?', $object->getData(MetadataInterface::ENTITY_ID))
                    ->where('store_id = ?', (int) $object->getData(MetadataInterface::STORE_ID))
                    ->limit(1)
            );
            if ($existing && !$object->getId()) {
                $object->setId((int) $existing);
            }
        }

        return parent::_beforeSave($object);
    }
}
