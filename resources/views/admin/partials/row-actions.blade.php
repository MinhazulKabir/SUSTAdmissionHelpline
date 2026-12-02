@props([
    'routeBase',
    'item',
    'showDeleted' => false,
])

<div class="table-actions">
    @if ($showDeleted)
        <form action="{{ route($routeBase.'.restore', $item) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-primary">Restore</button>
        </form>
        <form
            action="{{ route($routeBase.'.force-delete', $item) }}"
            method="POST"
            data-confirm="Permanently delete this record? This cannot be undone."
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Delete Permanently</button>
        </form>
    @else
        <a href="{{ route($routeBase.'.show', $item) }}" class="btn btn-sm btn-secondary">View</a>
        <a href="{{ route($routeBase.'.edit', $item) }}" class="btn btn-sm btn-secondary">Edit</a>
        <form
            action="{{ route($routeBase.'.destroy', $item) }}"
            method="POST"
            data-confirm="Move this record to trash?"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">Trash</button>
        </form>
    @endif
</div>
