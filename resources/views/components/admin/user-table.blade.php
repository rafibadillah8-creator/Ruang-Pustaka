{{-- resources/views/components/admin/user-table.blade.php --}}
{{-- Usage: <x-admin.user-table :users="$dashboard['users']" :per-page="10" /> --}}
@props(['users' => [], 'perPage' => 10])

<section id="users" aria-labelledby="users-title" class="scroll-mt-6">
    <div class="flex items-end justify-between mb-4">
        <div>
            <h2 id="users-title" class="font-serif text-xl font-bold text-[var(--ink)]">Pengguna terdaftar</h2>
            <p class="text-xs text-[var(--muted)] mt-0.5" id="ut-count">&nbsp;</p>
        </div>
    </div>

    <div class="border-t border-[var(--ink)]">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="text-[11px] uppercase tracking-[.12em] text-[var(--muted)] border-b border-[var(--line)]">
                        <th scope="col" class="py-3 pr-4 font-semibold">Nama</th>
                        <th scope="col" class="py-3 pr-4 font-semibold hidden sm:table-cell">Email</th>
                        <th scope="col" class="py-3 pr-4 font-semibold hidden md:table-cell">Bergabung</th>
                        <th scope="col" class="py-3 font-semibold text-right">Peran</th>
                    </tr>
                </thead>
                <tbody id="ut-body" class="divide-y divide-[var(--line)]"></tbody>
            </table>
        </div>

        <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-3 py-4 border-t border-[var(--line)]">
            <p class="text-xs text-[var(--muted)]" id="ut-range" aria-live="polite"></p>

            <div class="flex items-center gap-1" role="navigation" aria-label="Paginasi pengguna">
                <button type="button" id="ut-prev" class="ut-btn" aria-label="Halaman sebelumnya">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
                </button>
                <div id="ut-pages" class="flex items-center gap-1"></div>
                <button type="button" id="ut-next" class="ut-btn" aria-label="Halaman berikutnya">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .ut-btn {
        min-width: 34px; height: 34px; padding: 0 8px; display: inline-grid; place-items: center;
        border-radius: 10px; font-size: 12.5px; font-weight: 600; color: var(--ink);
        border: 1px solid transparent; transition: background-color .15s, border-color .15s, color .15s, transform .1s;
    }
    .ut-btn:hover:not(:disabled):not(.is-current) { background: var(--green-soft); }
    .ut-btn:active:not(:disabled) { transform: scale(.94); }
    .ut-btn:disabled { opacity: .35; cursor: not-allowed; }
    .ut-btn.is-current { background: var(--ink); color: var(--surface); cursor: default; }
    .ut-btn:focus-visible { outline: 2px solid var(--ochre); outline-offset: 2px; }
    #ut-body tr { transition: background-color .15s; }
    #ut-body tr:hover { background: color-mix(in srgb, var(--green-soft) 45%, transparent); }
    #ut-body.is-swapping { opacity: 0; transform: translateY(4px); }
    #ut-body { transition: opacity .16s ease, transform .16s ease; }
    .ut-pill { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; }
    .ut-pill::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .ut-pill--user  { color: var(--green); }
    .ut-pill--admin { color: var(--ochre); }
</style>

