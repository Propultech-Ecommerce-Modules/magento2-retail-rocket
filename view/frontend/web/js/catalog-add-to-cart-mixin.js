/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

define([
    'underscore',
    'jquery'
], function (_, $) {
    'use strict';

    let catalogAddToCartWidgetMixin = {
        /**
         * Handler for the form 'submit' event
         *
         * @param $form
         */
        submitForm: function ($form) {
            this._super($form);
            this.addToBasket($form);
        },
        addToBasket: ($form) => {
            try {
                const serialized = $form.serializeArray();
                let product = _.findWhere(serialized, { name: 'product' });
                if (_.isUndefined(product)) {
                    return;
                }
                let productId = product.value;

                // Prefer selected simple ID for configurable products, even without swatches (dropdowns, etc.)
                let selectedField = _.findWhere(serialized, { name: 'selected_configurable_option' });
                let selectedId = selectedField && selectedField.value ? selectedField.value : null;

                if (!selectedId) {
                    // Fallback to swatch renderer if present
                    let swatches = $('.swatch-opt-' + productId + ',#product_addtocart_form .swatch-opt');
                    if (swatches.length > 0) {
                        let renderer = swatches.data('mage-SwatchRenderer');
                        if (renderer && typeof renderer.getProduct === 'function') {
                            selectedId = renderer.getProduct() || null;
                        }
                    }
                }

                // Never send null/undefined
                rrApi.addToBasket(selectedId || productId);
            } catch (e) {
            }
        }
    };

    return function (catalogAddToCartWidget) {
        $.widget('mage.catalogAddToCart', catalogAddToCartWidget, catalogAddToCartWidgetMixin);
        return $.mage.catalogAddToCart;
    };
});
