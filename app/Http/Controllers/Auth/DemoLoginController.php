<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\DemoLoginService;
use Illuminate\Http\Request;

/**
 * Controller that exposes local-only demo login actions.
 * Delegates logic to DemoLoginService.
 */
class DemoLoginController extends Controller
{
    /** @var DemoLoginService */
    protected $service;

    /**
     * Inject DemoLoginService.
     *
     * @param DemoLoginService $service
     */
    public function __construct(DemoLoginService $service)
    {
        $this->service = $service;
    }

    /**
     * QUICK LOGIN as the seeded Owner user (LOCAL only).
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function owner(Request $request)
    {
        return $this->service->loginAsOwner($request);
    }

    /**
     * QUICK LOGIN as the seeded Admin user (LOCAL only).
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function admin(Request $request)
    {
        return $this->service->loginAsAdmin($request);
    }

    /**
     * Logout (works in any environment).
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        return $this->service->logout($request);
    }
}
