@extends('layouts.admin')

@section('title', 'Add Transport Route')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Transport Route">
        <a href="{{ route('admin.transportations.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.transportations.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.transportations._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Route</button>
            </div>
        </form>
    </div>
</div>
@endsection
