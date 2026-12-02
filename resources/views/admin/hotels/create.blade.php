@extends('layouts.admin')

@section('title', 'Add Hotel')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Hotel">
        <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.hotels.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.hotels._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Hotel</button>
            </div>
        </form>
    </div>
</div>
@endsection
