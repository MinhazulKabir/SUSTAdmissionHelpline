@props([
    'routeBase',
    'showDeleted',
    'activeCount',
    'trashedCount',
    'search',
    'hasItems' => true,
])

<div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.75rem;">
    <div style="display:flex; flex-wrap:wrap; align-items:center; gap:0.75rem;">
        <div class="tabs">
            <a href="{{ route($routeBase.'.index') }}" class="{{ ! $showDeleted ? 'active' : '' }}">
                All ({{ $activeCount }})
            </a>
            <a href="{{ route($routeBase.'.index', ['trashed' => 1]) }}" class="{{ $showDeleted ? 'active' : '' }}">
                Trash ({{ $trashedCount }})
            </a>
        </div>

        @if (! $showDeleted && $hasItems)
            <form
                id="bulk-destroy-form"
                action="{{ route($routeBase.'.bulk-destroy') }}"
                method="POST"
                data-confirm="Move selected items to trash?"
            >
                @csrf
                <button type="submit" class="btn btn-sm btn-danger" data-bulk-submit disabled>
                    Trash Selected
                </button>
            </form>
        @endif
    </div>

    <x-search-bar
        :action="route($routeBase.'.index')"
        :value="$search"
        :extraParams="$showDeleted ? ['trashed' => 1] : []"
        :clearUrl="route($routeBase.'.index', $showDeleted ? ['trashed' => 1] : [])"
        placeholder="Filter records..."
    />
</div>
