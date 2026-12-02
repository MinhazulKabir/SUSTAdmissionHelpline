@extends('layouts.admin')

@section('title', 'Add Restaurant')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Restaurant">
        <a href="{{ route('admin.restaurants.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.restaurants.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.restaurants._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Restaurant</button>
            </div>
        </form>
    </div>
</div>
@endsection
