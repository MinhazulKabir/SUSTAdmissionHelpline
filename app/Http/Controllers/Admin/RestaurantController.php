<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSoftDeletes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestaurantRequest;
use App\Models\Restaurant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    use HandlesSoftDeletes;

    public function index(Request $request): View
    {
        return view('admin.restaurants.index', $this->paginateWithTrash(Restaurant::class, $request));
    }

    public function create(): View
    {
        return view('admin.restaurants.create');
    }

    public function store(RestaurantRequest $request): RedirectResponse
    {
        Restaurant::query()->create($request->validated());

        return redirect()
            ->route('admin.restaurants.index')
            ->with('status', 'Restaurant added successfully.');
    }

    public function show(Restaurant $restaurant): View
    {
        return view('admin.restaurants.show', compact('restaurant'));
    }

    public function edit(Restaurant $restaurant): View
    {
        return view('admin.restaurants.edit', compact('restaurant'));
    }

    public function update(RestaurantRequest $request, Restaurant $restaurant): RedirectResponse
    {
        $restaurant->update($request->validated());

        return redirect()
            ->route('admin.restaurants.index')
            ->with('status', 'Restaurant updated successfully.');
    }

    public function destroy(Restaurant $restaurant): RedirectResponse
    {
        $restaurant->delete();

        return redirect()
            ->route('admin.restaurants.index')
            ->with('status', 'Restaurant moved to trash.');
    }

    public function restore(Restaurant $restaurant): RedirectResponse
    {
        return $this->restoreModel($restaurant, 'admin.restaurants.index', 'Restaurant');
    }

    public function forceDelete(Restaurant $restaurant): RedirectResponse
    {
        return $this->forceDeleteModel($restaurant, 'admin.restaurants.index', 'Restaurant');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModels(Restaurant::class, $request, 'admin.restaurants.index', 'restaurant(s)');
    }
}
