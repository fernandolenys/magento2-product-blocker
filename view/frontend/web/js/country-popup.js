define(['jquery'], function ($) {
    'use strict';

    var STORAGE_KEY = 'lenys_country';

    function openPopup(overlay) {
        overlay.classList.add('is-visible');
        overlay.classList.remove('is-closing');
    }

    function closePopup(overlay) {
        overlay.classList.add('is-closing');
        setTimeout(function () {
            overlay.classList.remove('is-visible', 'is-closing');
        }, 300);
    }

    return function (config) {
        var overlay   = document.getElementById('country-popup-overlay');
        var select    = document.getElementById('country-popup-select');
        var btn       = document.getElementById('country-popup-submit');
        var iconBtn   = document.getElementById('country-selector-btn');

        if (!overlay) {
            return;
        }

        // Bind header icon to always open the popup
        if (iconBtn) {
            iconBtn.addEventListener('click', function () {
                openPopup(overlay);
            });
        }

        // Auto-open on first visit (no selection in localStorage)
        if (!localStorage.getItem(STORAGE_KEY)) {
            openPopup(overlay);
        }

        select.addEventListener('change', function () {
            btn.disabled = !this.value;
        });

        btn.addEventListener('click', function () {
            var countryCode = select.value;

            if (!countryCode) {
                return;
            }

            btn.disabled = true;

            $.ajax({
                url: config.saveUrl,
                type: 'POST',
                dataType: 'json',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                data: { country_code: countryCode },
                success: function (response) {
                    if (response.success) {
                        localStorage.setItem(STORAGE_KEY, countryCode);
                        closePopup(overlay);

                        require([
                            'Magento_Customer/js/customer-data'
                        ], function (customerData) {
                            var sections = ['cart'];
                            customerData.invalidate(sections);
                            customerData.reload(sections, true);
                        });

                        setTimeout(function(){
                            window.location.reload();
                        },1500)
                    }
                    btn.disabled = false;
                },
                error: function () {
                    btn.disabled = false;
                }
            });
        });
    };
});
