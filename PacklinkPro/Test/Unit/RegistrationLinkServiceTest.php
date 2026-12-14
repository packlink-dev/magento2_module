<?php
/**
 * @package    Packlink_PacklinkPro
 * @author     Packlink Shipping S.L.
 * @copyright  2026 Packlink
 */

namespace Packlink\PacklinkPro\Test\Unit;

use Packlink\PacklinkPro\Services\BusinessLogic\RegistrationLinkService;
use PHPUnit\Framework\TestCase;

/**
 * Class RegistrationLinkServiceTest
 *
 * @package Packlink\PacklinkPro\Test\Unit
 */
class RegistrationLinkServiceTest extends TestCase
{
    /**
     * @var RegistrationLinkService
     */
    private $service;

    /**
     * @inheritdoc
     */
    public function setUp(): void
    {
        parent::setUp();

        $this->service = new RegistrationLinkService();
    }

    /**
     * Without an admin language, each tenant uses its own domain and locale and every other country uses WW.
     *
     * @dataProvider countryProvider
     *
     * @param string $countryCode
     * @param string $expectedUrl
     */
    public function testUrlFollowsCountryWithoutLanguage($countryCode, $expectedUrl)
    {
        $this->assertSame($expectedUrl, $this->service->getRegistrationUrl($countryCode, 'pro'));
    }

    /**
     * @return array
     */
    public static function countryProvider()
    {
        return array(
            'ES' => array('ES', 'https://pro.packlink.es/authentication/es-ES/pro/register'),
            'IT' => array('IT', 'https://pro.packlink.it/authentication/it-IT/pro/register'),
            'FR' => array('FR', 'https://pro.packlink.fr/authentication/fr-FR/pro/register'),
            'DE' => array('DE', 'https://pro.packlink.de/authentication/de-DE/pro/register'),
            'WW' => array('WW', 'https://pro.packlink.com/authentication/en-GB/pro/register'),
            'NL' => array('NL', 'https://pro.packlink.com/authentication/en-GB/pro/register'),
            'PT' => array('PT', 'https://pro.packlink.com/authentication/en-GB/pro/register'),
        );
    }

    /**
     * A supported admin language sets the locale; the domain still follows the country.
     *
     * @dataProvider languageProvider
     *
     * @param string $countryCode
     * @param string|null $language
     * @param string $expectedUrl
     */
    public function testLocaleFollowsAdminLanguage($countryCode, $language, $expectedUrl)
    {
        $this->assertSame($expectedUrl, $this->service->getRegistrationUrl($countryCode, 'pro', null, $language));
    }

    /**
     * @return array
     */
    public static function languageProvider()
    {
        return array(
            'de admin, Spain' => array('ES', 'de', 'https://pro.packlink.es/authentication/de-DE/pro/register'),
            'en admin, Italy' => array('IT', 'en', 'https://pro.packlink.it/authentication/en-GB/pro/register'),
            'fr admin, Netherlands' => array('NL', 'fr', 'https://pro.packlink.com/authentication/fr-FR/pro/register'),
            'es admin, Germany' => array('DE', 'es', 'https://pro.packlink.de/authentication/es-ES/pro/register'),
            'it admin, France' => array('FR', 'it', 'https://pro.packlink.fr/authentication/it-IT/pro/register'),
            'es admin, Spain' => array('ES', 'es', 'https://pro.packlink.es/authentication/es-ES/pro/register'),
            'nl admin, Spain' => array('ES', 'nl', 'https://pro.packlink.es/authentication/es-ES/pro/register'),
            'nl admin, Netherlands' => array('NL', 'nl', 'https://pro.packlink.com/authentication/en-GB/pro/register'),
            'de_DE admin, Spain' => array('ES', 'de_DE', 'https://pro.packlink.es/authentication/de-DE/pro/register'),
            'FR admin, Italy' => array('IT', 'FR', 'https://pro.packlink.it/authentication/fr-FR/pro/register'),
            'nl_NL admin, Germany' => array('DE', 'nl_NL', 'https://pro.packlink.de/authentication/de-DE/pro/register'),
            'empty language, Italy' => array('IT', '', 'https://pro.packlink.it/authentication/it-IT/pro/register'),
            'null language, France' => array('FR', null, 'https://pro.packlink.fr/authentication/fr-FR/pro/register'),
        );
    }

    public function testEmptyProductFallsBackToPro()
    {
        $this->assertSame(
            'https://pro.packlink.es/authentication/es-ES/pro/register',
            $this->service->getRegistrationUrl('ES', '')
        );
    }

    public function testProductIsUsedInPath()
    {
        $this->assertSame(
            'https://pro.packlink.es/authentication/es-ES/prestashop/register',
            $this->service->getRegistrationUrl('ES', 'prestashop')
        );
    }

    public function testSubproductIsSentAsEncodedReferer()
    {
        $this->assertSame(
            'https://pro.packlink.com/authentication/en-GB/pro/register?referer=magento%202',
            $this->service->getRegistrationUrl('WW', 'pro', 'magento 2')
        );
    }

    public function testEmptySubproductAddsNoQuery()
    {
        $this->assertSame(
            'https://pro.packlink.de/authentication/de-DE/pro/register',
            $this->service->getRegistrationUrl('DE', 'pro', '')
        );
    }
}
