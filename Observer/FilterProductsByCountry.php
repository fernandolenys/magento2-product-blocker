<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Lenys\ProductBlocker\Helper\Config;
use Lenys\ProductBlocker\Model\Session;

class FilterProductsByCountry implements ObserverInterface
{
    private Config $config;
    private Session $session;

    public function __construct(
        Config $config,
        Session $session
    ) {
        $this->config  = $config;
        $this->session = $session;
    }

    public function execute(Observer $observer): void
    {
        if (!$this->config->isEnabled() || !$this->config->isCountryFilterEnabled()) {
            return;
        }

        $countryCode = $this->session->getSelectedCountry();
        if (empty($countryCode)) {
            return;
        }

        /** @var \Magento\Catalog\Model\ResourceModel\Product\Collection $collection */
        $collection = $observer->getEvent()->getCollection();

        /*
         * Show the product if any of these OR conditions is true:
         *   - restricted_countries IS NULL       → attribute not set
         *   - restricted_countries = ''          → empty, no restriction
         *   - NOT FIND_IN_SET(country, value)    → country not in the restricted list
         */
        $collection->addAttributeToFilter([
            ['attribute' => 'restricted_countries', 'null'    => true],
            ['attribute' => 'restricted_countries', 'eq'      => ''],
            ['attribute' => 'restricted_countries', 'nfinset' => $countryCode],
        ]);
    }
}
