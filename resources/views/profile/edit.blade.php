@extends('layouts.rp')

@section('title', 'Profil Saya - Ruang Pustaka')

@php
    $tabAktif = session('tab', old('_tab', 'ulasan'));
    $fotoUrl  = $fotoUrl ?? null; // dari controller (foto disimpan di database)
    $inputCls = 'w-full border border-stone-300 focus:border-gold-500 focus:ring-1 focus:ring-gold-400 rounded-xl px-4 py-2.5 text-sm outline-none transition';

    // Riwayat pembelian: pesanan Midtrans milik user yang sudah lunas
    $purchases = \App\Models\PaymentOrder::with('book')
        ->where('user_id', $user->id)
        ->where('status', 'paid')
        ->latest()
        ->get();
@endphp

@push('styles')
<style>
    /* Gaya halaman ini sengaja ditulis sendiri (prefix pf-) agar layout, tab, tombol, dan cropper
       tetap jalan walau CSS Tailwind belum di-build ulang. */
    .pf-wrap{max-width:64rem;margin:0 auto;padding:1rem 1rem 6rem}
    .pf-card{border-radius:1rem;overflow:hidden}
    .pf-banner{height:11rem;position:relative;overflow:hidden;
        background:linear-gradient(120deg,#16301c,#2f5a27 60%,#244a3a)}
    .pf-banner::before{content:"";position:absolute;left:-3rem;bottom:-5rem;width:14rem;height:14rem;border-radius:50%;background:rgba(143,209,138,.28)}
    .pf-banner::after{content:"";position:absolute;right:2rem;bottom:-7rem;width:17rem;height:17rem;border-radius:50%;background:rgba(255,255,255,.08)}
    .pf-head{display:flex;flex-wrap:wrap;align-items:flex-end;gap:.75rem 1.5rem;padding:0 1.5rem 1.25rem}
    .pf-ring{margin-top:-3.5rem;padding:4px;border-radius:50%;flex:none}
    .pf-avatar{position:relative;display:block;width:7rem;height:7rem;border-radius:50%;overflow:hidden;border:0;padding:0;cursor:pointer;
        background:#2f5a27;color:#fff;font:700 2.5rem Fraunces,Georgia,serif;
        transition:transform .12s ease,filter .15s;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
    .pf-avatar:hover{filter:brightness(1.08)}
    .pf-avatar:active{transform:scale(.96)}
    .pf-avatar img{width:100%;height:100%;object-fit:cover;display:block}
    .pf-avatar .pf-ini{display:flex;width:100%;height:100%;align-items:center;justify-content:center}
    .pf-avatar .pf-cam{position:absolute;left:0;right:0;bottom:0;padding:.35rem 0;background:rgba(0,0,0,.58);font:600 .7rem system-ui,sans-serif;text-align:center}
    .pf-who{flex:1;min-width:12rem;padding-top:.75rem}
    .pf-who h1{margin:0}
    .pf-muted{opacity:.65}
    .pf-tabs{display:flex;gap:.25rem;padding:0 1rem;border-top:1px solid rgba(128,128,128,.25);overflow-x:auto}
    .pf-tab{appearance:none;background:none;border:0;border-bottom:3px solid transparent;margin:0;padding:.95rem 1rem;
        font:600 .9rem inherit;font-family:inherit;color:inherit;opacity:.65;cursor:pointer;white-space:nowrap;
        transition:opacity .15s,border-color .15s,color .15s,transform .1s;touch-action:manipulation;-webkit-tap-highlight-color:transparent}
    .pf-tab:hover{opacity:1}
    .pf-tab:active{transform:scale(.95)}
    .pf-tab[aria-selected="true"]{opacity:1;color:#4f9e45;border-bottom-color:#4f9e45}
    .pf-grid{display:grid;gap:1.25rem;margin-top:1.25rem}
    @media(min-width:768px){.pf-grid{grid-template-columns:17rem minmax(0,1fr)}}
    .pf-panel[hidden]{display:none}
    .pf-pad{padding:1.5rem}
    .pf-title{font-family:Fraunces,Georgia,serif;font-weight:700;font-size:1.2rem;margin:0 0 1rem}
    .pf-dl>div{display:flex;justify-content:space-between;gap:.75rem;padding:.7rem 0;border-bottom:1px solid rgba(128,128,128,.25);font-size:.875rem}
    .pf-dl>div:last-child{border-bottom:0}
    .pf-dl dt{opacity:.65}.pf-dl dd{margin:0;font-weight:600;text-align:right;word-break:break-all}
    .pf-field{margin-bottom:1.1rem}
    .pf-field label{display:block;font-size:.875rem;font-weight:600;margin-bottom:.35rem}
    .pf-field small{display:block;margin-top:.25rem;font-size:.75rem;opacity:.65}
    .pf-two{display:grid;gap:1.1rem}
    @media(min-width:640px){.pf-two{grid-template-columns:1fr 1fr}}
    .pf-err{min-height:1.25rem;margin:.75rem 0 0;font-size:.85rem;font-weight:600;color:#d64545}
    .pf-rev{display:flex;gap:1rem;padding:1rem 0;border-bottom:1px solid rgba(128,128,128,.25)}
    .pf-rev:last-child{border-bottom:0}
    .pf-cover{position:relative;overflow:hidden;width:3rem;height:4rem;flex:none;border-radius:.4rem;display:flex;align-items:center;justify-content:center;
        background:linear-gradient(160deg,#3f7d37,#16301c);color:#fff;font:700 1.1rem Fraunces,Georgia,serif;
        box-shadow:0 2px 6px rgba(0,0,0,.25)}
    .pf-cover img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
    .pf-stars{color:#e0a62b;letter-spacing:2px}
    .pf-empty{text-align:center;padding:2.5rem 0;opacity:.65;font-size:.9rem}

    /* Tombol: ada efek hover, ditekan, dan loading */
    .pf-btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:.75rem 1rem;border:0;border-radius:.75rem;
        background:#2f5a27;color:#fff;font:700 .95rem inherit;font-family:inherit;cursor:pointer;
        box-shadow:0 1px 2px rgba(0,0,0,.2);
        transition:transform .12s ease,box-shadow .12s ease,background .15s,opacity .15s;
        touch-action:manipulation;-webkit-tap-highlight-color:transparent;user-select:none}
    .pf-btn:hover{background:#3a6f31;box-shadow:0 4px 12px rgba(47,90,39,.35)}
    .pf-btn:active{transform:scale(.97);box-shadow:inset 0 2px 6px rgba(0,0,0,.35)}
    .pf-btn[disabled]{opacity:.75;cursor:progress;transform:none}
    .pf-ghost{background:transparent;color:inherit;border:1px solid rgba(128,128,128,.45);box-shadow:none}
    .pf-ghost:hover{background:rgba(128,128,128,.12);box-shadow:none}
    .pf-btn:focus-visible,.pf-tab:focus-visible,.pf-avatar:focus-visible{outline:3px solid #8fd18a;outline-offset:2px}
    .pf-spin{width:1rem;height:1rem;border-radius:50%;border:2px solid rgba(255,255,255,.4);border-top-color:#fff;animation:pfspin .7s linear infinite}
    @keyframes pfspin{to{transform:rotate(360deg)}}

    /* Cropper foto */
    .pf-modal{position:fixed;inset:0;z-index:100;display:flex;align-items:center;justify-content:center;padding:1rem;background:rgba(0,0,0,.6)}
    .pf-modal[hidden]{display:none}
    .pf-dialog{width:min(100%,24rem);max-height:100%;overflow:auto;border-radius:1rem;padding:1.25rem}
    .pf-stage{position:relative;width:100%;aspect-ratio:1/1;overflow:hidden;background:#111;border-radius:.75rem;cursor:grab;touch-action:none;user-select:none}
    .pf-stage.drag{cursor:grabbing}
    .pf-stage img{position:absolute;left:0;top:0;max-width:none;transform-origin:0 0;pointer-events:none;-webkit-user-drag:none}
    .pf-stage::after{content:"";position:absolute;inset:0;border-radius:50%;border:2px solid rgba(255,255,255,.9);box-shadow:0 0 0 999px rgba(0,0,0,.55);pointer-events:none}
    .pf-zoom{display:flex;align-items:center;gap:.75rem;margin:1rem 0;font-size:.8rem}
    .pf-zoom input{flex:1;accent-color:#4f9e45}
    .pf-actions{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}
    @media(prefers-reduced-motion:reduce){.pf-btn,.pf-tab,.pf-avatar{transition:none}.pf-spin{animation-duration:1.6s}}
</style>
@endpush

@section('content')
<div class="pf-wrap">

    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-3 mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-5">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header: banner + avatar + tab -->
    <section class="pf-card bg-white border border-stone-200 shadow-sm">
        <div class="pf-banner"></div>

        <div class="pf-head">
            <form id="form-foto" method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" class="pf-ring bg-white">
                @csrf
                @method('PUT')
                <input type="hidden" name="_tab" value="ulasan">
                <input id="foto" type="file" name="foto" accept="image/*" hidden>
                <button type="button" id="btn-foto" class="pf-avatar" aria-label="Ganti foto profil">
                    @if ($fotoUrl)
                        <img id="foto-preview" src="{{ $fotoUrl }}" alt="Foto profil {{ $user->name }}">
                    @else
                        <span class="pf-ini" id="foto-inisial">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    @endif
                    <span class="pf-cam">Ganti foto</span>
                </button>
            </form>

            <div class="pf-who">
                <h1 class="text-2xl sm:text-3xl font-bold font-serif text-wine-900">{{ $user->name }}</h1>
                <p class="pf-muted text-sm">
                    @if ($user->username) {{ '@' . $user->username }} · @endif
                    Bergabung {{ $user->created_at->translatedFormat('M Y') }}
                </p>
            </div>

            <div style="text-align:center;padding-top:.75rem">
                <p class="text-xl font-bold">{{ $reviews->count() }}</p>
                <p class="pf-muted" style="font-size:.75rem">Ulasan</p>
            </div>
        </div>

        <div class="pf-tabs" role="tablist">
            @foreach (['ulasan' => 'Riwayat Ulasan', 'pembelian' => 'Riwayat Pembelian', 'profil' => 'Edit Profil', 'password' => 'Ganti Password'] as $id => $label)
                <button type="button" role="tab" class="pf-tab" data-tab="{{ $id }}" aria-selected="{{ $tabAktif === $id ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>
    </section>

    <div class="pf-grid">
        <!-- Sidebar -->
        <aside class="pf-card pf-pad bg-white border border-stone-200 shadow-sm" style="height:fit-content">
            <h2 class="pf-title">Tentang akun</h2>
            <dl class="pf-dl" style="margin:0">
                <div><dt>Nama</dt><dd>{{ $user->name }}</dd></div>
                <div><dt>Panggilan</dt><dd>{{ $user->panggilan ?: '-' }}</dd></div>
                <div><dt>Username</dt><dd>{{ $user->username ? '@' . $user->username : '-' }}</dd></div>
                <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
            </dl>
        </aside>

        <section class="pf-card pf-pad bg-white border border-stone-200 shadow-sm">

            <!-- Riwayat ulasan -->
            <div class="pf-panel" data-panel="ulasan">
                <h2 class="pf-title">Riwayat ulasan ebook</h2>
                @forelse ($reviews as $r)
                    @php
                        $bk        = $r->book;
                        $bkTitle   = $bk->title ?? 'Buku tidak tersedia';
                        // cover_url (accessor Book) menangani cover di database, link luar, dan file lama di storage
                        $bkHasCover = $bk && $bk->cover_image && $bk->cover_image !== 'default_cover.jpg';
                    @endphp
                    <article class="pf-rev">
                        <div class="pf-cover">
                            <span aria-hidden="true">{{ mb_strtoupper(mb_substr($bkTitle, 0, 1)) }}</span>
                            @if ($bkHasCover)
                                <img src="{{ $bk->cover_url }}" alt="Sampul {{ $bkTitle }}" loading="lazy" onerror="this.remove()">
                            @endif
                        </div>
                        <div style="min-width:0">
                            <h3 style="margin:0;font-weight:600">{{ $bkTitle }}</h3>
                            <p class="pf-muted" style="margin:.15rem 0;font-size:.75rem">
                                <span class="pf-stars" aria-label="Rating {{ $r->rating }} dari 5">{{ str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating) }}</span>
                                · {{ $r->created_at->translatedFormat('j M Y') }}
                            </p>
                            <p style="margin:.4rem 0 0;font-size:.875rem">{{ $r->comment }}</p>
                        </div>
                    </article>
                @empty
                    <p class="pf-empty">Belum ada ulasan. Baca ebook lalu tulis ulasan pertamamu.</p>
                @endforelse
            </div>

            <!-- Riwayat pembelian -->
            <div class="pf-panel" data-panel="pembelian" hidden>
                <h2 class="pf-title">Riwayat pembelian</h2>
                @forelse ($purchases as $p)
                    @php
                        $bk         = $p->book;
                        $bkTitle    = $bk->title ?? 'Buku tidak tersedia';
                        $bkHasCover = $bk && $bk->cover_image && $bk->cover_image !== 'default_cover.jpg';
                        $paid       = (float) $p->price;
                        // Harga asli (harga buku saat ini) dicoret kalau dibeli dengan voucher
                        $orig       = (float) ($bk->price ?? 0);
                        $diskon     = $p->voucher_code && $orig > $paid;
                    @endphp
                    <article class="pf-rev">
                        <div class="pf-cover">
                            <span aria-hidden="true">{{ mb_strtoupper(mb_substr($bkTitle, 0, 1)) }}</span>
                            @if ($bkHasCover)
                                <img src="{{ $bk->cover_url }}" alt="Sampul {{ $bkTitle }}" loading="lazy" onerror="this.remove()">
                            @endif
                        </div>
                        <div style="min-width:0;flex:1">
                            <h3 style="margin:0;font-weight:600">{{ $bkTitle }}</h3>
                            <p class="pf-muted" style="margin:.15rem 0;font-size:.75rem">
                                {{ $p->created_at->translatedFormat('j M Y, H:i') }}
                            </p>
                            <p class="pf-muted" style="margin:.15rem 0 0;font-size:.75rem">
                                Metode: <b>{{ $p->payment_label }}</b>
                                @if ($p->voucher_code)
                                    · Voucher {{ $p->voucher_code }}
                                @endif
                            </p>
                        </div>
                        <div style="font-weight:700;white-space:nowrap;text-align:right">
                            @if ($diskon)
                                <div class="pf-muted" style="font-size:.75rem;font-weight:500;text-decoration:line-through">Rp {{ number_format($orig, 0, ',', '.') }}</div>
                            @endif
                            <div @if($paid <= 0) style="color:#4f9e45" @endif>{{ $paid > 0 ? 'Rp ' . number_format($paid, 0, ',', '.') : 'Gratis' }}</div>
                        </div>
                    </article>
                @empty
                    <p class="pf-empty">Belum ada pembelian. E-book yang kamu beli akan tercatat di sini.</p>
                @endforelse
            </div>

            <!-- Edit profil -->
            <div class="pf-panel" data-panel="profil" hidden>
                <h2 class="pf-title">Edit profil</h2>
                <form method="POST" action="{{ route('profile.update') }}" data-loading data-busy-text="Menyimpan…">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_tab" value="profil">

                    <div class="pf-field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="{{ $inputCls }}">
                    </div>
                    <div class="pf-two">
                        <div class="pf-field">
                            <label for="username">Username</label>
                            <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" maxlength="20" class="{{ $inputCls }}">
                            <small>3–20 karakter: huruf, angka, garis bawah.</small>
                        </div>
                        <div class="pf-field">
                            <label for="panggilan">Nama panggilan</label>
                            <input id="panggilan" type="text" name="panggilan" value="{{ old('panggilan', $user->panggilan) }}" maxlength="30" class="{{ $inputCls }}">
                            <small>Dipakai untuk menyapamu.</small>
                        </div>
                    </div>
                    <div class="pf-field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="{{ $inputCls }}">
                    </div>
                    <button type="submit" class="pf-btn"><span class="pf-label">Simpan perubahan</span></button>
                </form>
            </div>

            <!-- Ganti password -->
            <div class="pf-panel" data-panel="password" hidden>
                <h2 class="pf-title">Ganti password</h2>
                <form method="POST" action="{{ route('profile.password') }}" id="form-pass" data-loading data-busy-text="Memperbarui…">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_tab" value="password">

                    <div class="pf-field">
                        <label for="current_password">Password saat ini</label>
                        <input id="current_password" type="password" name="current_password" autocomplete="current-password" required class="{{ $inputCls }}">
                    </div>
                    <div class="pf-field">
                        <label for="password">Password baru</label>
                        <input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required class="{{ $inputCls }}">
                        <small>Minimal 8 karakter.</small>
                    </div>
                    <div class="pf-field">
                        <label for="password_confirmation">Ulangi password baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required class="{{ $inputCls }}">
                    </div>
                    <button type="submit" class="pf-btn"><span class="pf-label">Perbarui password</span></button>
                    <p class="pf-err" id="pass-err" role="alert"></p>
                </form>
            </div>
        </section>
    </div>
</div>

<!-- Modal atur foto -->
<div class="pf-modal" id="crop-modal" hidden role="dialog" aria-modal="true" aria-labelledby="crop-title">
    <div class="pf-dialog bg-white text-ink-900 border border-stone-200 shadow-xl">
        <h2 class="pf-title" id="crop-title" style="margin-bottom:.25rem">Atur foto profil</h2>
        <p class="pf-muted" style="margin:0 0 .9rem;font-size:.8rem">Geser untuk mengatur posisi, lalu atur zoom. Hasilnya otomatis dipotong persegi dan diperkecil.</p>
        <div class="pf-stage" id="crop-stage"><img id="crop-img" alt="" draggable="false"></div>
        <div class="pf-zoom">
            <span aria-hidden="true">−</span>
            <input type="range" id="crop-zoom" min="1" max="4" step="0.01" value="1" aria-label="Zoom">
            <span aria-hidden="true">+</span>
        </div>
        <p class="pf-err" id="crop-err" role="alert" style="margin:0 0 .75rem"></p>
        <div class="pf-actions">
            <button type="button" class="pf-btn pf-ghost" id="crop-cancel">Batal</button>
            <button type="button" class="pf-btn" id="crop-save"><span class="pf-label">Simpan foto</span></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    /* ---------- Tab ---------- */
    var tabs = document.querySelectorAll('.pf-tab');
    var panels = document.querySelectorAll('.pf-panel');
    function bukaTab(id) {
        tabs.forEach(function (t) { t.setAttribute('aria-selected', t.dataset.tab === id ? 'true' : 'false'); });
        panels.forEach(function (p) { p.hidden = p.dataset.panel !== id; });
    }
    tabs.forEach(function (t) { t.addEventListener('click', function () { bukaTab(t.dataset.tab); }); });
    bukaTab(@json($tabAktif));

    /* ---------- Tombol submit: loading + cegah klik ganda ---------- */
    function setBusy(btn, text) {
        if (!btn) return;
        var label = btn.querySelector('.pf-label');
        if (label && !btn.dataset.label) btn.dataset.label = label.textContent;
        btn.disabled = true;
        btn.setAttribute('aria-busy', 'true');
        btn.insertAdjacentHTML('afterbegin', '<span class="pf-spin" aria-hidden="true"></span>');
        if (label) label.textContent = text;
    }
    function resetBusy(btn) {
        if (!btn) return;
        btn.disabled = false;
        btn.removeAttribute('aria-busy');
        btn.querySelector('.pf-spin')?.remove();
        var label = btn.querySelector('.pf-label');
        if (label && btn.dataset.label) label.textContent = btn.dataset.label;
    }
    function cekPassword() {
        var err = document.getElementById('pass-err');
        err.textContent = '';
        if (document.getElementById('password').value !== document.getElementById('password_confirmation').value) {
            err.textContent = 'Konfirmasi password belum sama.';
            return false;
        }
        return true;
    }
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.busy) { e.preventDefault(); return; }
            if (form.id === 'form-pass' && !cekPassword()) { e.preventDefault(); return; }
            form.dataset.busy = '1';
            var btn = form.querySelector('button[type="submit"]');
            setTimeout(function () { setBusy(btn, form.dataset.busyText || 'Menyimpan…'); }, 0);
        });
    });
    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) return;
        document.querySelectorAll('form[data-loading]').forEach(function (f) {
            delete f.dataset.busy; resetBusy(f.querySelector('button[type="submit"]'));
        });
    });

    /* ---------- Foto: pilih → atur (crop + resize) → unggah ---------- */
    var input = document.getElementById('foto');
    var btnFoto = document.getElementById('btn-foto');
    var modal = document.getElementById('crop-modal');
    var stage = document.getElementById('crop-stage');
    var imgEl = document.getElementById('crop-img');
    var zoomEl = document.getElementById('crop-zoom');
    var errEl = document.getElementById('crop-err');
    var saveBtn = document.getElementById('crop-save');
    var OUT = 512;                       // ukuran hasil: 512 x 512 px
    var st = { url: null, nw: 0, nh: 0, S: 0, base: 1, zoom: 1, x: 0, y: 0 };

    function clamp(v, a, b) { return Math.min(Math.max(v, a), b); }
    function render() {
        var s = st.base * st.zoom;
        st.x = clamp(st.x, st.S - st.nw * s, 0);
        st.y = clamp(st.y, st.S - st.nh * s, 0);
        imgEl.style.transform = 'translate(' + st.x + 'px,' + st.y + 'px) scale(' + s + ')';
    }
    function setZoom(z) {
        var s0 = st.base * st.zoom;
        var cx = (st.S / 2 - st.x) / s0, cy = (st.S / 2 - st.y) / s0;
        st.zoom = clamp(z, 1, 4);
        var s1 = st.base * st.zoom;
        st.x = st.S / 2 - cx * s1; st.y = st.S / 2 - cy * s1;
        zoomEl.value = st.zoom;
        render();
    }
    function tutup() {
        modal.hidden = true;
        document.body.style.overflow = '';
        if (st.url) { URL.revokeObjectURL(st.url); st.url = null; }
        input.value = '';
        resetBusy(saveBtn);
    }
    function buka(file) {
        errEl.textContent = '';
        if (!file.type.startsWith('image/')) { alert('File harus berupa gambar (JPG, PNG, atau WebP).'); input.value = ''; return; }
        if (file.size > 10 * 1024 * 1024) { alert('Ukuran file terlalu besar (maksimal 10 MB).'); input.value = ''; return; }
        st.url = URL.createObjectURL(file);
        imgEl.onload = function () {
            st.nw = imgEl.naturalWidth; st.nh = imgEl.naturalHeight;
            imgEl.style.width = st.nw + 'px'; imgEl.style.height = st.nh + 'px';
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
            st.S = stage.clientWidth;
            st.base = st.S / Math.min(st.nw, st.nh);   // gambar selalu menutup area persegi
            st.zoom = 1; zoomEl.value = 1;
            st.x = (st.S - st.nw * st.base) / 2;
            st.y = (st.S - st.nh * st.base) / 2;
            render();
            saveBtn.focus();
        };
        imgEl.onerror = function () {
            alert('Gambar tidak bisa dibuka. Coba format JPG, PNG, atau WebP.');
            tutup();
        };
        imgEl.src = st.url;
    }

    btnFoto.addEventListener('click', function () { input.click(); });
    input.addEventListener('change', function () { if (input.files[0]) buka(input.files[0]); });

    // Geser (mouse & sentuh)
    var drag = null;
    stage.addEventListener('pointerdown', function (e) {
        drag = { x: e.clientX, y: e.clientY, ox: st.x, oy: st.y };
        stage.setPointerCapture(e.pointerId); stage.classList.add('drag');
    });
    stage.addEventListener('pointermove', function (e) {
        if (!drag) return;
        st.x = drag.ox + (e.clientX - drag.x); st.y = drag.oy + (e.clientY - drag.y); render();
    });
    ['pointerup', 'pointercancel'].forEach(function (n) {
        stage.addEventListener(n, function () { drag = null; stage.classList.remove('drag'); });
    });
    stage.addEventListener('wheel', function (e) { e.preventDefault(); setZoom(st.zoom + (e.deltaY < 0 ? 0.1 : -0.1)); }, { passive: false });
    zoomEl.addEventListener('input', function () { setZoom(parseFloat(zoomEl.value)); });

    document.getElementById('crop-cancel').addEventListener('click', tutup);
    modal.addEventListener('click', function (e) { if (e.target === modal) tutup(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) tutup(); });

    // Simpan: potong persegi, perkecil ke 512x512, lalu kirim form
    saveBtn.addEventListener('click', function () {
        if (saveBtn.disabled) return;
        setBusy(saveBtn, 'Mengunggah…');
        var s = st.base * st.zoom;
        var c = document.createElement('canvas'); c.width = c.height = OUT;
        var ctx = c.getContext('2d');
        ctx.fillStyle = '#fff'; ctx.fillRect(0, 0, OUT, OUT);
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(imgEl, -st.x / s, -st.y / s, st.S / s, st.S / s, 0, 0, OUT, OUT);
        c.toBlob(function (blob) {
            if (!blob) { errEl.textContent = 'Gagal memproses gambar. Coba foto lain.'; resetBusy(saveBtn); return; }
            var file = new File([blob], 'foto-profil.jpg', { type: 'image/jpeg' });
            var dt = new DataTransfer(); dt.items.add(file);
            input.files = dt.files;
            document.getElementById('form-foto').submit();
        }, 'image/jpeg', 0.9);
    });
})();
</script>
@endpush