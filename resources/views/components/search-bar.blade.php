@props([
    'action',
    'value' => '',
    'placeholder' => 'Search...',
    'extraParams' => [],
    'clearUrl' => null,
])

<form action="{{ $action }}" method="GET" class="search-form" role="search">
    @foreach ($extraParams as $key => $paramValue)
        @if ($paramValue !== null && $paramValue !== '')
            <input type="hidden" name="{{ $key }}" value="{{ $paramValue }}">
        @endif
    @endforeach

    <input
        type="search"
        name="q"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="form-control"
        aria-label="{{ $placeholder }}"
    >
    <button type="submit" class="btn btn-primary">Search</button>

    @if ($value !== '')
        <a href="{{ $clearUrl ?? $action }}" class="btn btn-secondary">Clear</a>
    @endif
</form>
