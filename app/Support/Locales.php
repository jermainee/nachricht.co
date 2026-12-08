<?php

namespace App\Support;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\AcceptHeader;

/**
 * The languages Nachricht.co is available in and the pages that exist in every one of them.
 */
final class Locales
{
    public const SUPPORTED = ['de', 'en', 'nl', 'ru'];

    public const DEFAULT = 'de';

    /** Used for visitors whose browser asks only for languages we do not offer. */
    public const INTERNATIONAL = 'en';

    public const SESSION_KEY = 'locale';

    public const BASE_URL = 'https://nachricht.co';

    public const NAMES = [
        'de' => 'Deutsch',
        'en' => 'English',
        'nl' => 'Nederlands',
        'ru' => 'Русский',
    ];

    public const OPEN_GRAPH_LOCALES = [
        'de' => 'de_DE',
        'en' => 'en_US',
        'nl' => 'nl_NL',
        'ru' => 'ru_RU',
    ];

    /** Paths of the pages that are translated into every supported language. */
    public const PAGES = [
        'home' => ['de' => '/', 'en' => '/en', 'nl' => '/nl', 'ru' => '/ru'],
        'imprint' => ['de' => '/impressum', 'en' => '/en/imprint', 'nl' => '/nl/impressum', 'ru' => '/ru/imprint'],
        'privacy' => ['de' => '/datenschutz', 'en' => '/en/privacy', 'nl' => '/nl/privacy', 'ru' => '/ru/privacy'],
    ];

    public static function isSupported(mixed $locale): bool
    {
        return is_string($locale) && in_array($locale, self::SUPPORTED, true);
    }

    public static function path(string $page, string $locale): string
    {
        return self::PAGES[$page][$locale];
    }

    public static function url(string $path): string
    {
        return self::BASE_URL . $path;
    }

    /**
     * The search engine fallback for visitors in other languages. The front page adapts to the
     * browser language, every other page falls back to its international version.
     */
    public static function defaultPath(string $page): string
    {
        return $page === 'home' ? self::path('home', self::DEFAULT) : self::path($page, self::INTERNATIONAL);
    }

    /**
     * Finds the translated page a path belongs to.
     *
     * @return array{page: string, locale: string}|null
     */
    public static function find(string $path): ?array
    {
        $path = '/' . trim($path, '/');

        foreach (self::PAGES as $page => $paths) {
            $locale = array_search($path, $paths, true);
            if ($locale !== false) {
                return ['page' => $page, 'locale' => $locale];
            }
        }

        return null;
    }

    /**
     * The supported language the browser prefers most, English if it prefers none of them and
     * null if it did not say.
     */
    public static function fromBrowser(Request $request): ?string
    {
        $header = trim((string) $request->headers->get('Accept-Language'));
        if ($header === '') {
            return null;
        }

        // sorted by quality, languages with a quality of 0 are not acceptable
        foreach (AcceptHeader::fromString($header)->all() as $item) {
            $primary = strtolower((string) strtok($item->getValue(), '-_'));
            if ($item->getQuality() > 0 && self::isSupported($primary)) {
                return $primary;
            }
        }

        return self::INTERNATIONAL;
    }
}
