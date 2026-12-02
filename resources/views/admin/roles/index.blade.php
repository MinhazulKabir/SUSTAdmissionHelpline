@extends('layouts.admin')

@section('title', 'Roles')

@section('content')
<div class="stack">
    <x-page-header title="Roles" subtitle="Manage access roles assigned to user accounts.">
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">+ Add Role</a>
    </x-page-header>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Users</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr>
                        <td><strong>{{ $role->name }}</strong></td>
                        <td><code>{{ $role->slug }}</code></td>
                        <td><span class="badge badge-muted">{{ $role->users_count }}</span></td>
                        <td>
                            <div class="table-actions">
                                <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-sm btn-secondary">View</a>
                                <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-secondary">Edit</a>
                                @if (! $role->isSystem())
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" data-confirm="Delete this role?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">No roles found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $roles->links() }}
</div>
@endsection
