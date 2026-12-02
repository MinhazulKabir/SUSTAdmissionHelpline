@extends('layouts.admin')

@section('title', 'Edit Restaurant')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Restaurant">
        <a href="{{ route('admin.restaurants.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.restaurants.update', $restaurant) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.restaurants._form', ['restaurant' => $restaurant])
            <div>
                <button type="submit" class="btn btn-primary">Update Restaurant</button>
            </div>
        </form>
    </div>
</div>
@endsection
