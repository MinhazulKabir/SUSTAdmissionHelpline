@extends('layouts.admin')

@section('title', $hotel->name)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$hotel->name">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Address:</strong> {{ $hotel->address ?: '—' }}</p>
        <p><strong>Phone:</strong> {{ $hotel->phone ?: '—' }}</p>
        <div class="prose">{!! $hotel->safeDescription() !!}</div>
    </div>
</div>
@endsection
