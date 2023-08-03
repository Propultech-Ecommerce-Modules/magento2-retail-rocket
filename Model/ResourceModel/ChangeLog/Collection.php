<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel\ChangeLog;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init(
            \Linets\RetailRocket\Model\ChangeLog::class,
            \Linets\RetailRocket\Model\ResourceModel\ChangeLog::class
        );
    }
}
