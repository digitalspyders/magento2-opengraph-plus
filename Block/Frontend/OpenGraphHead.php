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

namespace DigitalSpyders\OpenGraphPlus\Block\Frontend;

use DigitalSpyders\OpenGraphPlus\Model\Resolver\MetadataResolverInterface;
use DigitalSpyders\OpenGraphPlus\ViewModel\OpenGraphViewModel;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

/**
 * Frontend block that renders OG/Twitter meta tags in the page head.
 * The resolver is injected via layout XML so different page types use different resolvers.
 */
class OpenGraphHead extends Template
{
    /**
     * @var OpenGraphViewModel
     */
    private $viewModel;

    /**
     * @param Context $context
     * @param OpenGraphViewModel $viewModel
     * @param array $data
     */
    public function __construct(
        Context $context,
        OpenGraphViewModel $viewModel,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->viewModel = $viewModel;
    }

    /**
     * Get the ViewModel, injecting the resolver from layout data if set.
     *
     * @return OpenGraphViewModel
     */
    public function getOpenGraphViewModel(): OpenGraphViewModel
    {
        $resolver = $this->getData('resolver');
        if ($resolver instanceof MetadataResolverInterface) {
            $this->viewModel->setResolver($resolver);
        }
        return $this->viewModel;
    }

    /**
     * Render the block only if the module is enabled.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        if (!$this->getOpenGraphViewModel()->isEnabled()) {
            return '';
        }
        return parent::_toHtml();
    }
}
