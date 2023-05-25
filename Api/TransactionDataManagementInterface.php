<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Api;

use Linets\RetailRocket\Api\Data\TransactionResultInterface;

interface TransactionDataManagementInterface
{

    /**
     * GET for TransactionData api
     *
     * @param int $orderId
     * @param string|int $quoteId
     * @return \Linets\RetailRocket\Api\Data\TransactionResultInterface
     */
    public function getTransactionData(int $orderId, $quoteId): TransactionResultInterface;
}
