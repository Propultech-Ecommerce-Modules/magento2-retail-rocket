<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel\DataLayer;

use Linets\RetailRocket\Api\ConfigInterface;
use Linets\RetailRocket\ViewModel\Configuration;
use Magento\Checkout\Model\Session;
use Magento\Framework\Serialize\SerializerInterface;

class Cart extends Configuration
{
    /**
     * @var \Magento\Checkout\Model\Session
     */
    private Session $checkoutSession;

    /**
     * @param \Linets\RetailRocket\Api\ConfigInterface $config
     * @param \Magento\Framework\Serialize\SerializerInterface $serializer
     * @param \Magento\Checkout\Model\Session $checkoutSession
     */
    public function __construct(
        ConfigInterface     $config,
        SerializerInterface $serializer,
        Session             $checkoutSession
    ) {
        $this->checkoutSession = $checkoutSession;
        parent::__construct($config, $serializer);
    }

    /**
     * Retrieves products in cart
     *
     * @return string
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getProductsInCart(): string
    {
        $productIds = [];
        $cart = $this->checkoutSession->getQuote();

        foreach ($cart->getAllItems() as $item) {
            if ($item->getProductType() != 'configurable') {
                $productIds[] = (int)$item->getProductId();
            }
        }

        return implode(',', $productIds);
    }
}
