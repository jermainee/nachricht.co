<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public static function acceptLanguageHeaders(): array
    {
        return [
            'German with region' => ['de-AT,de;q=0.9', 'de'],
            'English with region' => ['en-US,en;q=0.9', 'en'],
            'Dutch with region' => ['nl-BE,nl;q=0.9,en;q=0.8', 'nl'],
            'Russian' => ['ru', 'ru'],
            'first supported language wins' => ['fr-FR,fr;q=0.9,ru;q=0.8,en;q=0.7', 'ru'],
            'quality values are respected' => ['de;q=0.5,nl;q=0.9', 'nl'],
            'unsupported languages fall back to English' => ['fr-FR,fr;q=0.9', 'en'],
            'wildcard falls back to English' => ['*', 'en'],
            'rejected languages are skipped' => ['de;q=0,fr', 'en'],
        ];
    }

    #[DataProvider('acceptLanguageHeaders')]
    public function testFrontPageFollowsTheBrowserLanguage(string $header, string $locale)
    {
        $this->withHeader('Accept-Language', $header)
            ->get('/')
            ->assertOk()
            ->assertSee('<html class="has-navbar-fixed-top" lang="' . $locale . '">', false)
            ->assertHeader('Content-Language', $locale);
    }

    public function testFrontPageWithoutBrowserLanguageIsGerman()
    {
        $this->withHeader('Accept-Language', '')->get('/')
            ->assertSee('<html class="has-navbar-fixed-top" lang="de">', false)
            ->assertHeader('Content-Language', 'de');
    }

    public function testChosenLanguageWinsOverTheBrowserLanguage()
    {
        $this->withSession(['locale' => 'ru'])
            ->withHeader('Accept-Language', 'en-US,en;q=0.9')
            ->get('/')
            ->assertSee('<html class="has-navbar-fixed-top" lang="ru">', false);
    }

    public function testUnsupportedLanguageInTheSessionIsIgnored()
    {
        $this->withSession(['locale' => 'es'])
            ->withHeader('Accept-Language', '')
            ->get('/')
            ->assertSee('<html class="has-navbar-fixed-top" lang="de">', false);
    }

    public function testUnsupportedLanguageCannotBeChosen()
    {
        $this->get('/lang/es')->assertNotFound()->assertSessionMissing('locale');
    }

    public function testLanguageSwitchLeadsToTheTranslatedPage()
    {
        $this->from(url('/en'))->get('/lang/de')->assertRedirect('/')->assertSessionHas('locale', 'de');
        $this->from(url('/impressum'))->get('/lang/ru')->assertRedirect('/ru/imprint')->assertSessionHas('locale', 'ru');
        $this->from(url('/nl/privacy'))->get('/lang/en')->assertRedirect('/en/privacy');
    }

    public function testLanguageSwitchReturnsToPagesWithoutTranslation()
    {
        $this->from(url('/faq'))->get('/lang/en')->assertRedirect('/faq')->assertSessionHas('locale', 'en');
    }

    public function testLanguageSwitchDoesNotRedirectToOtherSites()
    {
        $this->withHeader('referer', 'https://example.com/en')
            ->get('/lang/nl')
            ->assertRedirect('/nl')
            ->assertSessionHas('locale', 'nl');
    }

    public function testEveryFrontPageHasItsOwnTitle()
    {
        $this->get('/nl')->assertSee('<title>Nachricht.co - Het gecodeerde eenrichtingsbericht</title>', false);
        $this->get('/ru')->assertSee('<title>Nachricht.co - Зашифрованное одноразовое сообщение</title>', false);
    }

    public function testFrontPagesDeclareTheirTranslations()
    {
        $alternates = [
            '<link rel="alternate" hreflang="de" href="https://nachricht.co/"/>',
            '<link rel="alternate" hreflang="en" href="https://nachricht.co/en"/>',
            '<link rel="alternate" hreflang="nl" href="https://nachricht.co/nl"/>',
            '<link rel="alternate" hreflang="ru" href="https://nachricht.co/ru"/>',
            '<link rel="alternate" hreflang="x-default" href="https://nachricht.co/"/>',
        ];

        foreach (['/', '/en', '/nl', '/ru'] as $path) {
            $this->get($path)->assertSeeInOrder($alternates, false);
        }
    }

    public function testFrontPagesDescribeThemselvesInTheirLanguage()
    {
        $this->get('/nl')
            ->assertSee('<link rel="canonical" href="https://nachricht.co/nl"/>', false)
            ->assertSee('<meta property="og:url" content="https://nachricht.co/nl"/>', false)
            ->assertSee('<meta property="og:locale" content="nl_NL"/>', false)
            ->assertSee('<meta name="description" content="Met Nachricht.co', false);
    }

    public function testPagesDeclareTheirCharacterSet()
    {
        $this->get('/ru')->assertSee('<meta charset="utf-8"/>', false);
    }

    public function testNavigationShowsTheCurrentLanguage()
    {
        $this->withHeader('Accept-Language', 'nl')
            ->get('/')
            ->assertSee('<img src="/images/languages/nl.svg" class="navbar__language" alt=""/> Nederlands', false);
    }

    public function testLanguageMenuLinksToTranslationsOfThePage()
    {
        $this->get('/impressum')
            ->assertSee('<a class="navbar-item" href="/en/imprint" hreflang="en" lang="en">', false)
            ->assertSee('<a class="navbar-item" href="/ru/imprint" hreflang="ru" lang="ru">', false);

        // `/` follows the browser language, German has to be chosen explicitly
        $this->get('/en')
            ->assertSee('<a class="navbar-item" href="/lang/de" hreflang="de" lang="de">', false);
    }

    public function testGermanOnlyPagesAreDeclaredAsGerman()
    {
        $this->get('/en');

        $this->get('/faq')
            ->assertOk()
            ->assertSee('<html class="has-navbar-fixed-top" lang="de">', false)
            ->assertSee('<a class="navbar-item" href="/en" hreflang="en" lang="en">', false)
            ->assertSessionHas('locale', 'en');
    }

    public function testFrontPageContentIsTranslated()
    {
        $this->get('/en')
            ->assertSee('Advertisement')
            ->assertDontSee('Anzeige')
            ->assertDontSee('So verschickst du eine Nachricht');
    }

    public function testAssetsAreReferencedFromTheSiteRoot()
    {
        $this->get('/en/privacy')->assertSee('<link rel="manifest" href="/manifest.json"/>', false);
    }
}
