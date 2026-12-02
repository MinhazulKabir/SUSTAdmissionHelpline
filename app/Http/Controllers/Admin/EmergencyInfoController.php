<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesSoftDeletes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EmergencyInfoRequest;
use App\Models\EmergencyInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmergencyInfoController extends Controller
{
    use HandlesSoftDeletes;

    public function index(Request $request): View
    {
        return view('admin.emergency-infos.index', $this->paginateWithTrash(EmergencyInfo::class, $request));
    }

    public function create(): View
    {
        return view('admin.emergency-infos.create');
    }

    public function store(EmergencyInfoRequest $request): RedirectResponse
    {
        EmergencyInfo::query()->create($request->validated());

        return redirect()
            ->route('admin.emergency-infos.index')
            ->with('status', 'Emergency information created successfully.');
    }

    public function show(EmergencyInfo $emergencyInfo): View
    {
        return view('admin.emergency-infos.show', compact('emergencyInfo'));
    }

    public function edit(EmergencyInfo $emergencyInfo): View
    {
        return view('admin.emergency-infos.edit', compact('emergencyInfo'));
    }

    public function update(EmergencyInfoRequest $request, EmergencyInfo $emergencyInfo): RedirectResponse
    {
        $emergencyInfo->update($request->validated());

        return redirect()
            ->route('admin.emergency-infos.index')
            ->with('status', 'Emergency information updated successfully.');
    }

    public function destroy(EmergencyInfo $emergencyInfo): RedirectResponse
    {
        $emergencyInfo->delete();

        return redirect()
            ->route('admin.emergency-infos.index')
            ->with('status', 'Emergency information moved to trash.');
    }

    public function restore(EmergencyInfo $emergencyInfo): RedirectResponse
    {
        return $this->restoreModel($emergencyInfo, 'admin.emergency-infos.index', 'Emergency information');
    }

    public function forceDelete(EmergencyInfo $emergencyInfo): RedirectResponse
    {
        return $this->forceDeleteModel($emergencyInfo, 'admin.emergency-infos.index', 'Emergency information');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        return $this->bulkDeleteModels(EmergencyInfo::class, $request, 'admin.emergency-infos.index', 'item(s)');
    }
}
