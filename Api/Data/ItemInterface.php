<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

namespace Linets\RetailRocket\Api\Data;

interface ItemInterface
{
    /**
     * @return int
     */
    public function getId(): int;

    /**
     * @return int
     */
    public function getQnt(): int;

    /**
     * @return float
     */
    public function getPrice(): float;

    /**
     * @param int $id
     * @return mixed
     */
    public function setId(int $id);

    /**
     * @param int $qnt
     * @return mixed
     */
    public function setQnt(int $qnt);

    /**
     * @param float $price
     * @return mixed
     */
    public function setPrice(float $price);

}
