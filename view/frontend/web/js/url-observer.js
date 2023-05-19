/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */

define([
    'jquery',
    'underscore',
    'Linets_RetailRocket/js/action/track-transaction',
    'jquery/ui'
], function ($, _, orderTracker) {
    $.widget('mage.rrUrlObserver', {
        options: {
            serviceUrl: '',
            successPageUrls: [],
            formUrls: [],
            formFields: []
        },
        /**
         * Widget initialization
         * @private
         */
        _create: function () {
            if (this.matchUrl(this.options.successPageUrls)) {
                let storage = $.initNamespaceStorage('rr-storage').localStorage;

                this.triggerTransactionTracker(this.options.serviceUrl, {
                    'orderId': storage.get('order_id'),
                    'quoteId': storage.get('quote_id')
                });
            } else {
                this.clearTransactionStorage();
            }
        },
        /**
         * Match current Url and return
         * @return {Boolean}
         */
        matchUrl: (urls) => {
            let matched = false, currentUrl = window.location.pathname;

            if (!_.isArray(urls)) {
                return false;
            }
            urls.forEach((url) => {
                if (!matched && currentUrl.indexOf(url) >= 0) {
                    matched = true;
                }
            });
            return matched;
        },
        /**
         * Pushes data to Retail Rocket (Transaction Tracker)
         * @return {void}
         */
        triggerTransactionTracker: (serviceUrl, order) => {
            if (_.isUndefined(order) || _.isEmpty(order)) {
                return;
            }

            orderTracker(serviceUrl + '/' + order.orderId + '/' + order.quoteId);
        },
        clearTransactionStorage: () => {
            let storage = $.initNamespaceStorage('rr-storage').localStorage;
            storage.removeAll();
        }
    });

    return $.mage.rrUrlObserver;
});
