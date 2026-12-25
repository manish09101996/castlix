<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalHostMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('production') && ($request->isMethod('GET') || $request->isMethod('HEAD'))) {
            $host = $request->getHost();

            if (str_starts_with(strtolower($host), 'www.')) {
                $nonWwwHost = substr($host, 4);
                $scheme = $request->getScheme();
                $uri = $request->getRequestUri();

                return redirect()->to("{$scheme}://{$nonWwwHost}{$uri}", 301);
            }
        }

        return $next($request);
    }
}
