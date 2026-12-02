@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit User">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['user' => $user])
            <div>
                <button type="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>
@endsection
