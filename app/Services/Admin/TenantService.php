<?php

namespace App\Services\Admin;

use App\Models\Tenant;
use App\Models\Building;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Admin-side management of Tenants and assignments.
 */
class TenantService
{
    public function paginateTenants(int $perPage = 20): LengthAwarePaginator
    {
        return Tenant::with('building')->paginate($perPage);
    }

    public function allBuildings(): Collection
    {
        return Building::with('owner')->get();
    }

    public function create(array $data): Tenant
    {
        return Tenant::create($data);
    }

    public function assign(Tenant $tenant, int $buildingId): Tenant
    {
        $tenant->update(['building_id' => $buildingId]);
        return $tenant;
    }

    public function delete(Tenant $tenant): void
    {
        $tenant->delete();
    }
}
