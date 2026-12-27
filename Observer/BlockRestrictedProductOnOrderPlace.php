<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Observer;

use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Sales\Model\Order;
use Lenys\ProductBlocker\Helper\Config;
use Lenys\ProductBlocker\Model\Session;

class BlockRestrictedProductOnOrderPlace implements ObserverInterface
{
    private Config $config;
    private Session $session;
    private ProductFactory $productFactory;
    private ManagerInterface $messageManager;

    public function __construct(
        Config $config,
        Session $session,
        ProductFactory $productFactory,
        ManagerInterface $messageManager
    ) {
        $this->config         = $config;
        $this->session        = $session;
        $this->productFactory = $productFactory;
        $this->messageManager = $messageManager;
    }

    public function execute(Observer $observer): void
    {
        if (!$this->config->isEnabled()) {
            return;
        }

        /** @var Order $order */
        $order = $observer->getEvent()->getOrder();

        $countryCode = $this->resolveCountry($order);
        if (empty($countryCode)) {
            return;
        }

        foreach ($order->getAllVisibleItems() as $item) {
            $product = $this->productFactory->create()->load($item->getProductId());
            $restricted = $product->getData('restricted_countries');

            if (empty($restricted)) {
                continue;
            }

            if (in_array($countryCode, explode(',', $restricted), true)) {
                $message = __(
                    'The product "%1" is not available in your country (%2) and cannot be purchased.',
                    $item->getName(),
                    $countryCode
                );
                $this->messageManager->addErrorMessage($message);
                throw new LocalizedException($message);
            }
        }
    }

    private function resolveCountry(Order $order): ?string
    {
        $shipping = $order->getShippingAddress();
        if ($shipping && $shipping->getCountryId()) {
            return $shipping->getCountryId();
        }

        $billing = $order->getBillingAddress();
        if ($billing && $billing->getCountryId()) {
            return $billing->getCountryId();
        }

        return $this->session->getSelectedCountry();
    }
}
