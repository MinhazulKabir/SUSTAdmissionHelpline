<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSoftDeletes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HotelRequest;
use App\Models\Hotel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    use HandlesSoftDeletes;

    public function index(Request $request): View
    {
        return view('admin.hotels.index', $this->paginateWithTrash(Hotel::class, $request));
    }

    public function create(): View
    {
        return view('admin.hotels.create');
    }

    public function store(HotelRequest $request): RedirectResponse
    {
        Hotel::query()->create($request->validated());

        return redirect()
            ->route('admin.hotels.index')
            ->with('status', 'Hotel added successfully.');
    }

    public function show(Hotel $hotel): View
    {
        return view('admin.hotels.show', compact('hotel'));
    }

    public function edit(Hotel $hotel): View
    {
        return view('admin.hotels.edit', compact('hotel'));
    }

    public function update(HotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $hotel->update($request->validated());

        return redirect()
            ->route('admin.hotels.index')
            ->with('status', 'Hotel updated successfully.');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('status', 'Hotel moved to trash.');
    }

    public function restore(Hotel $hotel): RedirectResponse
    {
        return $this->restoreModel($hotel, 'admin.hotels.index', 'Hotel');
    }

    public function forceDelete(Hotel $hotel): RedirectResponse
    {
        return $this->forceDeleteModel($hotel, 'admin.hotels.index', 'Hotel');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModels(Hotel::class, $request, 'admin.hotels.index', 'hotel(s)');
    }
}
