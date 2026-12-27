define([
    'jquery',
    'ko',
    'Magento_Checkout/js/model/quote',
    'Magento_Customer/js/customer-data'
], function ($, ko, quote, customerData) {
    'use strict';

    var STORAGE_KEY = 'lenys_country';

    function saveCountry(countryCode, saveUrl) {
        $.ajax({
            url:      saveUrl,
            type:     'POST',
            dataType: 'json',
            headers:  { 'X-Requested-With': 'XMLHttpRequest' },
            data:     { country_code: countryCode },
            success: function (response) {
                if (!response.success) {
                    return;
                }

                localStorage.setItem(STORAGE_KEY, countryCode);

                var removed = response.removed_items || [];

                if (removed.length) {
                    customerData.invalidate(['cart']);
                    customerData.reload(['cart'], true);

                    require(
                        ['Lenys_ProductBlocker/js/modal/restricted-products'],
                        function (showRestrictedModal) {
                            showRestrictedModal(removed);
                        }
                    );
                }
            }
        });
    }

    return function (config) {
        var prevCountryId = null;

        ko.computed(function () {
            var address = quote.shippingAddress();
            return address ? address.countryId : null;
        }).subscribe(function (countryId) {
            if (!countryId || countryId === prevCountryId) {
                return;
            }

            prevCountryId = countryId;

            saveCountry(countryId, config.saveUrl);
        });
    };
});
