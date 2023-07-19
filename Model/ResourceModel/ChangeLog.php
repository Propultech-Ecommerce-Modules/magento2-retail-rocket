<?php

declare(strict_types=1);

namespace Linets\RetailRocket\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class ChangeLog extends AbstractDb
{

    /**
     * Init
     */
    protected function _construct(): void // phpcs:ignore PSR2.Methods.MethodDeclaration
    {
        $this->_init('linets_retail_rocket_change_log', 'product_change_id');
    }
}
