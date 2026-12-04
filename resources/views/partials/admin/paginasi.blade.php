@php /** @var \Illuminate\Pagination\LengthAwarePaginator $p */ @endphp
<div class="pager">
    <span>{{ $p->total() }} data</span>
    @if ($p->hasPages())
        <nav aria-label="Halaman">
            @if ($p->onFirstPage())
                <span class="pg dis">Sebelumnya</span>
            @else
                <a href="{{ $p->previousPageUrl() }}">Sebelumnya</a>
            @endif

            @for ($i = 1; $i <= $p->lastPage(); $i++)
                @if ($i === $p->currentPage())
                    <span class="pg cur">{{ $i }}</span>
                @else
                    <a href="{{ $p->url($i) }}">{{ $i }}</a>
                @endif
            @endfor

            @if ($p->hasMorePages())
                <a href="{{ $p->nextPageUrl() }}">Selanjutnya</a>
            @else
                <span class="pg dis">Selanjutnya</span>
            @endif
        </nav>
    @endif
</div>
