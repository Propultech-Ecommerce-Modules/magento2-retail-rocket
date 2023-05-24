<?php
declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes;

/**
 * Class Collection
 */
class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection {

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init(
            \Linets\RetailRocket\Model\ProductConfigAttributes::class,
            \Linets\RetailRocket\Model\ResourceModel\ProductConfigAttributes::class
        );
    }

}
