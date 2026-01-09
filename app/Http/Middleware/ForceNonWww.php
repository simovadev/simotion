<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceNonWww
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Redirect www to non-www in production
        if (app()->environment('production') && str_starts_with($request->getHost(), 'www.')) {
            $url = $request->getScheme() . '://' . substr($request->getHost(), 4) . $request->getRequestUri();
            return redirect($url, 301);
        }

        return $next($request);
    }
}
