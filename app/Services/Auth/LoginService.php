<?php

namespace App\Services\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Credential-based authentication and role-based redirection.
 */
class LoginService
{
    /**
     * Attempt login with given credentials and remember flag.
     * On success, regenerates session and returns role-based redirect response.
     *
     * @param Request $request
     * @param array   $credentials {email, password}
     * @param bool    $remember
     * @return \Illuminate\Http\RedirectResponse|null Null if authentication fails.
     */
    public function attempt($request, $credentials, $remember)
    {
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Role-based redirection
            $user = Auth::user();
            if ($user && $user->hasRole('owner')) {
                return redirect()->intended('/owner/flats');
            }
            if ($user && $user->hasRole('admin')) {
                return redirect()->intended('/admin/owners');
            }

            return redirect()->intended('/');
        }

        return null;
    }

    /**
     * Logout the current user and invalidate session.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout($request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logged out.');
    }
}
