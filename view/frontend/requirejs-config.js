/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

var config = {
    config: {
        map: {
            '*': {
                'rrUrlObserver': 'Linets_RetailRocket/js/url-observer'
            }
        },
        mixins: {
            'Magento_Catalog/js/catalog-add-to-cart': {
                'Linets_RetailRocket/js/catalog-add-to-cart-mixin': true,
            },
            'Magento_Checkout/js/view/payment/default.js': {
                'Linets_RetailRocket/js/model/after-place-order-mixin': true,
            },
            'Magento_Checkout/js/action/place-order': {
                'Linets_RetailRocket/js/model/place-order-mixin': true,
            }
        }
    }
};
