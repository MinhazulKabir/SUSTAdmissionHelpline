@if (session('status'))
    <div class="alert alert-success" role="status">
        <div>{{ session('status') }}</div>
        <button type="button" class="alert-close" data-dismiss-alert aria-label="Dismiss">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div>
            <strong>Please review the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" data-dismiss-alert aria-label="Dismiss">&times;</button>
    </div>
@endif
