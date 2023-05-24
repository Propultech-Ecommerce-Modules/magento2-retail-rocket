<?php
/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

declare(strict_types=1);

namespace Linets\RetailRocket\Api;

use Magento\Store\Api\Data\StoreInterface;

interface ConfigInterface
{
    public const XML_CONFIG_PATH_SECTION = 'linets_retailrocket/';
    public const XML_CONFIG_PATH_GROUP_GENERAL = 'general/';
    public const XML_CONFIG_PATH_GROUP_CONFIG = 'general/configuration/';
    public const XML_CONFIG_PATH_GROUP_BLOCKS = 'general/blocks/';
    public const XML_CONFIG_PATH_MODULE_ENABLED = 'enabled';
    public const XML_CONFIG_PATH_PARTNER_ID = 'partner_id';
    public const XML_CONFIG_PATH_CATEGORIES_BLACKLIST = 'categories_black_list';
    public const XML_CONFIG_PATH_IMAGE_RESIZE_ENABLED = 'image_resize_enabled';
    public const XML_CONFIG_PATH_SUCCESS_PAGES_URLS = 'success_page_urls';
    public const XML_CONFIG_PATH_EMAIL_TRACK_FORMS_URLS = 'email_track_forms_urls';
    public const XML_CONFIG_PATH_EMAIL_TRACK_FORMS_FIELDS = 'email_track_forms_fields';
    public const XML_CONFIG_PATH_EXIT_INTENT_BAR = 'exit_intent_bar';
    public const XML_CONFIG_PATH_CATEGORY = 'category';
    public const XML_CONFIG_PATH_SIMILAR_PRODUCTS = 'similar_products';
    public const XML_CONFIG_PATH_RELATED_PRODUCTS = 'related_products';
    public const XML_CONFIG_PATH_RELATED_PRODUCTS_CART = 'related_products_cart';
    public const XML_CONFIG_PATH_EMPTY_CART = 'empty_cart';
    public const XML_CONFIG_PATH_SEARCH = 'search';
    public const XML_CONFIG_PATH_EMPTY_SEARCH = 'empty_search';

    /**
     *
     * @param string $group
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSection(string $group = ''): array;

    /**
     * Get if module enabled or not
     *
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function isModuleEnabled(): bool;

    /**
     * Get config partner ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getPartnerId(): string;

    /**
     * Get config categories blacklist
     *
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCategoriesBlackListIds(): array;

    /**
     * Get if image resize is enabled or not
     *
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function isImageResizeEnabled(): bool;

    /**
     * Get config success pages urls as array
     *
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSuccessPageUrls(): array;

    /**
     * Get config forms urls to track
     *
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTrackFormsUrls(): array;

    /**
     * Get config form fields to track
     *
     * @return array
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getTrackFormsFields(): array;

    /**
     * Get config exit intent bar ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getExitIntentBarBlockId(): string;

    /**
     * Get config category page block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCategoryPageBlockId(): string;

    /**
     * Get config similar products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSimilarProductsBlockId(): string;

    /**
     * Get config related products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getRelatedProductsBlockId(): string;

    /**
     * Get config cross-sell products block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCrossSellProductsBlockId(): string;

    /**
     * Get config empty cart block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getEmptyCartBlockId(): string;

    /**
     * Get config search with results block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSearchWithResultsBlockId(): string;

    /**
     * Get config search without results block ID
     *
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getSearchWithNoResultsBlockId(): string;

    /**
     * Get current store
     *
     * @return \Magento\Store\Api\Data\StoreInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getStore(): StoreInterface;
}
