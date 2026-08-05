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

namespace DigitalSpyders\OpenGraphPlus\Console\Command;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Api\MetadataRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Cms\Model\ResourceModel\Page\CollectionFactory as PageCollectionFactory;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * CLI command to audit entities for missing OpenGraph metadata.
 *
 * Usage: bin/magento opengraph:audit [--type=product|category|cms_page]
 */
class AuditCommand extends Command
{
    private const OPTION_TYPE = 'type';
    private const OPTION_MISSING_ONLY = 'missing-only';

    /**
     * @var ProductCollectionFactory
     */
    private $productCollectionFactory;

    /**
     * @var CategoryCollectionFactory
     */
    private $categoryCollectionFactory;

    /**
     * @var PageCollectionFactory
     */
    private $pageCollectionFactory;

    /**
     * @var MetadataRepositoryInterface
     */
    private $metadataRepository;

    /**
     * @param ProductCollectionFactory $productCollectionFactory
     * @param CategoryCollectionFactory $categoryCollectionFactory
     * @param PageCollectionFactory $pageCollectionFactory
     * @param MetadataRepositoryInterface $metadataRepository
     */
    public function __construct(
        ProductCollectionFactory $productCollectionFactory,
        CategoryCollectionFactory $categoryCollectionFactory,
        PageCollectionFactory $pageCollectionFactory,
        MetadataRepositoryInterface $metadataRepository
    ) {
        parent::__construct();
        $this->productCollectionFactory = $productCollectionFactory;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->pageCollectionFactory = $pageCollectionFactory;
        $this->metadataRepository = $metadataRepository;
    }

    /**
     * @inheritDoc
     */
    protected function configure(): void
    {
        $this->setName('opengraph:audit')
            ->setDescription('Audit entities for missing OpenGraph Plus metadata')
            ->addOption(
                self::OPTION_TYPE,
                't',
                InputOption::VALUE_OPTIONAL,
                'Entity type to audit (product, category, cms_page). Defaults to all.',
                ''
            )
            ->addOption(
                self::OPTION_MISSING_ONLY,
                'm',
                InputOption::VALUE_NONE,
                'Show only entities with missing metadata'
            );
        parent::configure();
    }

    /**
     * @inheritDoc
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $type = $input->getOption(self::OPTION_TYPE);
        $missingOnly = $input->getOption(self::OPTION_MISSING_ONLY);

        $types = $type ? [$type] : ['product', 'category', 'cms_page'];
        $totalMissing = 0;
        $totalEntities = 0;

        foreach ($types as $entityType) {
            $rows = $this->auditEntityType($entityType, $missingOnly);
            if (empty($rows)) {
                $output->writeln(sprintf('<info>No %s entities to audit.</info>', $entityType));
                continue;
            }

            $missingCount = count(array_filter($rows, fn($r) => $r[3] === 'Missing'));
            $totalMissing += $missingCount;
            $totalEntities += count($rows);

            $output->writeln(sprintf("\n<comment>%s entities (%d total, %d missing):</comment>",
                ucfirst($entityType), count($rows), $missingCount));

            $table = new Table($output);
            $table->setHeaders(['ID', 'Name', 'Has OG Title', 'Status'])
                ->setRows($rows);
            $table->render();
        }

        $output->writeln(sprintf(
            "\n<info>Audit complete: %d/%d entities missing OpenGraph metadata.</info>",
            $totalMissing,
            $totalEntities
        ));

        return Command::SUCCESS;
    }

    /**
     * Audit a single entity type and return table rows.
     *
     * @param string $entityType
     * @param bool $missingOnly
     * @return array
     */
    private function auditEntityType(string $entityType, bool $missingOnly): array
    {
        $rows = [];
        switch ($entityType) {
            case 'product':
                $rows = $this->auditProducts($missingOnly);
                break;
            case 'category':
                $rows = $this->auditCategories($missingOnly);
                break;
            case 'cms_page':
                $rows = $this->auditCmsPages($missingOnly);
                break;
        }
        return $rows;
    }

    /**
     * Audit products for OG metadata.
     *
     * @param bool $missingOnly
     * @return array
     */
    private function auditProducts(bool $missingOnly): array
    {
        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('name')
            ->addAttributeToFilter('status', ['eq' => 1]);

        $rows = [];
        foreach ($collection as $product) {
            $entityId = (int) $product->getId();
            $hasMetadata = $this->hasMetadata(MetadataInterface::ENTITY_TYPE_PRODUCT, $entityId);
            $status = $hasMetadata ? 'Complete' : 'Missing';
            if ($missingOnly && $hasMetadata) {
                continue;
            }
            $rows[] = [
                $entityId,
                $product->getName(),
                $hasMetadata ? 'Yes' : 'No',
                $status,
            ];
        }
        return $rows;
    }

    /**
     * Audit categories for OG metadata.
     *
     * @param bool $missingOnly
     * @return array
     */
    private function auditCategories(bool $missingOnly): array
    {
        $collection = $this->categoryCollectionFactory->create();
        $collection->addAttributeToSelect('name')
            ->addAttributeToFilter('is_active', ['eq' => 1]);

        $rows = [];
        foreach ($collection as $category) {
            $entityId = (int) $category->getId();
            $hasMetadata = $this->hasMetadata(MetadataInterface::ENTITY_TYPE_CATEGORY, $entityId);
            $status = $hasMetadata ? 'Complete' : 'Missing';
            if ($missingOnly && $hasMetadata) {
                continue;
            }
            $rows[] = [
                $entityId,
                $category->getName(),
                $hasMetadata ? 'Yes' : 'No',
                $status,
            ];
        }
        return $rows;
    }

    /**
     * Audit CMS pages for OG metadata.
     *
     * @param bool $missingOnly
     * @return array
     */
    private function auditCmsPages(bool $missingOnly): array
    {
        $collection = $this->pageCollectionFactory->create();
        $collection->addFieldToFilter('is_active', ['eq' => 1]);

        $rows = [];
        foreach ($collection as $page) {
            $entityId = (int) $page->getId();
            $hasMetadata = $this->hasMetadata(MetadataInterface::ENTITY_TYPE_CMS_PAGE, $entityId);
            $status = $hasMetadata ? 'Complete' : 'Missing';
            if ($missingOnly && $hasMetadata) {
                continue;
            }
            $rows[] = [
                $entityId,
                $page->getTitle(),
                $hasMetadata ? 'Yes' : 'No',
                $status,
            ];
        }
        return $rows;
    }

    /**
     * Check if an entity has any OG metadata.
     *
     * @param string $entityType
     * @param int $entityId
     * @return bool
     */
    private function hasMetadata(string $entityType, int $entityId): bool
    {
        $records = $this->metadataRepository->getListByEntity($entityType, $entityId);
        foreach ($records as $record) {
            if ($record->getOgTitle() || $record->getOgDescription() || $record->getOgImage()) {
                return true;
            }
        }
        return false;
    }
}
