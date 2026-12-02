@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="stack">
    <x-page-header
        title="Admin Dashboard"
        subtitle="Manage SUST Admission Helpline routes, district associations, hotels, restaurants, emergency contacts, and accounts."
    />

    <div class="grid grid-4">
        @foreach ($metrics as $metric)
            <a href="{{ $metric['route'] }}" class="card card-hover" style="color:inherit; text-decoration:none;">
                <span class="muted" style="font-size:0.85rem; font-weight:600;">{{ $metric['label'] }}</span>
                <div style="font-size:2rem; font-weight:800; line-height:1.2; margin:0.35rem 0;">
                    {{ $metric['count'] }}
                </div>
                @if ($metric['trashed'] > 0)
                    <span class="badge badge-amber">{{ $metric['trashed'] }} in trash</span>
                @else
                    <span class="badge">Active</span>
                @endif
            </a>
        @endforeach
    </div>

    <section class="card stack-sm">
        <h2 style="margin:0; font-size:1.1rem;">Quick Actions</h2>
        <div style="display:flex; flex-wrap:wrap; gap:0.6rem;">
            <a href="{{ route('admin.transportations.create') }}" class="btn btn-primary">+ New Transport Route</a>
            <a href="{{ route('admin.associations.create') }}" class="btn btn-secondary">+ New Association</a>
            <a href="{{ route('admin.hotels.create') }}" class="btn btn-secondary">+ New Hotel</a>
            <a href="{{ route('admin.restaurants.create') }}" class="btn btn-secondary">+ New Restaurant</a>
            <a href="{{ route('admin.emergency-infos.create') }}" class="btn btn-secondary">+ New Emergency Info</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-secondary">+ New User</a>
        </div>
    </section>
</div>
@endsection
