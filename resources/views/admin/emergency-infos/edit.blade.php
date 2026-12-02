@extends('layouts.admin')

@section('title', 'Edit Emergency Info')

@section('content')
<div class="stack" style="max-width:680px;">
    <x-page-header title="Edit Emergency Info">
        <a href="{{ route('admin.emergency-infos.index') }}" class="btn btn-secondary">Back to List</a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.emergency-infos.update', $emergencyInfo) }}" method="POST" class="stack">
            @csrf
            @method('PUT')
            @include('admin.emergency-infos._form', ['emergencyInfo' => $emergencyInfo])
            <div>
                <button type="submit" class="btn btn-primary">Update Emergency Info</button>
            </div>
        </form>
    </div>
</div>
@endsection
