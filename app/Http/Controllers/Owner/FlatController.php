<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Owner\FlatStoreRequest;
use App\Http\Requests\Owner\FlatUpdateRequest;
use App\Models\Flat;
use App\Services\Owner\FlatService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Owner Flats controller — delegates all business logic to FlatService.
 */
class FlatController extends Controller
{
    public function __construct(private readonly FlatService $service) {}

    /** List flats for the authenticated owner. */
    public function index(): View
    {
        $flats = $this->service->paginateForOwner();
        return view('owner.flats.index', compact('flats'));
    }

    /** Show create form. */
    public function create(): View
    {
        return view('owner.flats.create');
    }

    /** Store a new flat. */
    public function store(FlatStoreRequest $request): RedirectResponse
    {
        $this->service->createForOwner($request->validated());
        return to_route('owner.flats.index')->with('success', 'Flat created.');
    }

    /** Edit form for a flat. */
    public function edit(Flat $flat): View
    {
        $this->service->authorizeFlat($flat);
        return view('owner.flats.edit', compact('flat'));
    }

    /** Update a flat. */
    public function update(FlatUpdateRequest $request, Flat $flat): RedirectResponse
    {
        $this->service->update($flat, $request->validated());
        return back()->with('success', 'Updated.');
    }

    /** Delete a flat. */
    public function destroy(Flat $flat): RedirectResponse
    {
        $this->service->delete($flat);
        return back()->with('success', 'Deleted.');
    }
}
