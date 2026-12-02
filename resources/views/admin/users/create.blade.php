@extends('layouts.admin')

@section('title', 'Add User')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add User">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.users.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.users._form')
            <div>
                <button type="submit" class="btn btn-primary">Save User</button>
            </div>
        </form>
    </div>
</div>
@endsection
