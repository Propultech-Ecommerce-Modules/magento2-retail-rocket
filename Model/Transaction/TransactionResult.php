<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Transaction;

use Linets\RetailRocket\Api\Data\TransactionResultInterface;

class TransactionResult implements TransactionResultInterface
{
    /**
     * @var string
     */
    protected string $email;
    /**
     * @var string
     */
    protected string $incrementId;
    /**
     * @var array
     */
    protected array $items;

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @return string
     */
    public function getIncrementId(): string
    {
        return $this->incrementId;
    }

    /**
     * @return array|\Linets\RetailRocket\Api\Data\ItemInterface[]
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * @param string $email
     * @return void
     */
    public function setEmail(string $email)
    {
        $this->email = $email;
    }

    /**
     * @param string $incrementId
     * @return void
     */
    public function setIncrementId(string $incrementId)
    {
        $this->incrementId = $incrementId;
    }

    /**
     * @param \Linets\RetailRocket\Api\Data\ItemInterface[] $items
     * @return void
     */
    public function setItems($items)
    {
        $this->items = $items;
    }
}
