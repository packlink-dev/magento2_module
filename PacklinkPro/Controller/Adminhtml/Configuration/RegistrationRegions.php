<?php
/**
 * @package    Packlink_PacklinkPro
 * @author     Packlink Shipping S.L.
 * @copyright  2021 Packlink
 */

namespace Packlink\PacklinkPro\Controller\Adminhtml\Configuration;

use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Framework\Controller\Result\JsonFactory;
use Packlink\PacklinkPro\Bootstrap;
use Packlink\PacklinkPro\IntegrationCore\BusinessLogic\Configuration as ConfigService;
use Packlink\PacklinkPro\IntegrationCore\BusinessLogic\Controllers\RegistrationRegionsController;
use Packlink\PacklinkPro\Services\BusinessLogic\RegistrationLinkService;

/**
 * Class RegistrationRegions
 *
 * @package Packlink\PacklinkPro\Controller\Adminhtml\Configuration
 */
class RegistrationRegions extends Configuration
{
    /**
     * Packlink PRO onboarding product for the registration URL. Magento is not one of Packlink's onboarding products.
     */
    const ONBOARDING_PRODUCT = 'pro';

    /**
     * @var RegistrationRegionsController
     */
    private $baseController;
    /**
     * @var Session
     */
    private $authSession;
    /**
     * @var RegistrationLinkService
     */
    private $registrationLinkService;

    /**
     * RegistrationRegions constructor.
     *
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Packlink\PacklinkPro\Bootstrap $bootstrap
     * @param \Magento\Framework\Controller\Result\JsonFactory $jsonFactory
     * @param \Magento\Backend\Model\Auth\Session $session
     * @param \Packlink\PacklinkPro\Services\BusinessLogic\RegistrationLinkService $registrationLinkService
     */
    public function __construct(
        Context $context,
        Bootstrap $bootstrap,
        JsonFactory $jsonFactory,
        Session $session,
        RegistrationLinkService $registrationLinkService
    ) {
        parent::__construct($context, $bootstrap, $jsonFactory);

        $this->allowedActions = [
            'getRegions',
            'getRegistrationLinks',
        ];

        $this->authSession = $session;
        $this->registrationLinkService = $registrationLinkService;
        $this->baseController = new RegistrationRegionsController();
    }

    /**
     * Returns regions available for Packlink account registration.
     */
    protected function getRegions()
    {
        $this->setUICountryCode();

        return $this->formatDtoEntitiesResponse($this->baseController->getRegions());
    }

    /**
     * Returns registration regions, each with its Packlink PRO registration URL.
     */
    protected function getRegistrationLinks()
    {
        $this->setUICountryCode();
        $language = $this->getAdminLanguage();
        $links = [];

        foreach ($this->baseController->getRegions() as $country) {
            $link = $country->toArray();
            $link['registrationUrl'] = $this->registrationLinkService->getRegistrationUrl(
                $country->code,
                self::ONBOARDING_PRODUCT,
                null,
                $language
            );
            $links[] = $link;
        }

        return $this->result->setData($links);
    }

    /**
     * Sets the UI country code from the admin user's language, so country names are translated.
     */
    private function setUICountryCode()
    {
        $language = $this->getAdminLanguage();

        if ($language !== null) {
            ConfigService::setUICountryCode(
                in_array($language, ['en', 'de', 'es', 'fr', 'it']) ? $language : 'en'
            );
        }
    }

    /**
     * Returns the admin user's two-letter language, without collapsing unsupported languages to English.
     *
     * @return string|null
     */
    private function getAdminLanguage()
    {
        $user = $this->authSession->getUser();

        return $user ? substr($user->getInterfaceLocale(), 0, 2) : null;
    }
}
