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
    ) {
        $this->config = $config;
        $this->serializer = $serializer;
    }

    /**
     * Get Root Category ID for current store
     *
     * @return int
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getRootCategoryId(): int
    {
        return (int)$this->config->getStore()->getRootCategoryId();
    }

    /**
     * Get current Store ID
     *
     * @return int
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getStoreId(): int
    {
        return (int)$this->config->getStore()->getId();
    }

    /**
     * Get Exit Intent Bar Block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getExitIntentBar(): string
    {
        return $this->config->getExitIntentBarBlockId();
    }

    /**
     * Get Partner ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getPartnerId(): string
    {
        return $this->config->getPartnerId();
    }

    /**
     * Get Success pages urls
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSuccessPageUrls(): string
    {
        return $this->serializer->serialize(
            $this->config->getSuccessPageUrls()
        );
    }

    /**
     * Get tracked forms urls
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTrackFormsUrls(): string
    {
        return $this->serializer->serialize(
            $this->config->getTrackFormsUrls()
        );
    }

    /**
     * Get tracked forms fields
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTrackFormsFields(): string
    {
        return $this->serializer->serialize(
            $this->config->getTrackFormsFields()
        );
    }

    /**
     * Get categories black list
     *
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCategoryBlackList(): array
    {
        return $this->config->getCategoriesBlackListIds();
    }

    /**
     * Get category page block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCategoryPage(): string
    {
        return $this->config->getCategoryPageBlockId();
    }

    /**
     * Get similar products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSimilarProducts(): string
    {
        return $this->config->getSimilarProductsBlockId();
    }

    /**
     * Get related products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getRelatedProducts(): string
    {
        return $this->config->getRelatedProductsBlockId();
    }

    /**
     * Get cross-sell products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCrossSellProducts(): string
    {
        return $this->config->getCrossSellProductsBlockId();
    }

    /**
     * Get empty block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getEmptyCart(): string
    {
        return $this->serializer->serialize(
            $this->config->getEmptyCartBlockId()
        );
    }

    /**
     * Get search with results block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSearchWithResults(): string
    {
        return $this->config->getSearchWithResultsBlockId();
    }

    /**
     * Get search without results block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSearchWithNoResults()
    {
        return $this->config->getSearchWithNoResultsBlockId();
    }
}
