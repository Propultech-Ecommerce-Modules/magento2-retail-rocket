<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

namespace Linets\RetailRocket\Api\Data;

interface TransactionResultInterface
{
    /**
     * Get Transaction email
     *
     * @return string
     */
    public function getEmail(): string;

    /**
     * Get transaction ID
     *
     * @return string
     */
    public function getIncrementId(): string;

    /**
     * Get transaction items
     *
     * @return \Linets\RetailRocket\Api\Data\ItemInterface[]
     */
    public function getItems();

    /**
     * Set transaction email
     *
     * @param string $email
     * @return mixed
     */
    public function setEmail(string $email);

    /**
     * Set Transaction ID
     *
     * @param string $incrementId
     * @return mixed
     */
    public function setIncrementId(string $incrementId);

    /**
     * Set transaction items
     *
     * @param \Linets\RetailRocket\Api\Data\ItemInterface[] $items
     * @return mixed
     */
    public function setItems($items);
}
