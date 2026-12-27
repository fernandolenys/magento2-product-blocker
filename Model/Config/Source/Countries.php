<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Model\Config\Source;

use Magento\Directory\Model\ResourceModel\Country\CollectionFactory;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class Countries extends AbstractSource
{
    private CollectionFactory $collectionFactory;

    public function __construct(CollectionFactory $collectionFactory)
    {
        $this->collectionFactory = $collectionFactory;
    }

    public function getAllOptions(): array
    {
        if ($this->_options === null) {
            $this->_options = $this->collectionFactory->create()
                ->loadByStore()
                ->toOptionArray(false);
        }

        return $this->_options;
    }
}
