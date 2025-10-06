@if (session($type ?? 'success'))
    <div class="alert alert-{{ $type ?? 'success' }} alert-dismissible fade show">
        {{ session($type ?? 'success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
