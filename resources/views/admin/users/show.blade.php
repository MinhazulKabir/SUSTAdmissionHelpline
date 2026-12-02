@extends('layouts.admin')

@section('title', $user->name)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$user->name">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> <span class="badge">{{ $user->role?->name ?? 'Unassigned' }}</span></p>
        <p><strong>Created:</strong> {{ $user->created_at?->format('d M Y, h:i A') }}</p>
    </div>
</div>
@endsection
