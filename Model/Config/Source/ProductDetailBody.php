<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Config\Source;

use Linets\RetailRocket\Api\Enum\ConfigurableJsonBodyInterface;
use Linets\RetailRocket\Api\Enum\SimpleJsonBodyInterface;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class ProductDetailBody extends AbstractSource
{

    /**
     * @return array
     */
    public function getAllOptions(): array
    {
        return $this->_options = $this->setOptionBody();
    }

    /**
     * @return array
     */
    private function setOptionBody(): array
    {
        $values = [
            ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL => ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT_DETAIL,
            ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT => ConfigurableJsonBodyInterface::CONFIGURABLE_PRODUCT,
            SimpleJsonBodyInterface::SIMPLE_PRODUCT_PARAMS => SimpleJsonBodyInterface::SIMPLE_PRODUCT_PARAMS,
            ConfigurableJsonBodyInterface::CONFIGURABLE_OTHER => ConfigurableJsonBodyInterface::CONFIGURABLE_OTHER
        ];

        $options = [];
        foreach ($values as $key => $value) {
            $options[] = ['label' => (string)$key, 'value' => $value];
        }
        if (count($options) > 0) {
            array_unshift(
                $options,
                ['title' => '', 'value' => '', 'label' => __('-- Please select a key for json body --')]
            );
        }

        return $options;
    }
}
