<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientAuthController extends Controller
{
    public function showLogin()
    {
        if (session('client_id')) {
            return redirect()->route('client.dashboard');
        }

        return view('client.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $client = Client::where('email', $request->email)->first();

        if (!$client || !Hash::check($request->password, $client->password)) {
            return back()->withErrors(['email' => 'Identifiants incorrects.'])->withInput();
        }

        if (!$client->is_active) {
            return back()->withErrors(['email' => 'Votre compte a été désactivé.'])->withInput();
        }

        session(['client_id' => $client->id]);
        $client->update(['last_login_at' => now()]);

        return redirect()->route('client.dashboard');
    }

    public function logout()
    {
        session()->forget('client_id');
        return redirect()->route('client.login')->with('success', 'Vous avez été déconnecté.');
    }
}
