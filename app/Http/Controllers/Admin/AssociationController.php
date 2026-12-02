<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSoftDeletes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssociationRequest;
use App\Models\Association;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssociationController extends Controller
{
    use HandlesSoftDeletes;

    public function index(Request $request): View
    {
        return view('admin.associations.index', $this->paginateWithTrash(Association::class, $request));
    }

    public function create(): View
    {
        return view('admin.associations.create');
    }

    public function store(AssociationRequest $request): RedirectResponse
    {
        Association::query()->create($request->validated());

        return redirect()
            ->route('admin.associations.index')
            ->with('status', 'Association created successfully.');
    }

    public function show(Association $association): View
    {
        return view('admin.associations.show', compact('association'));
    }

    public function edit(Association $association): View
    {
        return view('admin.associations.edit', compact('association'));
    }

    public function update(AssociationRequest $request, Association $association): RedirectResponse
    {
        $association->update($request->validated());

        return redirect()
            ->route('admin.associations.index')
            ->with('status', 'Association updated successfully.');
    }

    public function destroy(Association $association): RedirectResponse
    {
        $association->delete();

        return redirect()
            ->route('admin.associations.index')
            ->with('status', 'Association moved to trash.');
    }

    public function restore(Association $association): RedirectResponse
    {
        return $this->restoreModel($association, 'admin.associations.index', 'Association');
    }

    public function forceDelete(Association $association): RedirectResponse
    {
        return $this->forceDeleteModel($association, 'admin.associations.index', 'Association');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModels(Association::class, $request, 'admin.associations.index', 'association(s)');
    }
}
