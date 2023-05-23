<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel\DataLayer;

use Linets\RetailRocket\Api\ConfigInterface;
use Linets\RetailRocket\Model\Builder\Request\ProductRequestBuilder;
use Linets\RetailRocket\ViewModel\Configuration;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Registry;
use Magento\Framework\Serialize\SerializerInterface;

class Product extends Configuration
{

    /**
     * @var \Linets\RetailRocket\Model\Builder\Request\ProductRequestBuilder
     */
    private ProductRequestBuilder $builder;
    /**
     * @var \Magento\Framework\Registry
     */
    private Registry $registry;
    /**
     * @var \Magento\Framework\Serialize\SerializerInterface
     */
    private SerializerInterface $serializer;
    private array $product = [];

    /**
     * @param \Linets\RetailRocket\Api\ConfigInterface $config
     * @param \Magento\Framework\Serialize\SerializerInterface $serializer
     * @param \Linets\RetailRocket\Model\Builder\Request\ProductRequestBuilder $builder
     * @param \Magento\Framework\Registry $registry
     */
    public function __construct(
        ConfigInterface       $config,
        SerializerInterface   $serializer,
        ProductRequestBuilder $builder,
        Registry              $registry
    )
    {
        $this->builder = $builder;
        $this->registry = $registry;
        $this->serializer = $serializer;
        parent::__construct($config, $serializer);
    }

    /**
     * @return string
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getProductDetail(): string
    {
        $product = $this->getProduct();
        return $this->serializer->serialize($product['product_detail']);
    }

    /**
     * @return int
     */
    public function getProductId(): int
    {
        $product = $this->registry->registry('product');
        return (int)$product->getEntityId();
    }

    /**
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getProductChildren()
    {
        $product = $this->getProduct();
        return $this->serializer->serialize($product['product_detail_children']);
    }

    /**
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getProduct(): array
    {
        if (empty($this->product)) {
            $this->product = $this->builder->setProduct($this->registry->registry('product'))
                ->setRequestId(1)
                ->build();
        }
        return $this->product;
    }

    /**
     * @return string|null
     */
    public function getProductType(): ?string
    {
        /** @var ProductInterface $product */
        $product = $this->registry->registry('product');
        return $product->getTypeId();
    }

}
