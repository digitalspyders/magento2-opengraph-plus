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

namespace DigitalSpyders\OpenGraphPlus\Api;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Interface for the OpenGraph Plus metadata repository.
 */
interface MetadataRepositoryInterface
{
    /**
     * @param MetadataInterface $metadata
     * @return MetadataInterface
     * @throws CouldNotSaveException
     */
    public function save(MetadataInterface $metadata): MetadataInterface;

    /**
     * @param int $metadataId
     * @return MetadataInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $metadataId): MetadataInterface;

    /**
     * Retrieve metadata for a specific entity, store view, and entity type.
     *
     * @param string $entityType
     * @param int $entityId
     * @param int $storeId
     * @return MetadataInterface
     * @throws NoSuchEntityException
     */
    public function get(string $entityType, int $entityId, int $storeId): MetadataInterface;

    /**
     * Retrieve all metadata rows for an entity across all store views.
     *
     * @param string $entityType
     * @param int $entityId
     * @return MetadataInterface[]
     */
    public function getListByEntity(string $entityType, int $entityId): array;

    /**
     * @param SearchCriteriaInterface $searchCriteria
     * @return SearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface;

    /**
     * @param MetadataInterface $metadata
     * @return bool
     */
    public function delete(MetadataInterface $metadata): bool;

    /**
     * Delete all metadata rows for a given entity across all store views.
     *
     * @param string $entityType
     * @param int $entityId
     * @return bool
     */
    public function deleteByEntity(string $entityType, int $entityId): bool;

    /**
     * @return MetadataInterface
     */
    public function create(): MetadataInterface;
}
