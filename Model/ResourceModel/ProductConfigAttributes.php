<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel;

/**
 * Class ProductConfigAttributes
 */
class ProductConfigAttributes extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb {

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init('linets_retail_rocket_attributes', 'rocket_attribute_id');
    }

}
