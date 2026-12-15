@once<style>.admin-pagination{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px;border-top:1px solid var(--line);font-size:12px}.admin-pagination a,.admin-pagination .disabled{padding:9px 12px;border:1px solid var(--line);text-decoration:none}.admin-pagination a:hover{background:var(--brown);color:#fff}.admin-pagination .disabled{opacity:.45}</style>@endonce
@if($paginator->hasPages())
<nav class="admin-pagination" aria-label="Pagination">
    @if($paginator->onFirstPage())<span class="disabled">← Previous</span>@else<a href="{{ $paginator->previousPageUrl() }}">← Previous</a>@endif
    <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Next →</a>@else<span class="disabled">Next →</span>@endif
</nav>
@endif
