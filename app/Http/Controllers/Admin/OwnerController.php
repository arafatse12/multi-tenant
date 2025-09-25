<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OwnerStoreRequest;
use App\Http\Requests\Admin\OwnerUpdateRequest;
use App\Models\User;
use App\Services\Admin\OwnerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Admin: manage House Owners and their Building.
 */
class OwnerController extends Controller
{
    public function __construct(private readonly OwnerService $service) {}

    public function index(): View
    {
        $owners = $this->service->paginateOwners();
        return view('admin.owners.index', compact('owners'));
    }

    public function create(): View
    {
        return view('admin.owners.create');
    }

    public function store(OwnerStoreRequest $request): RedirectResponse
    {
        $this->service->createOwnerWithBuilding($request->validated());
        return to_route('admin.owners.index')->with('success', 'Owner & building created.');
    }

    public function show(User $owner): View
    {
        return view('admin.owners.show', compact('owner'));
    }

    public function edit(User $owner): View
    {
        return view('admin.owners.edit', compact('owner'));
    }

    public function update(OwnerUpdateRequest $request, User $owner): RedirectResponse
    {
        $this->service->updateOwner($owner, $request->validated());
        return back()->with('success', 'Updated.');
    }

    public function destroy(User $owner): RedirectResponse
    {
        $this->service->deleteOwner($owner);
        return back()->with('success', 'Deleted.');
    }
}
