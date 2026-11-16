@extends('layouts.rp')

@section('title', 'Edit Voucher - Ruang Pustaka')
@section('own_skin', '1')
@section('no_back', '1')

@section('nav_right')
    @include('partials.admin-nav-right')
@endsection

@push('head')
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-8 space-y-6">
        <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center text-sm transition font-medium rp-back gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Voucher
        </a>

        <h1 class="text-2xl font-bold font-serif text-[var(--rp-ink)]">Edit Voucher</h1>

        @if($errors->any())
            <div class="bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 text-red-700 dark:text-red-300 text-sm px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.vouchers.update', $voucher->id) }}" method="POST" class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 md:p-8 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Kode Voucher</label>
                <input type="text" name="code" value="{{ old('code', $voucher->code) }}" placeholder="Contoh: HEMAT10"
                    class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Jenis Diskon</label>
                    <select name="type" id="type" onchange="toggleValueLabel()"
                        class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="percentage" {{ old('type', $voucher->type) === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                        <option value="fixed" {{ old('type', $voucher->type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wide" id="value-label">Nilai Diskon</label>
                    <input type="number" step="0.01" min="0" name="value" value="{{ old('value', $voucher->value) }}"
                        class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                </div>
            </div>

            <div>
                <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Berlaku Untuk</label>
                <select name="scope" id="scope" onchange="toggleBookList()"
                    class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    <option value="all" {{ old('scope', $voucher->scope) === 'all' ? 'selected' : '' }}>Semua Buku</option>
                    <option value="specific" {{ old('scope', $voucher->scope) === 'specific' ? 'selected' : '' }}>Buku Tertentu</option>
                </select>
            </div>

            @php
                $selectedBooks = old('books', $voucher->books->pluck('id')->toArray());
            @endphp

            <div id="book-list-wrapper" class="{{ $voucher->scope === 'specific' ? '' : 'hidden' }}">
                <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Pilih Buku</label>
                <div class="mt-2 border border-slate-200 rounded-xl max-h-56 overflow-y-auto p-3 space-y-1">
                    @forelse($books as $book)
                        <label class="flex items-center gap-2 py-1.5 text-sm text-slate-700 cursor-pointer">
                            <input type="checkbox" name="books[]" value="{{ $book->id }}"
                                {{ collect($selectedBooks)->contains($book->id) ? 'checked' : '' }}
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            {{ $book->title }}
                        </label>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada buku tersedia.</p>
                    @endforelse
                </div>
                <p class="text-xs text-slate-400 mt-1">Kamu bisa mencentang lebih dari satu buku.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Batas Pemakaian</label>
                    <input type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $voucher->usage_limit) }}" placeholder="Kosongkan jika tanpa batas"
                        class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Sudah dipakai {{ $voucher->used_count }} kali.</p>
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-800 uppercase tracking-wide">Tanggal Kadaluarsa</label>
                    <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', $voucher->expires_at?->format('Y-m-d')) }}" min="{{ date('Y-m-d') }}"
                        class="mt-2 w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Kosongkan jika voucher tidak kadaluarsa.</p>
                </div>
            </div>

            <div>
                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $voucher->is_active) ? 'checked' : '' }}
                        class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    Voucher aktif
                </label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[var(--rp-line)]">
                <a href="{{ route('admin.vouchers.index') }}" class="text-xs font-semibold text-[var(--rp-soft)] hover:text-[var(--rp-ink)] px-5 py-3 rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="bg-wine-700 hover:bg-wine-800 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>

    @push('scripts')
    <script>
        function toggleValueLabel() {
            const type = document.getElementById('type').value;
            document.getElementById('value-label').textContent = type === 'percentage' ? 'Nilai Diskon (%)' : 'Nilai Diskon (Rp)';
        }
        function toggleBookList() {
            const scope = document.getElementById('scope').value;
            const wrapper = document.getElementById('book-list-wrapper');
            wrapper.classList.toggle('hidden', scope !== 'specific');
        }
        toggleValueLabel();
        toggleBookList();

        // Kunci tanggal agar tidak bisa memilih sebelum hari ini (mengikuti waktu lokal pengguna)
        const expiresInput = document.getElementById('expires_at');
        if (expiresInput) {
            const today = new Date().toLocaleDateString('en-CA');
            expiresInput.min = today;
            expiresInput.addEventListener('change', function() {
                if (this.value && this.value < today) {
                    rpAlert('Tanggal kadaluarsa tidak boleh sebelum tanggal hari ini (' + today + ').', 'warning');
                    this.value = '{{ $voucher->expires_at ? $voucher->expires_at->format('Y-m-d') : '' }}';
                    if (this.value < today) {
                        this.value = today;
                    }
                }
            });
        }
    </script>
    @endpush
    @include('partials.rp-modal')
@endsection