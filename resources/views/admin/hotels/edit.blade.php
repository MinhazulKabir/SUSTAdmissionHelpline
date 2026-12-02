@extends('layouts.admin')

@section('title', 'Edit Hotel')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Hotel">
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.hotels.update', $hotel) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.hotels._form', ['hotel' => $hotel])
            <div>
                <button type="submit" class="btn btn-primary">Update Hotel</button>
            </div>
        </form>
    </div>
</div>
@endsection