<script>
(function () {
    /* ---- Data source -------------------------------------------------------
       Mock data comes from the controller as JSON. To go server-side, replace
       getPage() with: fetch(`/admin/users?page=${page}`).then(r => r.json())
       expecting { data: [...], total: N } (Laravel's paginate(10) shape). */
    var ALL      = @json($users);
    var PER_PAGE = {{ (int) $perPage }};
    var page     = 1;
    var total    = ALL.length;
    var pages    = Math.max(1, Math.ceil(total / PER_PAGE));

    var body  = document.getElementById('ut-body');
    var range = document.getElementById('ut-range');
    var count = document.getElementById('ut-count');
    var nums  = document.getElementById('ut-pages');
    var prev  = document.getElementById('ut-prev');
    var next  = document.getElementById('ut-next');

    var ROLE = { admin: 'Admin', user: 'Pengguna' };

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    function initials(name) {
        return name.split(' ').slice(0, 2).map(function (w) { return w.charAt(0); }).join('').toUpperCase();
    }
    function fmtDate(iso) {
        return new Date(iso).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
    }
    function getPage(p) {
        var start = (p - 1) * PER_PAGE;
        return Promise.resolve({ data: ALL.slice(start, start + PER_PAGE), total: total });
    }

    function windowed(cur, last) {
        if (last <= 5) return Array.from({ length: last }, function (_, i) { return i + 1; });
        var set = [1, cur - 1, cur, cur + 1, last].filter(function (n) { return n >= 1 && n <= last; });
        set = Array.from(new Set(set)).sort(function (a, b) { return a - b; });
        var out = [];
        set.forEach(function (n, i) {
            if (i && n - set[i - 1] > 1) out.push('…');
            out.push(n);
        });
        return out;
    }

    function renderRows(rows) {
        body.innerHTML = rows.map(function (u) {
            return '<tr>' +
                '<td class="py-3.5 pr-4"><div class="flex items-center gap-3">' +
                    '<span class="w-8 h-8 shrink-0 rounded-full grid place-items-center text-[11px] font-bold bg-[var(--green-soft)] text-[var(--green)]">' + esc(initials(u.name)) + '</span>' +
                    '<div class="min-w-0"><p class="font-semibold text-[var(--ink)] truncate">' + esc(u.name) + '</p>' +
                    '<p class="text-xs text-[var(--muted)] truncate sm:hidden">' + esc(u.email) + '</p></div>' +
                '</div></td>' +
                '<td class="py-3.5 pr-4 text-[var(--muted)] hidden sm:table-cell">' + esc(u.email) + '</td>' +
                '<td class="py-3.5 pr-4 text-[var(--muted)] tabular-nums hidden md:table-cell">' + esc(fmtDate(u.joined_at)) + '</td>' +
                '<td class="py-3.5 text-right"><span class="ut-pill ut-pill--' + esc(u.role) + '">' + esc(ROLE[u.role] || u.role) + '</span></td>' +
            '</tr>';
        }).join('') || '<tr><td colspan="4" class="py-10 text-center text-[var(--muted)]">Belum ada pengguna.</td></tr>';
    }

    function renderPager() {
        nums.innerHTML = windowed(page, pages).map(function (n) {
            if (n === '…') return '<span class="px-1 text-[var(--muted)]" aria-hidden="true">…</span>';
            var cur = n === page;
            return '<button type="button" class="ut-btn' + (cur ? ' is-current' : '') + '" data-page="' + n + '"' +
                   (cur ? ' aria-current="page"' : '') + ' aria-label="Halaman ' + n + '">' + n + '</button>';
        }).join('');
        prev.disabled = page <= 1;
        next.disabled = page >= pages;
    }

    function go(p) {
        p = Math.min(Math.max(1, p), pages);
        body.classList.add('is-swapping');
        getPage(p).then(function (res) {
            setTimeout(function () {
                page = p;
                renderRows(res.data);
                renderPager();
                var from = res.total ? (page - 1) * PER_PAGE + 1 : 0;
                var to   = Math.min(page * PER_PAGE, res.total);
                range.textContent = 'Menampilkan ' + from + '–' + to + ' dari ' + res.total + ' · Halaman ' + page + ' dari ' + pages;
                count.textContent = res.total + ' akun terdaftar';
                body.classList.remove('is-swapping');
            }, 120);
        });
    }

    prev.addEventListener('click', function () { go(page - 1); });
    next.addEventListener('click', function () { go(page + 1); });
    nums.addEventListener('click', function (e) {
        var b = e.target.closest('[data-page]');
        if (b) go(parseInt(b.dataset.page, 10));
    });

    go(1);
})();
</script>