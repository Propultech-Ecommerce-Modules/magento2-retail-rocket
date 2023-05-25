<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

namespace Linets\RetailRocket\Api\Data;

interface ItemInterface
{
    /**
     * Get Item ID
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get Item Qty
     *
     * @return int
     */
    public function getQnt(): int;

    /**
     * Get Item price
     *
     * @return float
     */
    public function getPrice(): float;

    /**
     * Set Item ID
     *
     * @param int $id
     * @return mixed
     */
    public function setId(int $id);

    /**
     * Set Item Qty
     *
     * @param int $qnt
     * @return mixed
     */
    public function setQnt(int $qnt);

    /**
     * Set Item Price
     *
     * @param float $price
     * @return mixed
     */
    public function setPrice(float $price);
}
