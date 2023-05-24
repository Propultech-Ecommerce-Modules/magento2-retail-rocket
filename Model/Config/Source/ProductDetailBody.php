<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Config\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Linets\RetailRocket\Api\Enum\ConfigurableJsonBody;
use Linets\RetailRocket\Api\Enum\SimpleJsonBody;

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
            ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL => ConfigurableJsonBody::CONFIGURABLE_PRODUCT_DETAIL,
            ConfigurableJsonBody::CONFIGURABLE_PRODUCT => ConfigurableJsonBody::CONFIGURABLE_PRODUCT,
            SimpleJsonBody::SIMPLE_PRODUCT_PARAMS => SimpleJsonBody::SIMPLE_PRODUCT_PARAMS,
            ConfigurableJsonBody::CONFIGURABLE_OTHER => ConfigurableJsonBody::CONFIGURABLE_OTHER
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
