<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Config extends AbstractHelper
{
    private const XML_PATH_ENABLED               = 'lenys_product_blocker/general/enabled';
    private const XML_PATH_ENABLE_COUNTRY_FILTER = 'lenys_product_blocker/general/enable_country_filter';

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function isCountryFilterEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLE_COUNTRY_FILTER,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
