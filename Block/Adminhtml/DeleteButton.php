<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Block\Adminhtml;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{

    /**
     * @inheritdoc
     */
    public function getButtonData(): array
    {
        $data = [];
        if ($this->getId()) {
            $data = [
                'label' => __('Delete'),
                'on_click' => 'deleteConfirm(\'' . __(
                    'Are you sure you want to do this?'
                ) . '\', \'' . $this->getDeleteUrl() . '\', {data: {}})',
                'sort_order' => 20
            ];
        }

        return $data;
    }

    /**
     * Get delete button url.
     *
     * @return string
     */
    private function getDeleteUrl(): string
    {
        return $this->getUrl(
            '*/*/delete',
            ['rocket_attribute_id' => $this->getId(), 'id' => $this->getId()]
        );
    }
}
