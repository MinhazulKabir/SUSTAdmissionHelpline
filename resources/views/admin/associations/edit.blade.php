@extends('layouts.admin')

@section('title', 'Edit Association')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Association">
        <a href="{{ route('admin.associations.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.associations.update', $association) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.associations._form', ['association' => $association])
            <div>
                <button type="submit" class="btn btn-primary">Update Association</button>
            </div>
        </form>
    </div>
</div>
@endsection
