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
     * @inheritdoc
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @inheritdoc
     */
    public function setEmail(string $email)
    {
        $this->email = $email;
    }

    /**
     * @inheritdoc
     */
    public function getIncrementId(): string
    {
        return $this->incrementId;
    }

    /**
     * @inheritdoc
     */
    public function setIncrementId(string $incrementId)
    {
        $this->incrementId = $incrementId;
    }

    /**
     * @inheritdoc
     */
    public function getItems()
    {
        return $this->items;
    }

    /**
     * @inheritdoc
     */
    public function setItems($items)
    {
        $this->items = $items;
    }
}
