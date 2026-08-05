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

namespace DigitalSpyders\OpenGraphPlus\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Source model for validation mode options.
 */
class ValidationMode implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'soft', 'label' => __('Soft (warnings only)')],
            ['value' => 'strict', 'label' => __('Strict (blocks save)')],
        ];
    }
}
