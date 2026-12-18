<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public static function imprints(): array
    {
        return [
            'German' => ['/impressum', 'de', 'Impressum', 'Angaben gemäß § 5 DDG'],
            'English' => ['/en/imprint', 'en', 'Imprint', 'Information pursuant to Section 5 DDG'],
            'Dutch' => ['/nl/impressum', 'nl', 'Impressum', 'Gegevens overeenkomstig § 5 DDG'],
            'Russian' => ['/ru/imprint', 'ru', 'Выходные данные', 'Сведения согласно § 5 DDG'],
        ];
    }

    public static function privacyPolicies(): array
    {
        return [
            'German' => ['/datenschutz', 'de', 'Datenschutzerklärung', 'Verantwortlicher'],
            'English' => ['/en/privacy', 'en', 'Privacy policy', 'Controller'],
            'Dutch' => ['/nl/privacy', 'nl', 'Privacyverklaring', 'Verwerkingsverantwoordelijke'],
            'Russian' => ['/ru/privacy', 'ru', 'Политика конфиденциальности', 'Ответственное лицо'],
        ];
    }

    #[DataProvider('imprints')]
    public function testImprintIsAvailableInEveryLanguage(string $path, string $locale, string $title, string $heading)
    {
        $this->get($path)
            ->assertOk()
            ->assertSessionHas('locale', $locale)
            ->assertSee('<html class="has-navbar-fixed-top" lang="' . $locale . '">', false)
            ->assertSee('<title>' . $title . ' - Nachricht.co</title>', false)
            ->assertSee($heading)
            ->assertSee('Jermaine J. Ernst')
            ->assertSee('info@nachricht.co')
            ->assertSee('2022/2065');
    }

    #[DataProvider('imprints')]
    public function testImprintNoLongerListsAVatId(string $path, string $locale, string $title, string $heading)
    {
        $this->get($path)
            ->assertOk()
            ->assertDontSee('DE370296865')
            ->assertDontSee('USt-IdNr')
            ->assertDontSee('TMG');
    }

    #[DataProvider('privacyPolicies')]
    public function testPrivacyPolicyIsAvailableInEveryLanguage(string $path, string $locale, string $title, string $controller)
    {
        $this->get($path)
            ->assertOk()
            ->assertSessionHas('locale', $locale)
            ->assertSee('<html class="has-navbar-fixed-top" lang="' . $locale . '">', false)
            ->assertSee('<title>' . $title . ' - Nachricht.co</title>', false)
            ->assertSee($controller)
            ->assertSee('Jermaine J. Ernst')
            ->assertSee('TDDDG')
            ->assertSee('Google AdSense')
            ->assertSee('Data Privacy Framework')
            ->assertSee('Lautenschlagerstraße 20');
    }

    #[DataProvider('privacyPolicies')]
    public function testPrivacyPolicyOnlyDescribesServicesInUse(string $path, string $locale, string $title, string $controller)
    {
        $this->get($path)
            ->assertOk()
            ->assertDontSee('Google Analytics')
            ->assertDontSee('cookiebot')
            ->assertDontSee('Web Fonts')
            ->assertDontSee('Google Inc.')
            ->assertDontSee('TTDSG');
    }

    public function testTranslationsLinkToTheBindingGermanVersion()
    {
        $this->get('/en/imprint')->assertSee('href="/impressum"', false);
        $this->get('/nl/privacy')->assertSee('href="/datenschutz"', false);
        $this->get('/impressum')->assertDontSee('legalPage__translationNotice');
    }

    public function testLegalPagesAreKeptOutOfSearchResults()
    {
        foreach (['/impressum', '/datenschutz', '/en/imprint', '/ru/privacy'] as $path) {
            $this->get($path)
                ->assertSee('<meta name="robots" content="noindex, follow"/>', false)
                ->assertDontSee('rel="canonical"', false);
        }
    }

    public function testFooterLinksToTheLegalPagesOfTheCurrentLanguage()
    {
        $this->withHeader('Accept-Language', '')->get('/')
            ->assertSee('<a href="/datenschutz" title="Datenschutz" class="has-text-grey">Datenschutz</a>', false)
            ->assertSee('<a href="/impressum" title="Impressum" class="has-text-grey">Impressum</a>', false);

        $this->get('/en')
            ->assertSee('<a href="/en/privacy" title="Privacy policy" class="has-text-grey">Privacy policy</a>', false)
            ->assertSee('<a href="/en/imprint" title="Imprint" class="has-text-grey">Imprint</a>', false);

        $this->get('/nl')->assertSee('href="/nl/privacy"', false)->assertSee('href="/nl/impressum"', false);
        $this->get('/ru')->assertSee('href="/ru/privacy"', false)->assertSee('href="/ru/imprint"', false);
    }

    public function testFooterOffersToChangeThePrivacySettings()
    {
        $this->get('/en')->assertSee('id="privacySettings" href="/en/privacy#consent"', false);
        $this->get('/datenschutz')->assertSee('id="consent"', false);
    }
}
