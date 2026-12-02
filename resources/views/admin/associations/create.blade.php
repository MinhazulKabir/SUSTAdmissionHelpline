@extends('layouts.admin')

@section('title', 'Add Association')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Association">
        <a href="{{ route('admin.associations.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.associations.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.associations._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Association</button>
            </div>
        </form>
    </div>
</div>
@endsection
