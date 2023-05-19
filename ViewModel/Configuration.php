<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\ViewModel;

use Linets\RetailRocket\Api\ConfigInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Configuration implements ArgumentInterface
{
    /**
     * @var \Linets\RetailRocket\Api\ConfigInterface
     */
    private ConfigInterface $config;
    /**
     * @var \Magento\Framework\Serialize\SerializerInterface
     */
    private SerializerInterface $serializer;

    /**
     * @param \Linets\RetailRocket\Api\ConfigInterface $config
     * @param \Magento\Framework\Serialize\SerializerInterface $serializer
     */
    public function __construct(
        ConfigInterface     $config,
        SerializerInterface $serializer
    )
    {
        $this->config = $config;
        $this->serializer = $serializer;
    }

    /**
     * @return int
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getRootCategoryId(): int
    {
        return (int)$this->config->getStore()->getRootCategoryId();
    }

    /**
     * @return int
     */
    public function getStoreId(): int
    {
        return (int)$this->config->getStore()->getId();
    }

    /**
     * @return string
     */
    public function getExitIntentBar(): string
    {
        return $this->config->getExitIntentBarBlockId();
    }

    /**
     * @return string
     */
    public function getPartnerId(): string
    {
        return $this->config->getPartnerId();
    }

    /**
     * @return string
     */
    public function getSuccessPageUrls(): string
    {
        return $this->serializer->serialize(
            $this->config->getSuccessPageUrls()
        );
    }

    /**
     * @return array
     */
    public function getCategoryBlackList(): array
    {
        return $this->config->getCategoriesBlackListIds();
    }

    /**
     * @return string
     */
    public function getCategoryPage(): string
    {
        return $this->config->getCategoryPageBlockId();
    }

    /**
     * @return string
     */
    public function getSimilarProducts(): string
    {
        return $this->config->getSimilarProductsBlockId();
    }

    /**
     * @return string
     */
    public function getRelatedProducts(): string
    {
        return $this->config->getRelatedProductsBlockId();
    }

    /**
     * @return string
     */
    public function getCrossSellProducts()
    {
        return $this->config->getCrossSellProductsBlockId();
    }

    /**
     * @return string
     */
    public function getEmptyCart()
    {
        return $this->serializer->serialize(
            $this->config->getEmptyCartBlockId()
        );
    }

    /**
     * @return string
     */
    public function getSearchWithResults()
    {
        return $this->config->getSearchWithResultsBlockId();
    }

    /**
     * @return string
     */
    public function getSearchWithNoResults()
    {
        return $this->config->getSearchWithNoResultsBlockId();
    }
}
