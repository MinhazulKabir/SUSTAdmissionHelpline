@extends('layouts.admin')

@section('title', 'Add Emergency Info')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Add Emergency Info">
        <a href="{{ route('admin.emergency-infos.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.emergency-infos.store') }}" method="POST" class="stack">
            @csrf
            @include('admin.emergency-infos._form')
            <div>
                <button type="submit" class="btn btn-primary">Save Emergency Info</button>
            </div>
        </form>
    </div>
</div>
@endsection
