<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Renders a page in the language of its URL, e.g. `locale:en`. The language is remembered for
 * the pages that follow, unless the page only exists in that language (`locale:de,content`).
 */
class SetLocale
{
    /** Marks pages that are only available in one language. */
    public const CONTENT_ONLY = 'content';

    public const ATTRIBUTE = 'fixed_locale';

    public function handle(Request $request, Closure $next, string $locale, ?string $mode = null): Response
    {
        App::setLocale($locale);
        $request->attributes->set(self::ATTRIBUTE, $locale);

        if ($mode !== self::CONTENT_ONLY) {
            session()->put(Locales::SESSION_KEY, $locale);
        }

        return $next($request);
    }
}
