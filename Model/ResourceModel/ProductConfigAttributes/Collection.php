<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes;

use Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

/**
 * Class Collection
 */
class Collection extends AbstractCollection
{

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init(
            \Linets\RetailRocket\Model\ProductConfigAttributes::class,
            ProductConfigAttributes::class
        );
    }
}
