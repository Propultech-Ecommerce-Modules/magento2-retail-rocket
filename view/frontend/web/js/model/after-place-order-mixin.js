/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

define([
    'jquery',
    'underscore',
    'Magento_Checkout/js/model/quote',
], function ($, _, quote) {
    'use strict';

    const mixin = {

        /**
         * After place order callback
         */
        afterPlaceOrder: function () {
            /* this._super();*/
            console.log('EL QUUUUUOOOOOTEEEEE', quote);
            console.log('Jhonny AQUIIII EN EL MIXIN');
        }
    };

    return function (target) {
        return target.extend(mixin);
    };
});
