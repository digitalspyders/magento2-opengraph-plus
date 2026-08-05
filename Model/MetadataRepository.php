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

namespace DigitalSpyders\OpenGraphPlus\Model;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface;
use DigitalSpyders\OpenGraphPlus\Model\ResourceModel\Metadata as MetadataResource;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Repository for OpenGraph Plus metadata entities.
 */
class MetadataRepository implements MetadataRepositoryInterface
{
    /**
     * @var MetadataFactory
     */
    private $metadataFactory;

    /**
     * @var MetadataResource
     */
    private $resource;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var \DigitalSpyders\OpenGraphPlus\Model\MetadataSearchResultsFactory
     */
    private $searchResultsFactory;

    /**
     * @var \DigitalSpyders\OpenGraphPlus\Model\ResourceModel\Metadata\CollectionFactory
     */
    private $collectionFactory;

    /**
     * @param MetadataFactory $metadataFactory
     * @param MetadataResource $resource
     * @param CollectionProcessorInterface $collectionProcessor
     * @param MetadataSearchResultsFactory $searchResultsFactory
     * @param ResourceModel\Metadata\CollectionFactory $collectionFactory
     */
    public function __construct(
        MetadataFactory $metadataFactory,
        MetadataResource $resource,
        CollectionProcessorInterface $collectionProcessor,
        MetadataSearchResultsFactory $searchResultsFactory,
        ResourceModel\Metadata\CollectionFactory $collectionFactory
    ) {
        $this->metadataFactory = $metadataFactory;
        $this->resource = $resource;
        $this->collectionProcessor = $collectionProcessor;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * @inheritDoc
     */
    public function save(MetadataInterface $metadata): MetadataInterface
    {
        try {
            $this->resource->save($metadata);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save OpenGraph metadata: %1', $exception->getMessage()),
                $exception
            );
        }
        return $metadata;
    }

    /**
     * @inheritDoc
     */
    public function getById(int $metadataId): MetadataInterface
    {
        $metadata = $this->metadataFactory->create();
        $this->resource->load($metadata, $metadataId);
        if (!$metadata->getId()) {
            throw new NoSuchEntityException(
                __('OpenGraph metadata with ID "%1" does not exist.', $metadataId)
            );
        }
        return $metadata;
    }

    /**
     * @inheritDoc
     */
    public function get(string $entityType, int $entityId, int $storeId): MetadataInterface
    {
        /** @var Metadata $metadata */
        $metadata = $this->metadataFactory->create();
        $this->resource->loadByKey($metadata, $entityType, $entityId, $storeId);
        if (!$metadata->getId()) {
            throw new NoSuchEntityException(
                __('No OpenGraph metadata for %1 ID "%2" in store "%3".', $entityType, $entityId, $storeId)
            );
        }
        return $metadata;
    }

    /**
     * @inheritDoc
     */
    public function getListByEntity(string $entityType, int $entityId): array
    {
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(MetadataInterface::ENTITY_TYPE, $entityType);
        $collection->addFieldToFilter(MetadataInterface::ENTITY_ID, $entityId);
        return $collection->getItems();
    }

    /**
     * @inheritDoc
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface
    {
        /** @var SearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);

        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(MetadataInterface $metadata): bool
    {
        try {
            $this->resource->delete($metadata);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not delete OpenGraph metadata: %1', $exception->getMessage()),
                $exception
            );
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteByEntity(string $entityType, int $entityId): bool
    {
        $this->resource->deleteByEntity($entityType, $entityId);
        return true;
    }

    /**
     * @inheritDoc
     */
    public function create(): MetadataInterface
    {
        return $this->metadataFactory->create();
    }
}
