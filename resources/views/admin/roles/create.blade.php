@extends('layouts.admin')

@section('title', 'Add Role')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Role">
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.roles.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.roles._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Role</button>
            </div>
        </form>
    </div>
</div>
@endsection
