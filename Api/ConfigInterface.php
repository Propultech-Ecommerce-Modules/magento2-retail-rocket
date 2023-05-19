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
    const XML_CONFIG_PATH_SECTION = 'linets_retailrocket/';
    const XML_CONFIG_PATH_GROUP_GENERAL = 'general/';
    const XML_CONFIG_PATH_GROUP_CONFIG = 'general/configuration/';
    const XML_CONFIG_PATH_GROUP_BLOCKS = 'general/blocks/';
    const XML_CONFIG_PATH_MODULE_ENABLED = 'enabled';
    const XML_CONFIG_PATH_PARTNER_ID = 'partner_id';
    const XML_CONFIG_PATH_CATEGORIES_BLACKLIST = 'categories_black_list';
    const XML_CONFIG_PATH_IMAGE_RESIZE_ENABLED = 'image_resize_enabled';
    const XML_CONFIG_PATH_SUCCESS_PAGES_URLS = 'success_page_urls';
    const XML_CONFIG_PATH_EMAIL_TRACK_FORMS_URLS = 'email_track_forms_urls';
    const XML_CONFIG_PATH_EMAIL_TRACK_FORMS_FIELDS = 'email_track_forms_fields';
    const XML_CONFIG_PATH_EXIT_INTENT_BAR = 'exit_intent_bar';
    const XML_CONFIG_PATH_CATEGORY = 'category';
    const XML_CONFIG_PATH_SIMILAR_PRODUCTS = 'similar_products';
    const XML_CONFIG_PATH_RELATED_PRODUCTS = 'related_products';
    const XML_CONFIG_PATH_RELATED_PRODUCTS_CART = 'related_products_cart';
    const XML_CONFIG_PATH_EMPTY_CART = 'empty_cart';
    const XML_CONFIG_PATH_SEARCH = 'search';
    const XML_CONFIG_PATH_EMPTY_SEARCH = 'empty_search';

    /**
     * @param string $group
     * @return array
     */
    public function getSection(string $group = ''): array;

    /**
     * @return bool
     */
    public function isModuleEnabled(): bool;

    /**
     * @return string
     */
    public function getPartnerId(): string;

    /**
     * @return array
     */
    public function getCategoriesBlackListIds(): array;

    /**
     * @return bool
     */
    public function isImageResizeEnabled(): bool;

    /**
     * @return array
     */
    public function getSuccessPageUrls(): array;

    /**
     * @return array
     */
    public function getTrackFormsUrls(): array;

    /**
     * @return array
     */
    public function getTrackFormsFields(): array;

    /**
     * @return string
     */
    public function getExitIntentBarBlockId(): string;

    /**
     * @return string
     */
    public function getCategoryPageBlockId(): string;

    /**
     * @return string
     */
    public function getSimilarProductsBlockId(): string;

    /**
     * @return string
     */
    public function getRelatedProductsBlockId(): string;

    /**
     * @return string
     */
    public function getCrossSellProductsBlockId(): string;

    /**
     * @return string
     */
    public function getEmptyCartBlockId(): string;

    /**
     * @return string
     */
    public function getSearchWithResultsBlockId(): string;

    /**
     * @return string
     */
    public function getSearchWithNoResultsBlockId(): string;

    /**
     * @return \Magento\Store\Api\Data\StoreInterface
     */
    public function getStore(): StoreInterface;

}
