<?php
declare(strict_types=1);

namespace Lenys\ProductBlocker\Controller\Country;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Lenys\ProductBlocker\Helper\Cart as CartHelper;
use Lenys\ProductBlocker\Helper\Config;
use Lenys\ProductBlocker\Model\Session;

class Save implements HttpPostActionInterface, CsrfAwareActionInterface
{
    private RequestInterface $request;
    private JsonFactory $jsonFactory;
    private Session $session;
    private Config $config;
    private CartHelper $cartHelper;

    public function __construct(
        RequestInterface $request,
        JsonFactory $jsonFactory,
        Session $session,
        Config $config,
        CartHelper $cartHelper
    ) {
        $this->request     = $request;
        $this->jsonFactory = $jsonFactory;
        $this->session     = $session;
        $this->config      = $config;
        $this->cartHelper  = $cartHelper;
    }

    public function execute()
    {
        $result      = $this->jsonFactory->create();
        $countryCode = trim((string) $this->request->getParam('country_code'));

        if (empty($countryCode)) {
            return $result->setData(['success' => false, 'message' => (string) __('Please select a country.')]);
        }

        if(!$this->config->isEnabled()) return;

        $previousCountry = $this->session->getSelectedCountry();
        $countryChanged  = $previousCountry !== $countryCode;

        $this->session->setSelectedCountry($countryCode);

        $removedItems = [];

        $removedItems = $this->cartHelper->removeRestrictedCartItems($countryCode);


        return $result->setData([
            'success'       => true,
            'removed_items' => $removedItems,
        ]);
    }

    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        return null;
    }

    public function validateForCsrf(RequestInterface $request): ?bool
    {
        return true;
    }
}
