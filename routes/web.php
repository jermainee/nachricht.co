<?php

use App\Http\Controllers\LanguageController;
use App\Http\Controllers\MessageController;
use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use Illuminate\Support\Facades\Route;

// locale
Route::get('lang/{locale}', [LanguageController::class, 'update'])->whereIn('locale', Locales::SUPPORTED);

// message
// The front page is German by default and follows the visitor's language otherwise.
Route::get('/', function () {
    return view('frontPage.frontPage');
});
Route::get('/de', function () {
    session()->put(Locales::SESSION_KEY, 'de');

    return redirect('/', 301);
});
foreach (Locales::PAGES['home'] as $locale => $path) {
    if ($locale !== Locales::DEFAULT) {
        Route::get($path, function () {
            return view('frontPage.frontPage');
        })->middleware(SetLocale::class . ':' . $locale);
    }
}
Route::get('/{uid}_{key}', [MessageController::class, 'open']);
Route::get('/n', [MessageController::class, 'read']);
Route::post('/n', [MessageController::class, 'read']);

// pages, only available in German
Route::middleware(SetLocale::class . ':de,' . SetLocale::CONTENT_ONLY)->group(function () {
    Route::get('/faq', function () {
        return view('faq.faq');
    });
    Route::get('/faq/aes', function () {
        return view('faq.subPages.aes');
    });
    Route::get('/faq/tls', function () {
        return view('faq.subPages.tls');
    });
});
Route::get('/aes', function () {
	return redirect('/faq/aes', 301);
});
Route::get('/tls', function () {
	return redirect('/faq/tls', 301);
});

// legal pages
foreach (['imprint', 'privacy'] as $page) {
    foreach (Locales::PAGES[$page] as $locale => $path) {
        Route::get($path, function () use ($page) {
            return view('legalPages.' . $page);
        })->middleware(SetLocale::class . ':' . $locale);
    }
}
