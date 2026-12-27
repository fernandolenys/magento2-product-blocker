<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Helper;

use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

class Cart extends AbstractHelper
{
    private CheckoutSession $checkoutSession;
    private ImageHelper $imageHelper;

    public function __construct(
        Context $context,
        CheckoutSession $checkoutSession,
        ImageHelper $imageHelper
    ) {
        parent::__construct($context);
        $this->checkoutSession = $checkoutSession;
        $this->imageHelper     = $imageHelper;
    }

    /**
     * Remove cart items whose restricted_countries contains the given country.
     * Returns an array of removed products with name and thumbnail image URL.
     *
     * @return array<array{name: string, image: string}>
     */
    public function removeRestrictedCartItems(string $countryCode): array
    {
        $quote   = $this->checkoutSession->getQuote();
        $removed = [];

        foreach ($quote->getAllVisibleItems() as $item) {
            $product = $item->getProduct();
            $product->load($product->getId());
            $restricted = $product->getData('restricted_countries');

            if (empty($restricted)) {
                continue;
            }

            if (in_array($countryCode, explode(',', $restricted), true)) {
                $removed[] = [
                    'name'  => $item->getName(),
                    'image' => $this->imageHelper
                        ->init($product, 'product_thumbnail_image')
                        ->resize(80, 80)
                        ->getUrl(),
                ];
                $quote->removeItem($item->getId());
            }
        }

        if (!empty($removed)) {
            $quote->collectTotals()->save();
        }

        return $removed;
    }
}
