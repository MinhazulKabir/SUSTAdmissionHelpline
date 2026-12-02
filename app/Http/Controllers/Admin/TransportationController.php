<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSoftDeletes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TransportationRequest;
use App\Models\Transportation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransportationController extends Controller
{
    use HandlesSoftDeletes;

    public function index(Request $request): View
    {
        return view('admin.transportations.index', $this->paginateWithTrash(Transportation::class, $request));
    }

    public function create(): View
    {
        return view('admin.transportations.create');
    }

    public function store(TransportationRequest $request): RedirectResponse
    {
        Transportation::query()->create($request->validated());

        return redirect()
            ->route('admin.transportations.index')
            ->with('status', 'Transport route created successfully.');
    }

    public function show(Transportation $transportation): View
    {
        return view('admin.transportations.show', compact('transportation'));
    }

    public function edit(Transportation $transportation): View
    {
        return view('admin.transportations.edit', compact('transportation'));
    }

    public function update(TransportationRequest $request, Transportation $transportation): RedirectResponse
    {
        $transportation->update($request->validated());

        return redirect()
            ->route('admin.transportations.index')
            ->with('status', 'Transport route updated successfully.');
    }

    public function destroy(Transportation $transportation): RedirectResponse
    {
        $transportation->delete();

        return redirect()
            ->route('admin.transportations.index')
            ->with('status', 'Transport route moved to trash.');
    }

    public function restore(Transportation $transportation): RedirectResponse
    {
        return $this->restoreModel($transportation, 'admin.transportations.index', 'Transport route');
    }

    public function forceDelete(Transportation $transportation): RedirectResponse
    {
        return $this->forceDeleteModel($transportation, 'admin.transportations.index', 'Transport route');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModels(Transportation::class, $request, 'admin.transportations.index', 'route(s)');
    }
}
