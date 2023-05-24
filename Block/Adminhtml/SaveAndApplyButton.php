<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Block\Adminhtml;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveAndApplyButton extends GenericButton implements ButtonProviderInterface
{

    /**
     * @inheritdoc
     */
    public function getButtonData(): array
    {
        return [
            'label' => __('Save and Apply'),
            'class' => 'save',
            'on_click' => '',
            'sort_order' => 80,
        ];
    }
}
