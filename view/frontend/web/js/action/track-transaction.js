/*
 * Copyright (c) Linets 2023.
 * @author Jhonny Negrin <jnegrin@linets.cl>
 */
define(
    [
        'mage/storage',
        'underscore'
    ],
    function (storage, errorProcessor, fullScreenLoader, customerData, hooks, _) {
        'use strict';

        return function (serviceUrl) {
            let headers = {}, redirectURL = '';
            return storage.get(
                serviceUrl, true, 'application/json', headers
            ).done((order) => {
                (window["rrApiOnReady"] = window["rrApiOnReady"] || []).push(function () {
                    try {
                        rrApi.setEmail(order.email);
                        rrApi.order({
                            'transaction': order.incrementId,
                            'items': order.items
                        });
                    } catch (e) {
                        console.log('Error retailRocket', e.message, e);
                    }
                });
            });
        };
    }
);
