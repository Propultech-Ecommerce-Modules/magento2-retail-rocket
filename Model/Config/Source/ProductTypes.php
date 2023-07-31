<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Config\Source;

use Magento\Catalog\Model\Product\TypeFactory;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class ProductTypes extends AbstractSource
{

    /**
     * @var TypeFactory
     */
    private TypeFactory $productTypeFactory;

    /**
     * ProductTypes constructor.
     * @param TypeFactory $productTypeFactory
     */
    public function __construct(
        TypeFactory $productTypeFactory
    ) {
        $this->productTypeFactory = $productTypeFactory;
    }

    /**
     * Returns all options array
     *
     * @return array
     */
    public function getAllOptions(): array
    {
        return $this->_options = $this->productTypesToOptions();
    }

    /**
     * Returns product type options
     *
     * @return array
     */
    private function productTypesToOptions(): array
    {
        $productTypeCollection = $this->productTypeFactory->create();
        $values = $productTypeCollection->getOptionArray();

        $options = [];
        foreach ($values as $key => $value) {
            $options[] = ['label' => (string)$value, 'value' => $key];
        }
        if (count($options) > 0) {
            array_unshift(
                $options,
                ['title' => '', 'value' => '', 'label' => __('-- Please select a product type --')]
            );
        }

        return $options;
    }
}
