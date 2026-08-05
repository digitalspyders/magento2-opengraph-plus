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
 * Source model for Twitter Card type options.
 */
class TwitterCard implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'summary', 'label' => __('Summary')],
            ['value' => 'summary_large_image', 'label' => __('Summary with Large Image')],
            ['value' => 'app', 'label' => __('App')],
            ['value' => 'player', 'label' => __('Player')],
        ];
    }
}
