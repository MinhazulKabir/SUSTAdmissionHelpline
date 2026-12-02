@extends('layouts.admin')

@section('title', $role->name)

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header :title="$role->name">
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </x-page-header>

    <div class="card stack-sm">
        <p><strong>Slug:</strong> <code>{{ $role->slug }}</code></p>
        <h2 style="margin:0.5rem 0 0; font-size:1.05rem;">Assigned Users ({{ $role->users->count() }})</h2>
        @if ($role->users->isEmpty())
            <p class="muted" style="margin:0;">No users assigned to this role.</p>
        @else
            <ul style="margin:0; padding-left:1.2rem;">
                @foreach ($role->users as $user)
                    <li><a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a> ({{ $user->email }})</li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
