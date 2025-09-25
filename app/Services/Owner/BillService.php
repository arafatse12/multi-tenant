<?php

namespace App\Services\Owner;

use App\Models\Bill;
use App\Models\Flat;
use App\Models\Building;
use App\Models\BillCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BillCreated;
use App\Notifications\BillPaid;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Handles Owner-side bill operations with tenancy scoping and notifications.
 */
class BillService
{
    public function ownerBuilding(): Building
    {
        return Building::where('owner_id', Auth::id())->firstOrFail();
    }

    public function categoriesForOwner(): Collection
    {
        return BillCategory::where('owner_id', Auth::id())->get();
    }

    public function flatsForOwner(): Collection
    {
        $building = $this->ownerBuilding();
        return Flat::where('building_id', $building->id)->get();
    }

    public function paginateForOwner(int $perPage = 25): LengthAwarePaginator
    {
        $building = $this->ownerBuilding();

        return Bill::whereHas('flat', fn ($q) => $q->where('building_id', $building->id))
            ->with(['flat', 'category'])
            ->orderByDesc('id')
            ->paginate($perPage);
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
     * Create a bill for a given flat with due carry forward and notify.
     */
    public function create(array $data): Bill
    {
        /** @var Flat $flat */
        $flat = Flat::findOrFail($data['flat_id']);
        $this->authorizeFlat($flat);

        $previousDue = Bill::where('flat_id', $flat->id)
            ->where('status', 'unpaid')
            ->sum('amount');

        // Let Eloquent set timestamps; just set business fields
        $bill = Bill::create([
            'flat_id'          => $flat->id,
            'bill_category_id' => $data['bill_category_id'],
            'month'            => $data['month'],
            'amount'           => $data['amount'],
            'status'           => 'unpaid',
            'notes'            => $data['notes'] ?? null,
            'due_carry_forward'=> $previousDue,
        ]);

        // Notify owner (demo: self-email)
        Notification::route('mail', Auth::user()->email)->notify(new BillCreated($bill));

        return $bill;
    }

    public function update(Bill $bill, array $data): Bill
    {
        $this->authorizeFlat($bill->flat);
        $bill->update($data);
        return $bill;
    }

    public function delete(Bill $bill): void
    {
        $this->authorizeFlat($bill->flat);
        $bill->delete();
    }

    public function markPaid(Bill $bill): Bill
    {
        $this->authorizeFlat($bill->flat);
        $bill->update(['status' => 'paid']);

        Notification::route('mail', Auth::user()->email)->notify(new BillPaid($bill));
        return $bill;
    }
}
