<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

/**
 * Demo (password-less) login flows for LOCAL development only.
 * Never enable these in production.
 */
class DemoLoginService
{
    /**
     * Ensure these endpoints are only reachable in local/dev environment.
     *
     * @return void
     */
    public function ensureLocal()
    {
        if (! App::environment('local')) {
            abort(403, 'Demo login is disabled outside the local environment.');
        }
    }

    /**
     * Log in as the seeded Owner user, regenerate the session, and redirect.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function loginAsOwner($request)
    {
        $this->ensureLocal();

        $user = User::where('email', 'owner1@example.com')->firstOrFail();

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect('/owner/flats')->with('success', 'Logged in as Owner.');
    }

    /**
     * Log in as the seeded Admin user, regenerate the session, and redirect.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function loginAsAdmin($request)
    {
        $this->ensureLocal();

        $user = User::where('email', 'admin@example.com')->firstOrFail();

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect('/admin/owners')->with('success', 'Logged in as Admin.');
    }

    /**
     * Logout for demo endpoints.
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
