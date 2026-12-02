@extends('layouts.admin')

@section('title', 'Hotels')

@section('content')
<div class="stack">
    <x-page-header title="Hotels" subtitle="Manage Sylhet hotel and lodging listings.">
        <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">+ Add Hotel</a>
    </x-page-header>

    @include('admin.partials.trash-toolbar', [
        'routeBase' => 'admin.hotels',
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
                    <th>Name</th>
                    <th>Address</th>
                    <th>Phone</th>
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
                        <td class="muted">{{ $item->address ?: '—' }}</td>
                        <td>{{ $item->phone ?: '—' }}</td>
                        <td>@include('admin.partials.row-actions', ['routeBase' => 'admin.hotels', 'item' => $item, 'showDeleted' => $showDeleted])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No hotels found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
