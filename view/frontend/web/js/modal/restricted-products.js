define([
    'jquery',
    'mage/translate',
    'Magento_Ui/js/modal/modal'
], function ($, $t) {
    'use strict';

    /**
     * Build the HTML content for the modal from the removed items list.
     *
     * @param  {Array<{name: string, image: string}>} items
     * @return {jQuery}
     */
    function buildContent(items) {
        var $wrap = $('<div>').addClass('restricted-products-content');

        $('<p>').addClass('restricted-products-intro').text(
            $t('The following products are not available in your selected country and have been removed from your cart:')
        ).appendTo($wrap);

        var $list = $('<ul>').addClass('restricted-products-list').appendTo($wrap);

        $.each(items, function (_, item) {
            var $li   = $('<li>').addClass('restricted-product-item');
            var $img  = $('<img>').addClass('restricted-product-img').attr({ src: item.image, alt: item.name });
            var $name = $('<span>').addClass('restricted-product-name').text(item.name);
            $li.append($img).append($name).appendTo($list);
        });

        return $wrap;
    }

    /**
     * Show a Magento modal listing the removed products.
     *
     * @param {Array<{name: string, image: string}>} removedItems
     */
    return function (removedItems) {
        var $container = buildContent(removedItems).hide().appendTo('body');

        $container.modal({
            type:       'popup',
            responsive: true,
            title:      $t('Products removed from your cart'),
            buttons: [{
                text:  $t('OK'),
                class: 'action primary',
                click: function () {

                    this.closeModal();
                    location.reload();
                }
            }]
        });

        $container.on('modalclosed', function () {
            $(this).remove();
            location.reload();
        });

        $container.modal('openModal');
    };
});
