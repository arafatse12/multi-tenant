<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Building;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

/**
 * Admin-side management of Owners and their Building.
 */
class OwnerService
{
    public function paginateOwners(int $perPage = 15): LengthAwarePaginator
    {
        return User::role('owner')->with('roles')->paginate($perPage);
    }

    public function createOwnerWithBuilding(array $data): User
    {
        $owner = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        $owner->assignRole('owner');

        Building::create([
            'name'     => $data['building_name'],
            'owner_id' => $owner->id,
        ]);

        return $owner;
    }

    public function updateOwner(User $owner, array $data): User
    {
        $owner->update($data);
        return $owner;
    }

    public function deleteOwner(User $owner): void
    {
        $owner->delete();
    }
}
