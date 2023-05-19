<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

namespace Linets\RetailRocket\Api\Data;

interface TransactionResultInterface
{
    /**
     * @return string
     */
    public function getEmail(): string;

    /**
     * @return string
     */
    public function getIncrementId(): string;

    /**
     * @return \Linets\RetailRocket\Api\Data\ItemInterface[]
     */
    public function getItems();

    /**
     * @param string $email
     * @return mixed
     */
    public function setEmail(string $email);

    /**
     * @param string $incrementId
     * @return mixed
     */
    public function setIncrementId(string $incrementId);

    /**
     * @param \Linets\RetailRocket\Api\Data\ItemInterface[] $items
     * @return mixed
     */
    public function setItems($items);

}
