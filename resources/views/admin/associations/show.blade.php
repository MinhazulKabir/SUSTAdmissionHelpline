@extends('layouts.admin')

@section('title', $association->name)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$association->name">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.associations.edit', $association) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.associations.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>District:</strong> {{ $association->district ?: '—' }}</p>
        <div class="prose">{!! $association->safeDescription() !!}</div>
    </div>
</div>
@endsection
