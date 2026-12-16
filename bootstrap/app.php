<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\RedirectToPublicHost;
use App\Http\Middleware\SetLocale;
use App\Support\LocalizedSegments;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(RedirectToPublicHost::class);
        $middleware->appendToGroup('web', SetLocale::class);
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
        ]);
        $middleware->redirectGuestsTo(function (Request $request): string {
            $locale = $request->route('locale');
            $locale = is_string($locale) && in_array($locale, SetLocale::SUPPORTED_LOCALES, true)
                ? $locale
                : SetLocale::DEFAULT_LOCALE;

            app()->setLocale($locale);
            URL::defaults(array_merge(['locale' => $locale], LocalizedSegments::defaultsFor($locale)));

            return route('shop.my-account');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
