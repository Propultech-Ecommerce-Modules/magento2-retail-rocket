/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
define([
    'jquery',
    'underscore',
    'mage/utils/wrapper',
    'Magento_Checkout/js/model/quote'
], function ($, _, wrapper, quote) {
    'use strict';

    return function (placeOrderAction) {
        return wrapper.wrap(placeOrderAction, function (originalAction, paymentData, messageContainer) {
            let result;

            $.when(
                result = originalAction(paymentData, messageContainer)
            ).done((orderId) => {
                if (_.isUndefined(orderId) || !_.isNumber(parseInt(orderId))) {
                    console.log('Order is undefined or non numeric');
                    return;
                }
                let storage = $.initNamespaceStorage('rr-storage').localStorage;
                storage.set('order_id', orderId);
                storage.set('quote_id', quote.getQuoteId());
            });

            return result;
        });
    };
});
