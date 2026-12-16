
@props(['paginator'])

@if ($paginator->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $paginator->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
@endif
