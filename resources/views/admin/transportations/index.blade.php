@extends('layouts.admin')

@section('title', 'Transportations')

@section('content')
<div class="stack">
    <x-page-header title="Transport Routes" subtitle="Manage Sylhet to SUST routes, stops, and fares.">
        <a href="{{ route('admin.transportations.create') }}" class="btn btn-primary">+ Add Route</a>
    </x-page-header>

    @include('admin.partials.trash-toolbar', [
        'routeBase' => 'admin.transportations',
        'showDeleted' => $showDeleted,
        'activeCount' => $activeCount,
        'trashedCount' => $trashedCount,
        'search' => $search,
        'hasItems' => $items->isNotEmpty(),
    ])

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    @if (! $showDeleted)
                        <th style="width:40px;"><input type="checkbox" data-select-all aria-label="Select all"></th>
                    @endif
                    <th>Starting Point</th>
                    <th>Via / Stops</th>
                    <th>Destination</th>
                    <th>Cost / Fare</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @if (! $showDeleted)
                            <td><input type="checkbox" form="bulk-destroy-form" name="ids[]" value="{{ $item->id }}" data-row-check aria-label="Select row"></td>
                        @endif
                        <td>{{ $item->source }}</td>
                        <td class="muted">{{ $item->middle_point ?: '—' }}</td>
                        <td>{{ $item->destination }}</td>
                        <td><span class="badge">{{ $item->formattedCost() }}</span></td>
                        <td>@include('admin.partials.row-actions', ['routeBase' => 'admin.transportations', 'item' => $item, 'showDeleted' => $showDeleted])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">No transport routes found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
