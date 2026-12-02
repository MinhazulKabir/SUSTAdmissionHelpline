@extends('layouts.admin')

@section('title', 'Associations')

@section('content')
<div class="stack">
    <x-page-header title="District Associations" subtitle="Manage SUST district student associations and contact details.">
        <a href="{{ route('admin.associations.create') }}" class="btn btn-primary">+ Add Association</a>
    </x-page-header>

    @include('admin.partials.trash-toolbar', [
        'routeBase' => 'admin.associations',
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
                    <th>Association Name</th>
                    <th>District</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @if (! $showDeleted)
                            <td><input type="checkbox" form="bulk-destroy-form" name="ids[]" value="{{ $item->id }}" data-row-check aria-label="Select row"></td>
                        @endif
                        <td><strong>{{ $item->name }}</strong></td>
                        <td>{{ $item->district ?: '—' }}</td>
                        <td class="muted">{{ $item->plainExcerpt(100) }}</td>
                        <td>@include('admin.partials.row-actions', ['routeBase' => 'admin.associations', 'item' => $item, 'showDeleted' => $showDeleted])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No associations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
