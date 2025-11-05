<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\Config\Source;

use Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory;
use Magento\Framework\Data\Collection as CollectionAlias;
use Magento\Framework\Data\OptionSourceInterface;

class ProductAttributes implements OptionSourceInterface
{

    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * ProductAttributes constructor.
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        CollectionFactory $collectionFactory
    ) {
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Returns option array
     *
     * @return array
     */
    public function toOptionArray(): array
    {
        $options = [];
        $attributes = $this->collectionFactory->create()
            ->addFieldToFilter(['is_visible', 'attribute_code'], [['eq' => 1], ['eq' => 'sku']])
            ->addFieldToFilter(['is_user_defined', 'attribute_code'], [['eq' => 1], ['eq' => 'sku']])
            ->setOrder('frontend_label', CollectionAlias::SORT_ORDER_ASC);
        foreach ($attributes ?? [] as $attribute) {
            $options[] = [
                'value' => $attribute->getAttributeId(),
                'label' => $attribute->getDefaultFrontendLabel()
            ];
        }
        return $options;
    }
}
