@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="stack">
    <x-page-header title="Users" subtitle="Manage administrator and member accounts.">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Add User</a>
    </x-page-header>

    <div style="display:flex; justify-content:flex-end;">
        <x-search-bar :action="route('admin.users.index')" :value="$search" placeholder="Search users by name or email..." />
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td class="muted">{{ $user->email }}</td>
                        <td><span class="badge">{{ $user->role?->name ?? 'Unassigned' }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-secondary">View</a>
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @if (! $user->is(auth()->user()))
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Delete this user?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>
@endsection
