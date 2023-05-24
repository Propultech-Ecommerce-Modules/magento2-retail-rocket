<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Block\Adminhtml;

use Linets\RetailRocket\Block\Adminhtml\GenericButton;
use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class SaveButton extends GenericButton implements ButtonProviderInterface
{

    /**
     * @return array
     */
    public function getButtonData(): array
    {
        return [
            'label' => __('Save'),
            'class' => 'save primary',
            'on_click' => sprintf("location.href = '%s';", $this->getUrl('retailrocket/index/save')),
            'data_attribute' => [
                'mage-init' => ['button' => ['retailrocket_label' => 'save']],
                'form-role' => 'save',
            ],
            'sort_order' => 90,
        ];
    }
}
