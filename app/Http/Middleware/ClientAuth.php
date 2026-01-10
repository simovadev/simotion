<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('client_id')) {
            return redirect()->route('client.login');
        }

        $client = \App\Models\Client::find(session('client_id'));

        if (!$client || !$client->is_active) {
            session()->forget('client_id');
            return redirect()->route('client.login')->withErrors(['email' => 'Votre compte a été désactivé.']);
        }

        // Share client with all views
        view()->share('client', $client);

        return $next($request);
    }
}
