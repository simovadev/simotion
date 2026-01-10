<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = config('app.admin_token');

        // Check if token is configured
        if (empty($token)) {
            abort(503, 'Admin access not configured');
        }

        // Check session first (already authenticated)
        if (session('admin_authenticated') === true) {
            return $next($request);
        }

        // Check URL token parameter
        if ($request->query('token') === $token) {
            session(['admin_authenticated' => true]);
            // Redirect to remove token from URL
            return redirect()->to($request->url());
        }

        // Not authenticated
        abort(404);
    }
}
