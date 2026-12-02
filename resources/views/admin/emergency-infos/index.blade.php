@extends('layouts.admin')

@section('title', 'Emergency Information')

@section('content')
<div class="stack">
    <x-page-header title="Emergency Information" subtitle="Manage helplines, medical contacts, and admission-day alerts.">
        <a href="{{ route('admin.emergency-infos.create') }}" class="btn btn-primary">+ Add Emergency Info</a>
    </x-page-header>

    @include('admin.partials.trash-toolbar', [
        'routeBase' => 'admin.emergency-infos',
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
                    <th>Title</th>
                    <th>Category</th>
                    <th>Phone</th>
                    <th>Details</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        @if (! $showDeleted)
                            <td><input type="checkbox" form="bulk-destroy-form" name="ids[]" value="{{ $item->id }}" data-row-check aria-label="Select row"></td>
                        @endif
                        <td><strong>{{ $item->title }}</strong></td>
                        <td>{{ $item->category ?: '—' }}</td>
                        <td>{{ $item->phone ?: '—' }}</td>
                        <td class="muted">{{ $item->plainExcerpt(80) }}</td>
                        <td>@include('admin.partials.row-actions', ['routeBase' => 'admin.emergency-infos', 'item' => $item, 'showDeleted' => $showDeleted])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">No emergency records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
