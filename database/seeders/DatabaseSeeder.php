<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Building;
use App\Models\Flat;
use App\Models\BillCategory;
use App\Models\Tenant;
use App\Models\Bill;
use Spatie\Permission\Models\Role;

/**
 * Seed initial data for the Multi-Tenant Flat & Bill Management System.
 *
 * Seeds:
 *  - Roles: admin, owner (guard: web)
 *  - Users: Admin, Owner
 *  - Building for the Owner
 *  - Two Flats under that Building
 *  - Four Bill Categories
 *  - One Tenant
 *  - One sample Bill
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds (idempotent).
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {
            // -----------------------------------------------------------------
            // 1) Roles (guard-aware to avoid duplicate role rows by guard)
            // -----------------------------------------------------------------
            /** @var \Spatie\Permission\Models\Role $adminRole */
            $adminRole = Role::findOrCreate('admin', 'web');

            /** @var \Spatie\Permission\Models\Role $ownerRole */
            $ownerRole = Role::findOrCreate('owner', 'web');

            // -----------------------------------------------------------------
            // 2) Admin user
            // -----------------------------------------------------------------
            /** @var \App\Models\User $admin */
            $admin = User::firstOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name'     => 'Admin',
                    'password' => Hash::make('password123'),
                ]
            );
            $admin->syncRoles([$adminRole->name]);

            // -----------------------------------------------------------------
            // 3) Owner user
            // -----------------------------------------------------------------
            /** @var \App\Models\User $owner */
            $owner = User::firstOrCreate(
                ['email' => 'owner1@example.com'],
                [
                    'name'     => 'Owner One',
                    'password' => Hash::make('password123'),
                ]
            );
            $owner->syncRoles([$ownerRole->name]);

            // -----------------------------------------------------------------
            // 4) Building for the Owner
            // -----------------------------------------------------------------
            /** @var \App\Models\Building $building */
            $building = Building::firstOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name'     => 'Sunrise Residency',
                ],
                [] // no extra defaults
            );

            // -----------------------------------------------------------------
            // 5) Flats
            // -----------------------------------------------------------------
            /** @var \App\Models\Flat $flatA */
            $flatA = Flat::firstOrCreate(
                [
                    'building_id' => $building->id,
                    'flat_number' => 'A-1',
                ],
                [
                    'owner_name'    => 'John Doe',
                    'owner_contact' => '0123456789',
                    'owner_email'   => 'john@example.com',
                ]
            );

            /** @var \App\Models\Flat $flatB */
            $flatB = Flat::firstOrCreate(
                [
                    'building_id' => $building->id,
                    'flat_number' => 'B-1',
                ],
                [
                    'owner_name'    => 'Jane Roe',
                    'owner_contact' => '0987654321',
                    'owner_email'   => 'jane@example.com',
                ]
            );

            // -----------------------------------------------------------------
            // 6) Bill Categories (scoped to owner)
            // -----------------------------------------------------------------
            /** @var \App\Models\BillCategory $electricity */
            $electricity = BillCategory::firstOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name'     => 'Electricity',
                ],
                []
            );

            /** @var \App\Models\BillCategory $gas */
            $gas = BillCategory::firstOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name'     => 'Gas bill',
                ],
                []
            );

            /** @var \App\Models\BillCategory $water */
            $water = BillCategory::firstOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name'     => 'Water bill',
                ],
                []
            );

            /** @var \App\Models\BillCategory $utility */
            $utility = BillCategory::firstOrCreate(
                [
                    'owner_id' => $owner->id,
                    'name'     => 'Utility Charges',
                ],
                []
            );

            // -----------------------------------------------------------------
            // 7) Tenant
            // -----------------------------------------------------------------
            /** @var \App\Models\Tenant $tenant */
            $tenant = Tenant::firstOrCreate(
                [
                    'email' => 'tenant1@example.com',
                ],
                [
                    'name'        => 'Tenant One',
                    'contact'     => '017XXXXXXXX',
                    'building_id' => $building->id,
                ]
            );

            // -----------------------------------------------------------------
            // 8) Sample Bill (current month) for Flat A
            //     - due_carry_forward intentionally 0 in seed
            // -----------------------------------------------------------------
            /** @var \App\Models\Bill $bill */
            $bill = Bill::firstOrCreate(
                [
                    'flat_id'          => $flatA->id,
                    'bill_category_id' => $electricity->id,
                    'month'            => now()->format('Y-m'),
                ],
                [
                    'amount'            => 1500,
                    'status'            => 'unpaid',
                    'due_carry_forward' => 0,
                    'notes'             => null,
                ]
            );
        });
    }
}
