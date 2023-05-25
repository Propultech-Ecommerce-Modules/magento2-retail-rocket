<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class ProductConfigAttributes
 */
class ProductConfigAttributes extends AbstractDb
{

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init('linets_retail_rocket_attributes', 'rocket_attribute_id');
    }
}
