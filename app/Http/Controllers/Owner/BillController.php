<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\BillStoreRequest;
use App\Http\Requests\Owner\BillUpdateRequest;
use App\Models\Bill;
use App\Services\Owner\BillService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Owner Bills controller — delegates logic to BillService.
 */
class BillController extends Controller
{
    public function __construct(private readonly BillService $service) {}

    public function index(): View
    {
        $bills = $this->service->paginateForOwner();
        return view('owner.bills.index', compact('bills'));
    }

    public function create(): View
    {
        $flats = $this->service->flatsForOwner();
        $categories = $this->service->categoriesForOwner();
        return view('owner.bills.create', compact('flats', 'categories'));
    }

    public function store(BillStoreRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());
        return to_route('owner.bills.index')->with('success', 'Bill created.');
    }

    public function edit(Bill $bill): View
    {
        $this->service->authorizeFlat($bill->flat);
        $flats = $this->service->flatsForOwner();
        $categories = $this->service->categoriesForOwner();
        return view('owner.bills.edit', compact('bill', 'flats', 'categories'));
    }

    public function update(BillUpdateRequest $request, Bill $bill): RedirectResponse
    {
        $this->service->update($bill, $request->validated());
        return back()->with('success', 'Updated.');
    }

    public function destroy(Bill $bill): RedirectResponse
    {
        $this->service->delete($bill);
        return back()->with('success', 'Deleted.');
    }

    public function pay(Bill $bill): RedirectResponse
    {
        $this->service->markPaid($bill);
        return back()->with('success', 'Bill marked as paid.');
    }
}
