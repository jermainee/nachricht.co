@php
    $hasTitle = $__env->hasSection('title');
    $pageTitle = $hasTitle ? trim($__env->yieldContent('title')) . ' - Nachricht.co' : e(__('meta.title'));
    $pageDescription = $__env->hasSection('description') ? trim($__env->yieldContent('description')) : ($hasTitle ? null : e(__('meta.description')));
    $robots = trim($__env->yieldContent('robots'));
    $locales = \App\Support\Locales::NAMES;
@endphp
<!DOCTYPE html>
<html class="has-navbar-fixed-top" lang="{{ str_replace('_', '-', $i18n['locale']) }}">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>{!! $pageTitle !!}</title>
        @if ($pageDescription)
            <meta name="description" content="{!! $pageDescription !!}"/>
        @endif
        @if ($robots !== '')
            <meta name="robots" content="{!! $robots !!}"/>
        @else
            <link rel="canonical" href="{{ $i18n['canonical'] }}"/>
            @foreach ($i18n['alternates'] as $hreflang => $url)
                <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $url }}"/>
            @endforeach
        @endif
        <meta property="og:type" content="website"/>
        <meta property="og:site_name" content="Nachricht.co"/>
        <meta property="og:title" content="{!! $pageTitle !!}"/>
        @if ($pageDescription)
            <meta property="og:description" content="{!! $pageDescription !!}"/>
        @endif
        @if ($robots === '')
            <meta property="og:url" content="{{ $i18n['canonical'] }}"/>
        @endif
        <meta property="og:image" content="https://nachricht.co/images/appicons/1024.png"/>
        @if ($i18n['openGraphLocale'])
            <meta property="og:locale" content="{{ $i18n['openGraphLocale'] }}"/>
        @endif
        <meta name="application-name" content="Nachricht.co"/>
        <meta name="theme-color" content="#fff" />
        <meta name="apple-mobile-web-app-status-bar-style" content="default" />
        <meta name="msapplication-TileColor" content="#FFFFFF" />
        <meta name="msapplication-TileImage" content="/images/appicons/mstile-144x144.png" />
        <meta name="msapplication-square70x70logo" content="/images/appicons/mstile-70x70.png" />
        <meta name="msapplication-square150x150logo" content="/images/appicons/mstile-150x150.png" />
        <meta name="msapplication-wide310x150logo" content="/images/appicons/mstile-310x150.png" />
        <meta name="msapplication-square310x310logo" content="/images/appicons/mstile-310x310.png" />
        <meta name="webutation-site-verification" content="webutation8f2544e8c2d2354f473c00eed107c837"/>
        <link rel="manifest" href="/manifest.json"/>
        <link rel="apple-touch-icon-precomposed" sizes="57x57" href="/images/appicons/apple-touch-icon-57x57.png" />
        <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/images/appicons/apple-touch-icon-114x114.png" />
        <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/images/appicons/apple-touch-icon-72x72.png" />
        <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/images/appicons/apple-touch-icon-144x144.png" />
        <link rel="apple-touch-icon-precomposed" sizes="60x60" href="/images/appicons/apple-touch-icon-60x60.png" />
        <link rel="apple-touch-icon-precomposed" sizes="120x120" href="/images/appicons/apple-touch-icon-120x120.png" />
        <link rel="apple-touch-icon-precomposed" sizes="76x76" href="/images/appicons/apple-touch-icon-76x76.png" />
        <link rel="apple-touch-icon-precomposed" sizes="152x152" href="/images/appicons/apple-touch-icon-152x152.png" />
        <link rel="icon" type="image/svg+xml" href="/images/appicons/favicon.svg" sizes="any" />
        <link rel="icon" type="image/png" href="/images/appicons/favicon-196x196.png" sizes="196x196" />
        <link rel="icon" type="image/png" href="/images/appicons/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/png" href="/images/appicons/favicon-32x32.png" sizes="32x32" />
        <link rel="icon" type="image/png" href="/images/appicons/favicon-16x16.png" sizes="16x16" />
        <link rel="icon" type="image/png" href="/images/appicons/favicon-128.png" sizes="128x128" />
        <link type="text/css" rel="stylesheet" media="screen" href="{{ asset('css/app.css') }}?22p8w7j5pq"/>
    </head>
    <body>
        <nav class="navbar is-fixed-top" role="navigation" aria-label="{{ __('layout.mainNavigation') }}">
            <div class="navbar-brand">
                <a class="navbar-item" href="{{ \App\Support\Locales::path('home', $i18n['locale']) }}">
                    <img src="/images/logo.svg" class="navbar__logo" height="20" alt="Nachricht.co"/>
                </a>

                <a id="mobileLanguageButton" role="button" class="navbar__mobileLanguage burger" aria-label="{{ __('layout.chooseLanguage') }}" aria-controls="mobileLanguageMenu" aria-expanded="false">
                    <img src="/images/languages/{{ $i18n['locale'] }}.svg" class="navbar__language" alt="{{ $locales[$i18n['locale']] }}"/>
                </a>
            </div>

            <div id="mobileLanguageMenu" class="navbar-menu">
                <div class="navbar-end">
                    <div class="navbar-item has-dropdown is-hoverable">
                        <a class="navbar-link is-hidden-mobile">
                            <img src="/images/languages/{{ $i18n['locale'] }}.svg" class="navbar__language" alt=""/> {{ $locales[$i18n['locale']] }}
                        </a>

                        <div class="navbar-dropdown">
                            @foreach ($i18n['languageLinks'] as $language => $href)
                                <a class="navbar-item" href="{{ $href }}" hreflang="{{ $language }}" lang="{{ $language }}"@if ($language === $i18n['locale']) aria-current="true"@endif>
                                    <img src="/images/languages/{{ $language }}.svg" class="navbar__language" alt=""/> {{ $locales[$language] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="content m-0">
            @yield('content')
        </div>

        <footer class="footer has-background-light">
            <div class="content has-text-centered">
                <div class="has-margin-bottom">
                    <a href="/faq" title="{{ __('layout.faq') }}" class="has-text-grey"@if ($i18n['locale'] !== 'de') hreflang="de"@endif>{{ __('layout.faq') }}</a>
                    &middot;
                    <a href="{{ $i18n['privacyPath'] }}" title="{{ __('layout.privacy') }}" class="has-text-grey">{{ __('layout.privacy') }}</a>
                    &middot;
                    <a href="{{ $i18n['imprintPath'] }}" title="{{ __('layout.imprint') }}" class="has-text-grey">{{ __('layout.imprint') }}</a>
                    &middot;
                    <a id="privacySettings" href="{{ $i18n['privacyPath'] }}#consent" class="has-text-grey">{{ __('layout.privacySettings') }}</a>
                </div>

                <p>@lang('layout.since')</p>
            </div>
        </footer>
        <script>
            document.getElementById('mobileLanguageButton').addEventListener('click', function () {
                var expanded = document.getElementById('mobileLanguageMenu').classList.toggle('is-block');
                this.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });

            // Reopens the consent message of Google's consent management platform where it is loaded,
            // elsewhere the link leads to the explanation in the privacy policy.
            document.getElementById('privacySettings').addEventListener('click', function (event) {
                var googlefc = window.googlefc;
                if (!googlefc) {
                    return;
                }

                event.preventDefault();
                googlefc.callbackQueue = googlefc.callbackQueue || [];
                googlefc.callbackQueue.push({'CONSENT_DATA_READY': function () { googlefc.showRevocationMessage(); }});
            });
        </script>
        @yield('javascript')
        <script defer src="/register.js"></script>
    </body>
</html>
