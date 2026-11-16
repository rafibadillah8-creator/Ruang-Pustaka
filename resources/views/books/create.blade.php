@extends('layouts.rp')

@section('title', 'Tambah E-Book Baru - Ruang Pustaka')
@section('own_skin', '1')
@section('no_back', '1')

@section('nav_right')
    @include('partials.admin-nav-right')
@endsection

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>(function () { try { var t = localStorage.getItem('rp-theme'); if (!t) t = 'light'; document.documentElement.dataset.theme = t } catch (e) { } })()</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

@section('content')
    <div class="max-w-3xl mx-auto px-6 py-8">
        <!-- Tombol Kembali ke Dashboard Admin -->
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm mb-6 transition font-medium rp-back gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard Admin
        </a>

        <div class="bg-[var(--rp-surface)] border border-[var(--rp-line)] rounded-2xl p-6 md:p-8 shadow-sm">
            <h1 class="text-2xl font-bold font-serif mb-2">Tambah E-Book Baru</h1>
            <p class="text-xs text-[var(--rp-soft)] mb-6">Isi formulir di bawah ini untuk menambahkan koleksi buku baru ke katalog.</p>

            <!-- Kotak Pesan Error Validasi -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/60 text-red-600 dark:text-red-300 text-xs rounded-xl">
                    <p class="font-bold mb-1">Terjadi kesalahan pengisian form:</p>
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Pilihan Kategori Buku + Fitur Tambah & Hapus Kategori -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Kategori Buku (Pilih satu atau lebih)</label>
                            <span id="selected-category-counter" class="text-[11px] font-semibold text-[#2D5A27] bg-[#E2ECE9] px-2 py-0.5 rounded-full hidden">0 dipilih</span>
                        </div>
                        
                        <!-- Tombol Buka Input Tambah Kategori -->
                        <button type="button" onclick="toggleAddCategoryBox()" class="text-xs text-[#1F2937] font-semibold hover:underline flex items-center gap-1">
                            + Tambah Kategori Baru
                        </button>
                    </div>

                    <!-- Kotak Form Tambah Kategori Cepat (Hidden by default) -->
                    <div id="add-category-container" class="hidden p-3 bg-[#F4F7F6] border border-[#D5E1DC] rounded-xl space-y-2">
                        <div class="flex gap-2">
                            <input type="text" id="new-category-name" placeholder="Nama kategori baru..." class="flex-1 bg-white border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-[#2D5A27]">
                            <button type="button" onclick="storeNewCategory()" class="bg-[#2D5A27] hover:bg-[#234A1F] text-white text-xs px-4 py-1.5 rounded-lg font-semibold transition cursor-pointer">
                                Simpan
                            </button>
                        </div>
                        <p id="category-error" class="text-[11px] text-red-600 hidden"></p>
                    </div>

                    <!-- Panel Kategori dengan Search & Pagination -->
                    <div class="bg-[#F4F7F6] border border-slate-200 rounded-2xl p-3.5 space-y-3">
                        <!-- Input Search Kategori -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input type="text" id="category-search-input" oninput="handleCategorySearch(this.value)" placeholder="Cari nama kategori..." 
                                class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-8 py-2 text-xs text-[#1F2937] focus:outline-none focus:border-[#2D5A27] transition">
                            <button type="button" id="category-search-clear" onclick="clearCategorySearch()" class="hidden absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Daftar Item Kategori (Hanya menampilkan 4 per halaman agar ringkas) -->
                        <div id="category-list-container" class="space-y-1.5 min-h-[148px]">
                            @forelse($categories as $cat)
                                <div class="flex items-center justify-between text-sm text-[#1F2937] hover:bg-slate-100/70 p-2 rounded-xl transition category-item" data-id="{{ $cat->id }}" data-name="{{ strtolower($cat->name) }}">
                                    <label class="flex items-center space-x-3 cursor-pointer flex-1">
                                        <input type="checkbox" name="categories[]" value="{{ $cat->id }}" 
                                            {{ (is_array(old('categories')) && in_array($cat->id, old('categories'))) ? 'checked' : '' }}
                                            class="category-checkbox rounded border-slate-300 text-[#2D5A27] focus:ring-[#2D5A27]">
                                        <span class="category-name text-xs sm:text-sm font-medium">{{ $cat->name }}</span>
                                    </label>
                                    <!-- Tombol Hapus Kategori -->
                                    <button type="button" onclick="deleteCategory({{ $cat->id }}, '{{ $cat->name }}')" class="text-slate-400 hover:text-red-600 p-1.5 transition rounded-lg hover:bg-red-50 cursor-pointer" title="Hapus Kategori">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <p id="no-category-text" class="text-xs text-slate-500 text-center py-6">Belum ada kategori tersedia.</p>
                            @endforelse
                        </div>

                        <!-- Bar Navigasi Pagination Kategori -->
                        <div id="category-pagination" class="flex items-center justify-between pt-2.5 border-t border-slate-200/80 text-xs text-slate-500">
                            <span id="category-page-info" class="text-[11px] font-medium text-slate-500">Hal. 1 dari 1</span>
                            <div class="flex items-center gap-1.5">
                                <button type="button" id="cat-prev-btn" onclick="prevCategoryPage()" class="px-3 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed transition text-xs font-semibold shadow-xs cursor-pointer">
                                    ← Prev
                                </button>
                                <button type="button" id="cat-next-btn" onclick="nextCategoryPage()" class="px-3 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 disabled:opacity-30 disabled:cursor-not-allowed transition text-xs font-semibold shadow-xs cursor-pointer">
                                    Next →
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Judul Buku -->
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Judul Buku</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Masukkan judul buku" class="w-full bg-[#F4F7F6] border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-[#1F2937] focus:outline-none focus:border-[#2D5A27]">
                </div>

                <!-- Penulis & Penerbit -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Penulis</label>
                        <input type="text" name="author" value="{{ old('author') }}" required placeholder="Nama penulis" class="w-full bg-[#F4F7F6] border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-[#1F2937] focus:outline-none focus:border-[#2D5A27]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher') }}" placeholder="Nama penerbit" class="w-full bg-[#F4F7F6] border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-[#1F2937] focus:outline-none focus:border-[#2D5A27]">
                    </div>
                </div>

                <!-- Deskripsi Buku -->
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Deskripsi Buku</label>
                    <textarea name="description" rows="3" placeholder="Tuliskan deskripsi singkat mengenai buku ini..." class="w-full bg-[#F4F7F6] border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-[#1F2937] focus:outline-none focus:border-[#2D5A27]">{{ old('description') }}</textarea>
                </div>

                <!-- Harga Buku -->
                <div>
                    <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', 0) }}" min="0" required placeholder="Isi 0 jika gratis" class="w-full bg-[#F4F7F6] border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-[#1F2937] focus:outline-none focus:border-[#2D5A27]">
                    <span class="text-[11px] text-[#566170] mt-1 block">Isi dengan angka 0 jika buku bersifat gratis.</span>
                </div>

                <!-- Upload File Gambar & PDF -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-slate-100 pt-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">Gambar Sampul / Cover</label>
                        <input type="file" name="cover_image" accept="image/*" class="w-full text-xs text-[#566170] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F4F7F6] file:text-[#1F2937] hover:file:bg-[#E2ECE9]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#1F2937] uppercase mb-2">File E-Book (PDF)</label>
                        <input type="file" name="file_pdf" accept=".pdf" class="w-full text-xs text-[#566170] file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F4F7F6] file:text-[#1F2937] hover:file:bg-[#E2ECE9]">
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4 flex justify-end gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-[#566170] hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-[#2D5A27] hover:bg-[#234A1F] text-white text-xs px-6 py-2.5 rounded-xl font-semibold transition shadow-sm">
                        Simpan Buku Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script AJAX Tambah & Hapus Kategori + Search & Pagination Realtime -->
    @push('scripts')
    <script>
        let currentCategoryPage = 1;
        const CATEGORIES_PER_PAGE = 4;
        let categorySearchQuery = '';

        function toggleAddCategoryBox() {
            const box = document.getElementById('add-category-container');
            box.classList.toggle('hidden');
            if (!box.classList.contains('hidden')) {
                document.getElementById('new-category-name').focus();
            }
        }

        function getVisibleCategoryItems() {
            const allItems = Array.from(document.querySelectorAll('.category-item'));
            if (!categorySearchQuery) {
                return allItems;
            }
            return allItems.filter(item => {
                const name = (item.getAttribute('data-name') || '').toLowerCase();
                return name.includes(categorySearchQuery.toLowerCase());
            });
        }

        function renderCategoryPagination() {
            const allItems = Array.from(document.querySelectorAll('.category-item'));
            const matchedItems = getVisibleCategoryItems();
            const totalItems = matchedItems.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / CATEGORIES_PER_PAGE));

            if (currentCategoryPage > totalPages) {
                currentCategoryPage = totalPages;
            }
            if (currentCategoryPage < 1) {
                currentCategoryPage = 1;
            }

            // Sembunyikan semua item kategori
            allItems.forEach(item => {
                item.style.display = 'none';
            });

            // Tampilkan hanya item yang masuk dalam halaman saat ini
            const startIndex = (currentCategoryPage - 1) * CATEGORIES_PER_PAGE;
            const endIndex = startIndex + CATEGORIES_PER_PAGE;
            const pageItems = matchedItems.slice(startIndex, endIndex);

            pageItems.forEach(item => {
                item.style.display = 'flex';
            });

            // Handle pesan jika pencarian tidak menemukan hasil
            let emptySearchMsg = document.getElementById('category-search-empty');
            const listContainer = document.getElementById('category-list-container');
            if (totalItems === 0 && allItems.length > 0) {
                if (!emptySearchMsg) {
                    emptySearchMsg = document.createElement('p');
                    emptySearchMsg.id = 'category-search-empty';
                    emptySearchMsg.className = 'text-xs text-slate-400 text-center py-6';
                    listContainer.appendChild(emptySearchMsg);
                }
                emptySearchMsg.textContent = `Tidak ada kategori yang cocok dengan "${categorySearchQuery}".`;
                emptySearchMsg.style.display = 'block';
            } else if (emptySearchMsg) {
                emptySearchMsg.style.display = 'none';
            }

            // Update info halaman & status tombol prev/next
            const pageInfo = document.getElementById('category-page-info');
            const prevBtn = document.getElementById('cat-prev-btn');
            const nextBtn = document.getElementById('cat-next-btn');
            const paginationBox = document.getElementById('category-pagination');

            if (pageInfo) {
                pageInfo.textContent = `Hal. ${currentCategoryPage} dari ${totalPages} (${totalItems} kategori)`;
            }
            if (prevBtn) {
                prevBtn.disabled = (currentCategoryPage <= 1);
            }
            if (nextBtn) {
                nextBtn.disabled = (currentCategoryPage >= totalPages);
            }
            if (paginationBox) {
                paginationBox.style.display = (allItems.length > 0) ? 'flex' : 'none';
            }

            updateSelectedCounter();
        }

        function prevCategoryPage() {
            if (currentCategoryPage > 1) {
                currentCategoryPage--;
                renderCategoryPagination();
            }
        }

        function nextCategoryPage() {
            const matchedItems = getVisibleCategoryItems();
            const totalPages = Math.ceil(matchedItems.length / CATEGORIES_PER_PAGE);
            if (currentCategoryPage < totalPages) {
                currentCategoryPage++;
                renderCategoryPagination();
            }
        }

        function handleCategorySearch(val) {
            categorySearchQuery = val.trim();
            const clearBtn = document.getElementById('category-search-clear');
            if (clearBtn) {
                clearBtn.classList.toggle('hidden', categorySearchQuery === '');
            }
            currentCategoryPage = 1;
            renderCategoryPagination();
        }

        function clearCategorySearch() {
            const searchInput = document.getElementById('category-search-input');
            if (searchInput) {
                searchInput.value = '';
            }
            handleCategorySearch('');
        }

        function updateSelectedCounter() {
            const checked = document.querySelectorAll('.category-item input[type="checkbox"]:checked');
            const counter = document.getElementById('selected-category-counter');
            if (counter) {
                if (checked.length > 0) {
                    counter.textContent = `${checked.length} dipilih`;
                    counter.classList.remove('hidden');
                } else {
                    counter.classList.add('hidden');
                }
            }
        }

        function storeNewCategory() {
            const nameInput = document.getElementById('new-category-name');
            const errorEl = document.getElementById('category-error');
            const categoryName = nameInput.value.trim();

            if (!categoryName) {
                errorEl.textContent = 'Nama kategori tidak boleh kosong.';
                errorEl.classList.remove('hidden');
                return;
            }

            fetch("{{ route('admin.categories.store.ajax') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ name: categoryName })
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal menambah kategori.');
                return data;
            })
            .then(data => {
                if (data.success) {
                    nameInput.value = '';
                    errorEl.classList.add('hidden');
                    toggleAddCategoryBox();

                    const noCatText = document.getElementById('no-category-text');
                    if (noCatText) noCatText.remove();

                    const listContainer = document.getElementById('category-list-container');
                    const newDiv = document.createElement('div');
                    newDiv.className = 'flex items-center justify-between text-sm text-[#1F2937] hover:bg-slate-100/70 p-2 rounded-xl transition category-item';
                    newDiv.setAttribute('data-id', data.category.id);
                    newDiv.setAttribute('data-name', data.category.name.toLowerCase());
                    newDiv.innerHTML = `
                        <label class="flex items-center space-x-3 cursor-pointer flex-1">
                            <input type="checkbox" name="categories[]" value="${data.category.id}" checked class="rounded border-slate-300 text-[#2D5A27] focus:ring-[#2D5A27]">
                            <span class="text-xs sm:text-sm font-medium">${data.category.name}</span>
                        </label>
                        <button type="button" onclick="deleteCategory(${data.category.id}, '${data.category.name}')" class="text-slate-400 hover:text-red-600 p-1.5 transition rounded-lg hover:bg-red-50 cursor-pointer" title="Hapus Kategori">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    `;
                    listContainer.appendChild(newDiv);

                    // Bersihkan search dan arahkan ke halaman baru
                    clearCategorySearch();
                    const totalItems = document.querySelectorAll('.category-item').length;
                    currentCategoryPage = Math.ceil(totalItems / CATEGORIES_PER_PAGE);
                    renderCategoryPagination();
                }
            })
            .catch(err => {
                errorEl.textContent = err.message;
                errorEl.classList.remove('hidden');
            });
        }

        function deleteCategory(catId, catName) {
            rpConfirm('Yakin ingin menghapus kategori "' + catName + '"?', function() {
                fetch(`/admin/categories/${catId}/ajax`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Gagal menghapus kategori.');
                    return data;
                })
                .then(data => {
                    if (data.success) {
                        const item = document.querySelector(`.category-item[data-id="${catId}"]`);
                        if (item) item.remove();
                        renderCategoryPagination();
                    }
                })
                .catch(err => {
                    rpAlert(err.message || 'Terjadi kesalahan saat menghapus kategori.', 'error');
                });
            }, {title: 'Hapus Kategori', danger: true});
        }

        document.addEventListener('DOMContentLoaded', function() {
            renderCategoryPagination();
            document.addEventListener('change', function(e) {
                if (e.target && e.target.matches('.category-item input[type="checkbox"]')) {
                    updateSelectedCounter();
                }
            });
        });
    </script>
@endpush
@endsection