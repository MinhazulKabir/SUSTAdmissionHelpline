@extends('layouts.admin')

@section('title', 'Edit Role')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Role">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.roles._form', ['role' => $role])
            <div>
                <button type="submit" class="btn btn-primary">Update Role</button>
            </div>
        </form>
    </div>
</div>
@endsection
