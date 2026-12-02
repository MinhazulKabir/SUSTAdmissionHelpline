@extends('layouts.admin')

@section('title', $restaurant->name)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$restaurant->name">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.restaurants.edit', $restaurant) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.restaurants.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Address:</strong> {{ $restaurant->address ?: '—' }}</p>
        <p><strong>Phone:</strong> {{ $restaurant->phone ?: '—' }}</p>
        <div class="prose">{!! $restaurant->safeDescription() !!}</div>
    </div>
</div>
@endsection
