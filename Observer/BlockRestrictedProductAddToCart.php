<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Observer;

use Magento\Catalog\Model\Product;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Lenys\ProductBlocker\Helper\Config;
use Lenys\ProductBlocker\Model\Session;

class BlockRestrictedProductAddToCart implements ObserverInterface
{
    private Config $config;
    private Session $session;
    private ManagerInterface $messageManager;

    public function __construct(
        Config $config,
        Session $session,
        ManagerInterface $messageManager
    ) {
        $this->config         = $config;
        $this->session        = $session;
        $this->messageManager = $messageManager;
    }

    public function execute(Observer $observer): void
    {
        if (!$this->config->isEnabled() ) {
            return;
        }

        $countryCode = $this->session->getSelectedCountry();
        if (empty($countryCode)) {
            return;
        }

        /** @var Product $product */
        $product = $observer->getEvent()->getProduct();
        $restricted = $product->getData('restricted_countries');

        if (empty($restricted)) {
            return;
        }

        if (in_array($countryCode, explode(',', $restricted), true)) {
            $message = __('This product is not available in your country (%1).', $countryCode);
            $this->messageManager->addErrorMessage($message);
            throw new \Exception($message);
        }
    }
}
