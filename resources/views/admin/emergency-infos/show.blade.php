@extends('layouts.admin')

@section('title', $emergencyInfo->title)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$emergencyInfo->title">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.emergency-infos.edit', $emergencyInfo) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.emergency-infos.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Category:</strong> {{ $emergencyInfo->category ?: '—' }}</p>
        <p><strong>Phone:</strong> {{ $emergencyInfo->phone ?: '—' }}</p>
        <div class="prose">{!! $emergencyInfo->safeDescription() !!}</div>
    </div>
</div>
@endsection
