@extends('layouts.app')

@section('title', 'District Student Associations — SUST Admission Helpline')

@section('content')
<div class="stack">
    <x-page-header
        title="District Student Associations"
        subtitle="Search by your home district or association name to find student volunteers and campus help desks."
    >
        <x-search-bar
            :action="route('associations.index')"
            :value="$search"
            placeholder="Search district or association..."
        />
    </x-page-header>

    @if ($associations->isEmpty())
        <div class="card empty-state">
            <p style="margin:0;">No associations matched your search. Try another district name or clear the search filter.</p>
        </div>
    @else
        <div class="grid grid-3">
            @foreach ($associations as $association)
                <article class="card stack-sm">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                        <h2 style="margin:0; font-size:1.1rem;">{{ $association->name }}</h2>
                        @if ($association->district)
                            <span class="badge">{{ $association->district }}</span>
                        @endif
                    </div>

                    <div class="prose">
                        {!! $association->safeDescription() !!}
                    </div>
                </article>
            @endforeach
        </div>

        {{ $associations->links() }}
    @endif
</div>
@endsection
