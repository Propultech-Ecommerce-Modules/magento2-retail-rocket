/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

var config = {
    config: {
        map: {
            '*':{
                'rr-add-to-cart-listener':'Linets_RetailRocket/js/rr-add-to-cart-listener'
            }
        },
        mixins: {
            'Magento_Catalog/js/catalog-add-to-cart': {
                'Linets_RetailRocket/js/catalog-add-to-cart-mixin': true,
            }
        }
    }
};
