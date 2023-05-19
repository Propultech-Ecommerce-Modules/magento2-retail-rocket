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
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return int
     */
    public function getQnt(): int
    {
        return $this->qnt;
    }

    /**
     * @return float
     */
    public function getPrice(): float
    {
        return $this->price;
    }

    /**
     * @param int $id
     * @return void
     */
    public function setId(int $id)
    {
        $this->id = $id;
    }

    /**
     * @param int $qnt
     * @return void
     */
    public function setQnt(int $qnt)
    {
        $this->qnt = $qnt;
    }

    /**
     * @param float $price
     * @return void
     */
    public function setPrice(float $price)
    {
        $this->price = $price;
    }
}
