<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TenantStoreRequest;
use App\Http\Requests\Admin\TenantAssignRequest;
use App\Models\Tenant;
use App\Services\Admin\TenantService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Admin: manage Tenants and assignments.
 */
class TenantController extends Controller
{
    public function __construct(private readonly TenantService $service) {}

    public function index(): View
    {
        $tenants = $this->service->paginateTenants();
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create(): View
    {
        $buildings = $this->service->allBuildings();
        return view('admin.tenants.create', compact('buildings'));
    }

    public function store(TenantStoreRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return to_route('admin.tenants.index')->with('success', 'Tenant created.');
    }

    public function show(Tenant $tenant): View
    {
        return view('admin.tenants.show', compact('tenant'));
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $this->service->delete($tenant);
        return back()->with('success', 'Tenant removed.');
    }

    public function assign(TenantAssignRequest $request, Tenant $tenant): RedirectResponse
    {
        $this->service->assign($tenant, (int) $request->validated()['building_id']);
        return back()->with('success', 'Tenant assigned.');
    }
}
