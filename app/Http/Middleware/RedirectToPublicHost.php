<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectToPublicHost
{
    /**
     * Send the "www." alias and URLs exposing the internal /public folder
     * to the single public shop origin, so Google sees one URL per page.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $publicUrl = rtrim((string) config('services.merchant.public_url'), '/');
        $publicHost = parse_url($publicUrl, PHP_URL_HOST);

        if (! is_string($publicHost) || ! $request->isMethodSafe()) {
            return $next($request);
        }

        $isWwwAlias = $request->getHost() === 'www.'.$publicHost;
        $exposesPublicFolder = $request->getHost() === $publicHost
            && preg_match('#^/public(/|\?|$)#i', $request->getRequestUri()) === 1;

        if (! $isWwwAlias && ! $exposesPublicFolder) {
            return $next($request);
        }

        $queryString = $request->getQueryString();

        return redirect()->away($publicUrl.$request->getPathInfo().($queryString !== null ? '?'.$queryString : ''), 301);
    }
}
