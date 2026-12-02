<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait HandlesSoftDeletes
{
    /**
     * @param  class-string<Model>  $modelClass
     * @return array{items: LengthAwarePaginator, showDeleted: bool, search: string, activeCount: int, trashedCount: int}
     */
    protected function paginateWithTrash(string $modelClass, Request $request, int $perPage = 15): array
    {
        $showDeleted = $request->boolean('trashed') || $request->input('show_deleted') === '1';
        $search = $request->string('q')->trim()->toString();

        $query = $showDeleted
            ? $modelClass::onlyTrashed()
            : $modelClass::query();

        $items = $query
            ->search($search)
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'items' => $items,
            'showDeleted' => $showDeleted,
            'search' => $search,
            'activeCount' => $modelClass::query()->count(),
            'trashedCount' => $modelClass::onlyTrashed()->count(),
        ];
    }

    protected function restoreModel(Model $model, string $indexRoute, string $label): RedirectResponse
    {
        $model->restore();

        return redirect()
            ->route($indexRoute, ['trashed' => 1])
            ->with('status', "{$label} restored successfully.");
    }

    protected function forceDeleteModel(Model $model, string $indexRoute, string $label): RedirectResponse
    {
        $model->forceDelete();

        return redirect()
            ->route($indexRoute, ['trashed' => 1])
            ->with('status', "{$label} permanently deleted.");
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    protected function bulkDeleteModels(
        string $modelClass,
        Request $request,
        string $indexRoute,
        string $label
    ): RedirectResponse {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $deleted = $modelClass::query()->whereIn('id', $validated['ids'])->delete();

        return redirect()
            ->route($indexRoute)
            ->with('status', "{$deleted} {$label} moved to trash.");
    }
}
