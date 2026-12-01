<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display administrator login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process administrator login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            // Regenerate session after successful login
            $request->session()->regenerate();

            return redirect()->intended('/dashboard')
                ->with('success', 'Welcome back, Administrator!');
        }

        // Display an error if credentials are incorrect
        return back()
            ->withErrors([
                'email' => 'Invalid email address or password.',
            ])
            ->onlyInput('email');
    }

    // Secure administrator logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'You have successfully logged out.');
    }
}
