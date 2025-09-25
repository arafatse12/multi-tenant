<?php

namespace App\Services\Owner;

use App\Models\Flat;
use App\Models\Building;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Handles Owner-side flat operations with multi-tenant scoping.
 */
class FlatService
{
    /**
     * Get the authenticated owner's building, or fail.
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function ownerBuilding(): Building
    {
        return Building::where('owner_id', Auth::id())->firstOrFail();
    }

    /**
     * Paginated list of flats for the current owner.
     */
    public function paginateForOwner(int $perPage = 20): LengthAwarePaginator
    {
        $building = $this->ownerBuilding();

        return Flat::where('building_id', $building->id)
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * All flats for the current owner (non-paginated).
     */
    public function allForOwner(): Collection
    {
        $building = $this->ownerBuilding();

        return Flat::where('building_id', $building->id)->get();
    }

    /**
     * Create a flat for the current owner.
     */
    public function createForOwner(array $data): Flat
    {
        $building = $this->ownerBuilding();
        $data['building_id'] = $building->id;

        return Flat::create($data);
    }

    /**
     * Ensure the flat belongs to the current owner.
     *
     * @throws AuthorizationException
     */
    public function authorizeFlat(Flat $flat): void
    {
        if ($flat->building->owner_id !== Auth::id()) {
            throw new AuthorizationException('Forbidden.');
        }
    }

    /**
     * Update flat (owner-guarded).
     */
    public function update(Flat $flat, array $data): Flat
    {
        $this->authorizeFlat($flat);
        $flat->update($data);
        return $flat;
    }

    /**
     * Delete flat (owner-guarded).
     */
    public function delete(Flat $flat): void
    {
        $this->authorizeFlat($flat);
        $flat->delete();
    }
}
