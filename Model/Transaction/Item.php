<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Model\Transaction;

use Linets\RetailRocket\Api\Data\ItemInterface;

class Item implements ItemInterface
{

    /**
     * @var int
     */
    protected int $id;

    /**
     * @var int
     */
    protected int $qnt;

    /**
     * @var float
     */
    protected float $price;

    /**
     * @inheritdoc
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @inheritdoc
     */
    public function setId(int $id)
    {
        $this->id = $id;
    }

    /**
     * @inheritdoc
     */
    public function getQnt(): int
    {
        return $this->qnt;
    }

    /**
     * @inheritdoc
     */
    public function setQnt(int $qnt)
    {
        $this->qnt = $qnt;
    }

    /**
     * @inheritdoc
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @inheritdoc
     */
    public function setPrice(float $price)
    {
        $this->price = $price;
    }
}
