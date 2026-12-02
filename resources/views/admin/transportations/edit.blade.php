@extends('layouts.admin')

@section('title', 'Edit Transport Route')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Transport Route">
        <a href="{{ route('admin.transportations.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.transportations.update', $transportation) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.transportations._form', ['transportation' => $transportation])
            <div>
                <button type="submit" class="btn btn-primary">Update Route</button>
            </div>
        </form>
    </div>
</div>
@endsection
