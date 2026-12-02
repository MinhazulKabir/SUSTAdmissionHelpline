@extends('layouts.admin')

@section('title', 'Transport Route Details')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Transport Route Details">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.transportations.edit', $transportation) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.transportations.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Starting Point:</strong> {{ $transportation->source }}</p>
        <p><strong>Via / Stops:</strong> {{ $transportation->middle_point ?: '—' }}</p>
        <p><strong>Destination:</strong> {{ $transportation->destination }}</p>
        <p><strong>Fare / Cost:</strong> <span class="badge">{{ $transportation->formattedCost() }}</span></p>
    </div>
</div>
@endsection
