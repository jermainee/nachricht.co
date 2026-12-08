<?php

namespace App\View\Composers;

use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

/**
 * Tells the layout which language the page is in, where its translations are and where the
 * language menu should lead.
 */
class LayoutComposer
{
    public function __construct(private readonly Request $request)
    {
    }

    public function compose(View $view): void
    {
        $locale = App::getLocale();
        $path = '/' . ltrim($this->request->path(), '/');
        $page = Locales::find($path)['page'] ?? null;

        $alternates = [];
        if ($page !== null) {
            foreach (Locales::SUPPORTED as $language) {
                $alternates[$language] = Locales::url(Locales::path($page, $language));
            }
            $alternates['x-default'] = Locales::url(Locales::defaultPath($page));
        }

        $view->with('i18n', [
            'locale' => $locale,
            'canonical' => Locales::url($path),
            'alternates' => $alternates,
            'openGraphLocale' => Locales::OPEN_GRAPH_LOCALES[$locale] ?? null,
            'languageLinks' => $this->languageLinks($page),
            'privacyPath' => Locales::path('privacy', $locale),
            'imprintPath' => Locales::path('imprint', $locale),
        ]);
    }

    /**
     * Translated pages link to their translations, pages that exist in one language only lead
     * to the front page of the other languages and all remaining pages switch in place.
     *
     * @return array<string, string>
     */
    private function languageLinks(?string $page): array
    {
        $fixedLocale = $this->request->attributes->get(SetLocale::ATTRIBUTE);
        $links = [];

        foreach (Locales::SUPPORTED as $language) {
            $links[$language] = match (true) {
                // `/` follows the visitor's language, so German has to be chosen explicitly
                $page === 'home' && $language === Locales::DEFAULT => '/lang/' . $language,
                $page !== null => Locales::path($page, $language),
                $fixedLocale !== null && $fixedLocale !== $language => Locales::path('home', $language),
                default => '/lang/' . $language,
            };
        }

        return $links;
    }
}
