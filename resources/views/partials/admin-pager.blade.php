{{-- resources/views/partials/admin-pager.blade.php --}}
{{-- Paginasi server-side dengan gaya Ruang Pustaka. Pakai: @include('partials.admin-pager', ['paginator' => $users]) --}}
@php
    $cur  = $paginator->currentPage();
    $last = max(1, $paginator->lastPage());

    if ($last <= 5) {
        $items = range(1, $last);
    } else {
        $set = collect([1, $cur - 1, $cur, $cur + 1, $last])
            ->filter(fn ($n) => $n >= 1 && $n <= $last)->unique()->sort()->values();
        $items = [];
        $prevN = null;
        foreach ($set as $n) {
            if ($prevN !== null && $n - $prevN > 1) { $items[] = '…'; }
            $items[] = $n;
            $prevN = $n;
        }
    }
@endphp

<div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 py-4 border-t border-[var(--line)]">
    <p class="text-xs text-[var(--muted)]">
        Menampilkan {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }} · Halaman {{ $cur }} dari {{ $last }}
    </p>

    <nav class="flex items-center gap-1" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="pg-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            </span>
        @else
            <a class="pg-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            </a>
        @endif

        @foreach ($items as $n)
            @if ($n === '…')
                <span class="px-1 text-[var(--muted)]" aria-hidden="true">…</span>
            @elseif ($n === $cur)
                <span class="pg-btn is-current" aria-current="page">{{ $n }}</span>
            @else
                <a class="pg-btn" href="{{ $paginator->url($n) }}" aria-label="Halaman {{ $n }}">{{ $n }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pg-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
            </a>
        @else
            <span class="pg-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
            </span>
        @endif
    </nav>
</div>

<style>
    .pg-btn {
        min-width: 34px; height: 34px; padding: 0 8px; display: inline-grid; place-items: center;
        border-radius: 10px; font-size: 12.5px; font-weight: 600; color: var(--ink);
        border: 1px solid transparent; transition: background-color .15s, transform .1s;
    }
    a.pg-btn:hover { background: var(--green-soft); }
    a.pg-btn:active { transform: scale(.94); }
    .pg-btn.is-disabled { opacity: .35; cursor: not-allowed; }
    .pg-btn.is-current { background: var(--ink); color: var(--surface); }
</style>