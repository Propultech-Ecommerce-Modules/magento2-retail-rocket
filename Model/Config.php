<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Model;

use Linets\RetailRocket\Api\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;

class Config implements ConfigInterface
{
    /**
     * @var \Magento\Framework\App\Config\ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    /**
     * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     */
    public function __construct(
        ScopeConfigInterface  $scopeConfig,
        StoreManagerInterface $storeManager
    )
    {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }

    /**
     * @inheritdoc
     */
    public function getSection(string $group = ''): array
    {
        $section = ConfigInterface::XML_CONFIG_PATH_SECTION . (!empty($group) ? $group : '');
        return (array)$this->scopeConfig->getValue($section);
    }

    /**
     * @inheritdoc
     */
    public function isModuleEnabled(): bool
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_GENERAL
            . ConfigInterface::XML_CONFIG_PATH_MODULE_ENABLED,
            true
        );
    }

    /**
     * Get Config value by scope
     *
     * @param string $path
     * @param bool $isFlag
     * @return mixed
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    protected function getConfig(string $path, bool $isFlag = false)
    {
        $method = $isFlag ? 'isSetFlag' : 'getValue';

        return $this->scopeConfig->$method(
            ConfigInterface::XML_CONFIG_PATH_SECTION . $path,
            ScopeInterface::SCOPE_STORES,
            $this->getStore()->getId()
        );
    }

    /**
     * @inheritdoc
     */
    public function getStore(): StoreInterface
    {
        return $this->storeManager->getStore();
    }

    /**
     * @inheritdoc
     */
    public function getPartnerId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_PARTNER_ID
        );
    }

    /**
     * @inheritdoc
     */
    public function getCategoriesBlackListIds(): array
    {
        $categories = $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_CATEGORIES_BLACKLIST
        ) ?? '';
        return explode(',', $categories);
    }

    /**
     * @inheritdoc
     */
    public function isImageResizeEnabled(): bool
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_IMAGE_RESIZE_ENABLED
        );
    }

    /**
     * @inheritdoc
     */
    public function getSuccessPageUrls(): array
    {
        $pages = $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_SUCCESS_PAGES_URLS
        );
        return explode(PHP_EOL, $pages);
    }

    /**
     * @inheritdoc
     */
    public function getTrackFormsUrls(): array
    {
        $forms = $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_EMAIL_TRACK_FORMS_URLS
        );
        return explode(PHP_EOL, $forms);
    }

    /**
     * @inheritdoc
     */
    public function getTrackFormsFields(): array
    {
        $fields = $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_CONFIG
            . ConfigInterface::XML_CONFIG_PATH_EMAIL_TRACK_FORMS_FIELDS
        );
        return explode(PHP_EOL, $fields);
    }

    /**
     * @inheritdoc
     */
    public function getExitIntentBarBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_EXIT_INTENT_BAR
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getCategoryPageBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_CATEGORY
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getSimilarProductsBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_SIMILAR_PRODUCTS
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getRelatedProductsBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_RELATED_PRODUCTS
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getCrossSellProductsBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_RELATED_PRODUCTS_CART
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getEmptyCartBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_EMPTY_CART
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getSearchWithResultsBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_SEARCH
        ) ?? '';
    }

    /**
     * @inheritdoc
     */
    public function getSearchWithNoResultsBlockId(): string
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_BLOCKS
            . ConfigInterface::XML_CONFIG_PATH_EMPTY_SEARCH
        ) ?? '';
    }

    /**
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function isAutoPushEnabled(): bool
    {
        return $this->getConfig(
            ConfigInterface::XML_CONFIG_PATH_GROUP_AUTOPUSH
            . ConfigInterface::XML_CONFIG_PATH_MODULE_ENABLED,
            true
        );
    }
}
