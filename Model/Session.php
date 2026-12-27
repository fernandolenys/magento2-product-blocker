<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Model;

class Session extends \Magento\Framework\Session\SessionManager
{
    private const COUNTRY_KEY = 'selected_country';

    public function getSelectedCountry(): ?string
    {
        return $this->getData(self::COUNTRY_KEY) ?: null;
    }

    public function setSelectedCountry(string $countryCode): void
    {
        $this->setData(self::COUNTRY_KEY, $countryCode);
    }

    public function hasSelectedCountry(): bool
    {
        return (bool) $this->getSelectedCountry();
    }
}
