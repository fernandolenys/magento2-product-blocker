<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Block;

use Magento\Directory\Model\ResourceModel\Country\CollectionFactory;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class CountryPopup extends Template
{
    private CollectionFactory $countryCollectionFactory;

    public function __construct(
        Context $context,
        CollectionFactory $countryCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->countryCollectionFactory = $countryCollectionFactory;
    }

    public function getCountries(): array
    {
        return $this->countryCollectionFactory->create()
            ->loadByStore()
            ->toOptionArray(false);
    }

    public function getSaveUrl(): string
    {
        return $this->getUrl('product-blocker/country/save');
    }
}
