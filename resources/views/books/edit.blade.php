@extends('layouts.rp')

@section('title', 'Edit Data Buku - Ruang Pustaka')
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
    <div class="max-w-4xl w-full mx-auto px-6 py-8 space-y-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm transition font-medium rp-back gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard Admin
        </a>

        <div class="bg-gradient-to-r from-wine-900 via-ink-900 to-wine-900 border border-wine-800 rounded-3xl p-6 text-wine-100 shadow-lg">
            <span class="bg-gold-500/20 text-gold-400 border border-gold-500/30 text-[10px] px-3 py-1 rounded-full font-bold uppercase tracking-wider">Formulir Admin</span>
            <h2 class="text-xl font-bold font-serif text-white mt-3">Edit Data Buku: {{ $book->title }}</h2>
            <p class="text-xs text-wine-200 mt-1">Perbarui informasi detail mengenai koleksi buku pustaka.</p>
        </div>

        <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-3xl p-6 sm:p-8 shadow-sm">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-2xl text-xs space-y-1">
                        <p class="font-bold">Terjadi kesalahan input:</p>
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Kategori Buku -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Kategori Buku (Pilih Maksimal 4)</label>
                                <span id="edit-selected-counter" class="text-[11px] font-semibold text-[#2D5A27] bg-[#E2ECE9] px-2 py-0.5 rounded-full hidden">0 dipilih</span>
                            </div>
                        </div>
                        
                        <div class="border border-slate-200 rounded-2xl p-3.5 space-y-3 bg-slate-50/50">
                            <!-- Input Search Kategori -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                <input type="text" id="edit-cat-search" oninput="handleEditCatSearch(this.value)" placeholder="Cari nama kategori..." 
                                    class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-8 py-2 text-xs text-[#1F2937] focus:outline-none focus:border-blue-600 transition">
                                <button type="button" id="edit-cat-search-clear" onclick="clearEditCatSearch()" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            @php
                                // Mengambil ID kategori yang sudah dipilih sebelumnya oleh buku ini
                                $selectedCategories = $book->categories->pluck('id')->toArray();
                            @endphp

                            <div id="edit-cat-list" class="space-y-1.5 min-h-[148px]">
                                @forelse($categories as $cat)
                                    <div class="flex items-center justify-between text-xs text-[#1F2937] hover:bg-white p-2 rounded-xl transition border border-transparent hover:border-slate-100 edit-cat-item" data-id="{{ $cat->id }}" data-name="{{ strtolower($cat->name) }}">
                                        <label class="flex items-center gap-3 cursor-pointer flex-1">
                                            <input type="checkbox" name="categories[]" value="{{ $cat->id }}" 
                                                class="category-checkbox w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500"
                                                {{ in_array($cat->id, $selectedCategories) ? 'checked' : '' }}>
                                            <span class="font-medium text-slate-700">{{ $cat->name }}</span>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 text-center py-6">Belum ada kategori tersedia.</p>
                                @endforelse
                            </div>

                            <!-- Bar Navigasi Pagination Kategori -->
                            <div id="edit-cat-pagination" class="flex items-center justify-between pt-2.5 border-t border-slate-200/80 text-xs text-slate-500">
                                <span id="edit-cat-page-info" class="text-[11px] font-medium text-slate-500">Hal. 1 dari 1</span>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" id="edit-cat-prev-btn" onclick="prevEditCatPage()" class="px-3 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed transition text-xs font-semibold shadow-xs cursor-pointer">
                                        ← Prev
                                    </button>
                                    <button type="button" id="edit-cat-next-btn" onclick="nextEditCatPage()" class="px-3 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed transition text-xs font-semibold shadow-xs cursor-pointer">
                                        Next →
                                    </button>
                                </div>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400">Kamu bisa mencentang lebih dari satu kategori (maksimal 4).</p>
                    </div>

                    <!-- Judul Buku -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Judul Buku</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-blue-600">
                    </div>

                    <!-- Grid Penulis & Penerbit -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Penulis</label>
                            <input type="text" name="author" value="{{ old('author', $book->author) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Penerbit</label>
                            <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <!-- Harga (Rp) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $book->price) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-blue-600">
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs focus:outline-none focus:border-blue-600">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <!-- Tombol Aksi Form -->
                    <div class="pt-4 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600">Batal</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md hover:bg-blue-700">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk Pagination, Pencarian & Membatasi Maksimal 4 Pilihan Kategori -->
    @push('scripts')
    <script>
        let editCatPage = 1;
            const EDIT_CATS_PER_PAGE = 4;
            let editCatQuery = '';

            function getVisibleEditCats() {
                const allItems = Array.from(document.querySelectorAll('.edit-cat-item'));
                if (!editCatQuery) {
                    return allItems;
                }
                return allItems.filter(item => {
                    const name = (item.getAttribute('data-name') || '').toLowerCase();
                    return name.includes(editCatQuery.toLowerCase());
                });
            }

            function renderEditCatPagination() {
                const allItems = Array.from(document.querySelectorAll('.edit-cat-item'));
                const matchedItems = getVisibleEditCats();
                const totalItems = matchedItems.length;
                const totalPages = Math.max(1, Math.ceil(totalItems / EDIT_CATS_PER_PAGE));

                if (editCatPage > totalPages) {
                    editCatPage = totalPages;
                }
                if (editCatPage < 1) {
                    editCatPage = 1;
                }

                allItems.forEach(item => {
                    item.style.display = 'none';
                });

                const startIndex = (editCatPage - 1) * EDIT_CATS_PER_PAGE;
                const endIndex = startIndex + EDIT_CATS_PER_PAGE;
                const pageItems = matchedItems.slice(startIndex, endIndex);

                pageItems.forEach(item => {
                    item.style.display = 'flex';
                });

                let emptyMsg = document.getElementById('edit-cat-empty');
                const listContainer = document.getElementById('edit-cat-list');
                if (totalItems === 0 && allItems.length > 0) {
                    if (!emptyMsg) {
                        emptyMsg = document.createElement('p');
                        emptyMsg.id = 'edit-cat-empty';
                        emptyMsg.className = 'text-xs text-slate-400 text-center py-6';
                        listContainer.appendChild(emptyMsg);
                    }
                    emptyMsg.textContent = `Tidak ada kategori yang cocok dengan "${editCatQuery}".`;
                    emptyMsg.style.display = 'block';
                } else if (emptyMsg) {
                    emptyMsg.style.display = 'none';
                }

                const pageInfo = document.getElementById('edit-cat-page-info');
                const prevBtn = document.getElementById('edit-cat-prev-btn');
                const nextBtn = document.getElementById('edit-cat-next-btn');
                const paginationBox = document.getElementById('edit-cat-pagination');

                if (pageInfo) {
                    pageInfo.textContent = `Hal. ${editCatPage} dari ${totalPages} (${totalItems} kategori)`;
                }
                if (prevBtn) {
                    prevBtn.disabled = (editCatPage <= 1);
                }
                if (nextBtn) {
                    nextBtn.disabled = (editCatPage >= totalPages);
                }
                if (paginationBox) {
                    paginationBox.style.display = (allItems.length > 0) ? 'flex' : 'none';
                }

                updateEditSelectedCounter();
            }

            function prevEditCatPage() {
                if (editCatPage > 1) {
                    editCatPage--;
                    renderEditCatPagination();
                }
            }

            function nextEditCatPage() {
                const matchedItems = getVisibleEditCats();
                const totalPages = Math.ceil(matchedItems.length / EDIT_CATS_PER_PAGE);
                if (editCatPage < totalPages) {
                    editCatPage++;
                    renderEditCatPagination();
                }
            }

            function handleEditCatSearch(val) {
                editCatQuery = val.trim();
                const clearBtn = document.getElementById('edit-cat-search-clear');
                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', editCatQuery === '');
                }
                editCatPage = 1;
                renderEditCatPagination();
            }

            function clearEditCatSearch() {
                const searchInput = document.getElementById('edit-cat-search');
                if (searchInput) {
                    searchInput.value = '';
                }
                handleEditCatSearch('');
            }

            function updateEditSelectedCounter() {
                const checked = document.querySelectorAll('.category-checkbox:checked');
                const counter = document.getElementById('edit-selected-counter');
                if (counter) {
                    if (checked.length > 0) {
                        counter.textContent = `${checked.length}/4 dipilih`;
                        counter.classList.remove('hidden');
                    } else {
                        counter.classList.add('hidden');
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                renderEditCatPagination();

                const checkboxes = document.querySelectorAll('.category-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function () {
                        const checkedCount = document.querySelectorAll('.category-checkbox:checked').length;
                        if (checkedCount > 4) {
                            this.checked = false;
                            rpAlert('Maksimal kategori yang dapat dipilih adalah 4!', 'warning');
                        }
                        updateEditSelectedCounter();
                    });
                });
            });
        </script>
    @endpush
@endsection