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

namespace DigitalSpyders\OpenGraphPlus\Plugin\Ui\DataProvider\Category;

use DigitalSpyders\OpenGraphPlus\Api\Data\MetadataInterface;
use DigitalSpyders\OpenGraphPlus\Plugin\Ui\DataProvider\AbstractOpenGraphDataProviderPlugin;

/**
 * Injects OG metadata into the Magento category form data provider.
 */
class OpenGraphCategoryDataProviderPlugin extends AbstractOpenGraphDataProviderPlugin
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
    protected function getRequestFieldName(): string
    {
        return 'id';
    }
}
