@extends('layouts.admin')

@section('title', 'Restaurants')

@section('content')
<div class="stack">
    <x-page-header title="Restaurants" subtitle="Manage Sylhet and campus-area dining listings.">
        <a href="{{ route('admin.restaurants.create') }}" class="btn btn-primary">+ Add Restaurant</a>
    </x-page-header>

    @include('admin.partials.trash-toolbar', [
        'routeBase' => 'admin.restaurants',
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
                        <td>@include('admin.partials.row-actions', ['routeBase' => 'admin.restaurants', 'item' => $item, 'showDeleted' => $showDeleted])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No restaurants found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection
