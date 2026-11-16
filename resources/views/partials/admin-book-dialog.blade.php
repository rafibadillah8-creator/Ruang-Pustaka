{{-- resources/views/partials/admin-book-dialog.blade.php --}}
{{-- Pop-up satu form untuk "Tambah buku" dan "Edit buku" (halaman Kelola Buku).
     Pemicu:  <button type="button" data-bk-create>
              <button type="button" data-bk-edit data-book="{json}">
     Pasang dengan: @include('partials.admin-book-dialog') --}}
@include('partials.admin-dialog')

@php
    $bkCats    = $categories ?? \App\Models\Category::all();
    $bkMode    = old('_modal');
    $bkReopen  = in_array($bkMode, ['create-book', 'edit-book'], true) && $errors->any();
    $bkOldCats = array_map('intval', (array) old('categories', []));
@endphp

@push('styles')
<style>
    .bk-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 6px }
    .bk-count { margin-left: 8px; padding: 2px 8px; border-radius: 999px; background: var(--rp-surface2, #E2ECE9); color: var(--rp-link, #2D5A27); font-size: 11px; font-weight: 700 }
    .bk-count[hidden] { display: none }
    .bk-link { padding: 0; border: 0; background: none; color: var(--rp-link, #2D5A27); font: inherit; font-size: 13px; font-weight: 700; cursor: pointer }
    .bk-link:hover { text-decoration: underline }
    .bk-addbox { display: flex; gap: 8px; margin-bottom: 8px }
    .bk-addbox[hidden] { display: none }
    .bk-addbox .ad-in { flex: 1 }
    .bk-adderr { margin: 0 0 8px; font-size: 12px; color: #B91C1C }
    html[data-theme="dark"] .bk-adderr { color: #FCA5A5 }
    .bk-adderr[hidden] { display: none }
    .bk-cats { display: grid; gap: 10px; padding: 12px; border: 1px solid var(--rp-line, #D5E1DC); border-radius: 16px; background: var(--rp-bg, #F4F7F6) }
    .bk-cats .ad-in { background: var(--rp-surface, #fff) }
    .bk-list { display: grid; gap: 4px; min-height: 148px; align-content: start }
    .bk-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 6px 8px; border-radius: 10px }
    .bk-item[hidden] { display: none }
    .bk-item:hover { background: var(--rp-surface2, #E2ECE9) }
    .bk-item label { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 0; font-size: 14px; cursor: pointer }
    .bk-item input { width: 16px; height: 16px; flex: none; accent-color: #2D5A27 }
    .bk-item span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap }
    .bk-del { flex: none; padding: 6px; border: 0; border-radius: 8px; background: none; color: var(--rp-soft, #4B5563); line-height: 0; cursor: pointer }
    .bk-del:hover { color: #DC2626; background: rgba(220, 38, 38, .1) }
    .bk-empty { margin: 0; padding: 28px 0; text-align: center; font-size: 13px; color: var(--rp-soft, #4B5563) }
    .bk-empty[hidden] { display: none }
    .bk-pager { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 10px; border-top: 1px solid var(--rp-line, #D5E1DC); font-size: 12px; color: var(--rp-soft, #4B5563) }
    .bk-pager[hidden] { display: none }
    .bk-pager > div { display: flex; gap: 6px }
    .bk-pager .ad-btn { padding: 6px 12px; font-size: 12px }
    .bk-pager .ad-btn[disabled] { opacity: .4; cursor: not-allowed }
</style>
@endpush

<dialog class="ad-dlg" id="bk-dlg" aria-labelledby="bk-title">
    <form class="ad-form" id="bk-form" method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="PUT" id="bk-method" disabled>
        <input type="hidden" name="_modal" value="create-book" id="bk-modal">
        <input type="hidden" name="_book_id" value="" id="bk-id">

        <div class="ad-head">
            <div>
                <h2 class="ad-title" id="bk-title">Tambah e-book baru</h2>
                <p class="ad-sub" id="bk-sub">Isi data buku, lalu simpan ke katalog.</p>
            </div>
            <button type="button" class="ad-x" data-ad-close aria-label="Tutup">&times;</button>
        </div>

        <div class="ad-body">
            @if ($bkReopen)
                <div class="ad-err" role="alert">
                    <strong>Buku belum bisa disimpan.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Kategori --}}
            <div class="ad-field">
                <div class="bk-head">
                    <span class="ad-lbl" style="margin:0">Kategori<span class="bk-count" id="bk-count" hidden></span></span>
                    <button type="button" class="bk-link" id="bk-add-toggle">+ Kategori baru</button>
                </div>

                <div class="bk-addbox" id="bk-addbox" hidden>
                    <input type="text" class="ad-in" id="bk-newname" placeholder="Nama kategori baru" maxlength="60" aria-label="Nama kategori baru">
                    <button type="button" class="ad-btn" id="bk-newsave">Simpan</button>
                </div>
                <p class="bk-adderr" id="bk-adderr" role="alert" hidden></p>

                <div class="bk-cats">
                    <input type="search" class="ad-in" id="bk-search" placeholder="Cari kategori" autocomplete="off" aria-label="Cari kategori">

                    <div class="bk-list" id="bk-list">
                        @foreach ($bkCats as $cat)
                            <div class="bk-item" data-id="{{ $cat->id }}" data-name="{{ mb_strtolower($cat->name) }}">
                                <label>
                                    <input type="checkbox" name="categories[]" value="{{ $cat->id }}" {{ in_array((int) $cat->id, $bkOldCats, true) ? 'checked' : '' }}>
                                    <span>{{ $cat->name }}</span>
                                </label>
                                <button type="button" class="bk-del" data-del="{{ $cat->id }}" data-name="{{ $cat->name }}" aria-label="Hapus kategori {{ $cat->name }}">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        @endforeach
                        <p class="bk-empty" id="bk-empty" hidden>Belum ada kategori.</p>
                    </div>

                    <div class="bk-pager" id="bk-pager">
                        <span id="bk-pageinfo"></span>
                        <div>
                            <button type="button" class="ad-btn ad-btn--ghost" id="bk-prev">Sebelumnya</button>
                            <button type="button" class="ad-btn ad-btn--ghost" id="bk-next">Berikutnya</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ad-field">
                <label class="ad-lbl" for="bk-f-title">Judul buku</label>
                <input class="ad-in" id="bk-f-title" type="text" name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Masukkan judul buku">
            </div>

            <div class="ad-row ad-row--2">
                <div class="ad-field">
                    <label class="ad-lbl" for="bk-f-author">Penulis</label>
                    <input class="ad-in" id="bk-f-author" type="text" name="author" value="{{ old('author') }}" required maxlength="255" placeholder="Nama penulis">
                </div>
                <div class="ad-field">
                    <label class="ad-lbl" for="bk-f-publisher">Penerbit</label>
                    <input class="ad-in" id="bk-f-publisher" type="text" name="publisher" value="{{ old('publisher') }}" maxlength="255" placeholder="Nama penerbit">
                </div>
            </div>

            <div class="ad-field">
                <label class="ad-lbl" for="bk-f-desc">Deskripsi</label>
                <textarea class="ad-in" id="bk-f-desc" name="description" rows="3" placeholder="Tuliskan deskripsi singkat tentang buku ini">{{ old('description') }}</textarea>
            </div>

            <div class="ad-field">
                <label class="ad-lbl" for="bk-f-price">Harga (Rp)</label>
                <input class="ad-in" id="bk-f-price" type="number" name="price" value="{{ old('price', 0) }}" min="0" required placeholder="0">
                <p class="ad-hint">Isi 0 kalau buku ini gratis.</p>
            </div>

            <div class="ad-row ad-row--2">
                <div class="ad-field">
                    <label class="ad-lbl" for="bk-f-cover">Sampul buku</label>
                    <input class="ad-in" id="bk-f-cover" type="file" name="cover_image" accept="image/*">
                </div>
                <div class="ad-field">
                    <label class="ad-lbl" for="bk-f-pdf">File e-book (PDF)</label>
                    <input class="ad-in" id="bk-f-pdf" type="file" name="file_pdf" accept=".pdf">
                </div>
            </div>
            <p class="ad-hint" id="bk-filehint" style="margin-top:-8px" hidden>Biarkan kosong kalau sampul dan PDF tidak ingin diganti.</p>
        </div>

        <div class="ad-foot">
            <button type="button" class="ad-btn ad-btn--ghost" data-ad-close>Batal</button>
            <button type="submit" class="ad-btn" id="bk-submit">Simpan buku</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
    (function () {
        var dlg = document.getElementById('bk-dlg');
        if (!dlg) return;
        var form = document.getElementById('bk-form');
        var $ = function (id) { return document.getElementById(id); };

        var STORE_URL   = @json(route('admin.books.store'));
        var UPDATE_URL  = @json(route('admin.books.update', ['id' => '__ID__']));
        var CAT_ADD_URL = @json(route('admin.categories.store.ajax'));
        var CAT_DEL_URL = @json(route('admin.categories.destroy.ajax', ['id' => '__ID__']));
        var REOPEN      = @json($bkReopen ? ['mode' => $bkMode === 'edit-book' ? 'edit' : 'create', 'id' => old('_book_id')] : null);

        var PER = 4;      // kategori per halaman
        var MAX = 4;      // batas kategori saat edit (sama seperti form edit yang lama)
        var mode = 'create', page = 1, query = '';
        var TRASH = '<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>';

        /* Pakai alert/confirm bawaan browser: aman dipakai di dalam pop-up */
        function say(msg) { window.alert(msg); }
        function ask(msg, ok) { if (window.confirm(msg)) ok(); }
        function csrf() { return form.querySelector('input[name="_token"]').value; }

        /* ---------- Daftar kategori: cari + halaman ---------- */
        function items() { return [].slice.call(dlg.querySelectorAll('.bk-item')); }
        function checkedCount() { return dlg.querySelectorAll('.bk-item input:checked').length; }
        function matched() {
            var q = query.toLowerCase();
            return items().filter(function (i) { return !q || i.dataset.name.indexOf(q) > -1; });
        }
        function updateCount() {
            var n = checkedCount();
            var c = $('bk-count');
            c.hidden = n === 0;
            c.textContent = (mode === 'edit' ? n + '/' + MAX : n) + ' dipilih';
        }
        function render() {
            var all = items(), hit = matched();
            var pages = Math.max(1, Math.ceil(hit.length / PER));
            page = Math.min(Math.max(page, 1), pages);
            all.forEach(function (i) { i.hidden = true; });
            hit.slice((page - 1) * PER, page * PER).forEach(function (i) { i.hidden = false; });
            $('bk-empty').hidden = hit.length > 0;
            $('bk-empty').textContent = all.length ? 'Tidak ada kategori yang cocok.' : 'Belum ada kategori.';
            $('bk-pageinfo').textContent = 'Halaman ' + page + ' dari ' + pages + ' (' + hit.length + ' kategori)';
            $('bk-prev').disabled = page <= 1;
            $('bk-next').disabled = page >= pages;
            $('bk-pager').hidden = all.length === 0;
            updateCount();
        }
        $('bk-search').addEventListener('input', function () { query = this.value.trim(); page = 1; render(); });
        $('bk-prev').addEventListener('click', function () { page--; render(); });
        $('bk-next').addEventListener('click', function () { page++; render(); });

        dlg.addEventListener('change', function (e) {
            if (!e.target.matches('.bk-item input')) return;
            if (mode === 'edit' && checkedCount() > MAX) {
                e.target.checked = false;
                say('Maksimal kategori yang dapat dipilih adalah ' + MAX + '.');
            }
            updateCount();
        });

        /* Enter di kolom cari / kategori baru tidak boleh mengirim form */
        dlg.addEventListener('keydown', function (e) {
            if (e.key !== 'Enter') return;
            if (e.target.id === 'bk-newname') { e.preventDefault(); saveCategory(); }
            else if (e.target.id === 'bk-search') { e.preventDefault(); }
        });

        /* ---------- Tambah & hapus kategori (AJAX) ---------- */
        function showAddErr(msg) { var e = $('bk-adderr'); e.textContent = msg || ''; e.hidden = !msg; }
        $('bk-add-toggle').addEventListener('click', function () {
            var box = $('bk-addbox');
            box.hidden = !box.hidden;
            if (!box.hidden) $('bk-newname').focus();
        });
        $('bk-newsave').addEventListener('click', saveCategory);

        function buildItem(cat) {
            var div = document.createElement('div');
            div.className = 'bk-item';
            div.dataset.id = cat.id;
            div.dataset.name = String(cat.name).toLowerCase();
            var label = document.createElement('label');
            var input = document.createElement('input');
            input.type = 'checkbox'; input.name = 'categories[]'; input.value = cat.id;
            var span = document.createElement('span');
            span.textContent = cat.name;
            label.appendChild(input); label.appendChild(span);
            var del = document.createElement('button');
            del.type = 'button'; del.className = 'bk-del';
            del.dataset.del = cat.id; del.dataset.name = cat.name;
            del.setAttribute('aria-label', 'Hapus kategori ' + cat.name);
            del.innerHTML = TRASH;
            div.appendChild(label); div.appendChild(del);
            return div;
        }

        function saveCategory() {
            var name = $('bk-newname').value.trim();
            if (!name) { showAddErr('Nama kategori tidak boleh kosong.'); return; }
            showAddErr('');
            fetch(CAT_ADD_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
                body: JSON.stringify({ name: name })
            })
            .then(function (res) {
                return res.json().then(function (data) {
                    if (!res.ok) throw new Error(data.message || 'Gagal menambah kategori.');
                    return data;
                });
            })
            .then(function (data) {
                if (!data.success) return;
                $('bk-newname').value = '';
                $('bk-addbox').hidden = true;
                var item = buildItem(data.category);
                $('bk-list').insertBefore(item, $('bk-empty'));
                var box = item.querySelector('input');
                box.checked = true;
                if (mode === 'edit' && checkedCount() > MAX) {
                    box.checked = false;
                    say('Kategori baru dibuat, tapi tidak dipilih karena batas ' + MAX + ' kategori sudah penuh.');
                }
                $('bk-search').value = ''; query = '';
                page = Math.ceil(items().length / PER);
                render();
            })
            .catch(function (err) { showAddErr(err.message); });
        }

        dlg.addEventListener('click', function (e) {
            var del = e.target.closest('.bk-del');
            if (!del) return;
            ask('Yakin ingin menghapus kategori "' + del.dataset.name + '"?', function () {
                fetch(CAT_DEL_URL.replace('__ID__', del.dataset.del), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() }
                })
                .then(function (res) {
                    return res.json().then(function (data) {
                        if (!res.ok) throw new Error(data.message || 'Gagal menghapus kategori.');
                        return data;
                    });
                })
                .then(function (data) {
                    if (!data.success) return;
                    var it = del.closest('.bk-item');
                    if (it) it.remove();
                    render();
                })
                .catch(function (err) { say(err.message || 'Terjadi kesalahan saat menghapus kategori.'); });
            });
        });

        /* ---------- Mode tambah / edit ---------- */
        function setMode(m, id) {
            mode = m;
            var edit = m === 'edit';
            form.action = edit ? UPDATE_URL.replace('__ID__', id) : STORE_URL;
            $('bk-method').disabled = !edit;
            $('bk-modal').value = edit ? 'edit-book' : 'create-book';
            $('bk-id').value = edit ? id : '';
            $('bk-title').textContent = edit ? 'Edit buku' : 'Tambah e-book baru';
            $('bk-sub').textContent = edit ? 'Perbarui data buku ini.' : 'Isi data buku, lalu simpan ke katalog.';
            $('bk-submit').textContent = edit ? 'Simpan perubahan' : 'Simpan buku';
            $('bk-filehint').hidden = !edit;
        }

        function fill(d) {
            d = d || {};
            $('bk-f-title').value = d.title || '';
            $('bk-f-author').value = d.author || '';
            $('bk-f-publisher').value = d.publisher || '';
            $('bk-f-desc').value = d.description || '';
            $('bk-f-price').value = d.price != null ? d.price : 0;
            $('bk-f-cover').value = '';
            $('bk-f-pdf').value = '';
            var sel = (d.cats || []).map(String);
            items().forEach(function (i) { i.querySelector('input').checked = sel.indexOf(i.dataset.id) > -1; });
            $('bk-search').value = ''; query = ''; page = 1;
            showAddErr(''); $('bk-newname').value = ''; $('bk-addbox').hidden = true;
            var err = dlg.querySelector('.ad-err');
            if (err) err.remove();
        }

        function openBook(m, data) {
            setMode(m, data && data.id);
            fill(data);
            render();
            adOpen('bk-dlg');
            $('bk-f-title').focus();
        }

        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-bk-create]')) { e.preventDefault(); openBook('create'); return; }
            var ed = e.target.closest('[data-bk-edit]');
            if (ed) {
                e.preventDefault();
                var d;
                try { d = JSON.parse(ed.dataset.book); } catch (x) { return; }
                openBook('edit', d);
            }
        });

        /* ---------- Kirim: cegah klik ganda ---------- */
        function resetBusy() {
            delete form.dataset.busy;
            var b = $('bk-submit');
            b.disabled = false;
            b.textContent = mode === 'edit' ? 'Simpan perubahan' : 'Simpan buku';
        }
        form.addEventListener('submit', function (e) {
            if (form.dataset.busy) { e.preventDefault(); return; }
            form.dataset.busy = '1';
            setTimeout(function () { var b = $('bk-submit'); b.disabled = true; b.textContent = 'Menyimpan…'; }, 0);
        });
        window.addEventListener('pageshow', function (e) { if (e.persisted) resetBusy(); });

        /* ---------- Buka lagi otomatis kalau validasi gagal (isian lama dipertahankan server) ---------- */
        if (REOPEN) {
            setMode(REOPEN.mode, REOPEN.id);
            render();
            adOpen('bk-dlg');
        } else {
            render();
        }
    })();
</script>
@endpush