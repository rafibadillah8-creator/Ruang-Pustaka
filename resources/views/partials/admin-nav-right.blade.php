{{-- resources/views/partials/admin-nav-right.blade.php --}}
{{-- Sisi kanan header admin: tombol tema + dropdown profil (foto, Profil, Logout). --}}
{{-- Dipakai di @section('nav_right') dashboard dan di header katalog saat admin yang membuka. --}}
@php $showTheme = $showTheme ?? true; @endphp
<div class="flex items-center gap-2 sm:gap-3">
    @if ($showTheme)
    <button type="button" id="rp-theme" class="rp-theme" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
        <svg class="i-moon w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z" />
        </svg>
        <svg class="i-sun w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4" />
            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4l1.4-1.4" />
        </svg>
    </button>
    @endif

    @auth
        <div class="relative flex items-center pl-2 border-l border-wine-800/50" x-data="{ open: false }"
            @click.outside="open = false" @keydown.escape.window="open = false">
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="menu"
                aria-label="Menu akun"
                class="flex items-center gap-2 text-xs sm:text-sm font-medium text-wine-100 hover:text-gold-400 px-3 py-2 rounded-xl hover:bg-wine-800/60 transition-colors cursor-pointer">
                @php $navFoto = Auth::user()->foto_url; @endphp
                @if ($navFoto)
                    <img src="{{ $navFoto }}" alt="Foto profil {{ Auth::user()->name }}" class="rp-av" width="32" height="32">
                @else
                    <span class="rp-av" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                @endif
                <span class="hidden sm:inline">Halo, <b class="text-gold-400">{{ Auth::user()->name }}</b></span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-cloak x-show="open" x-transition role="menu" aria-label="Menu akun"
                class="absolute right-0 top-full mt-2 w-52 bg-ink-900 border border-wine-800 rounded-2xl shadow-2xl py-2 z-50">
                <a role="menuitem" href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-2.5 text-xs font-medium text-wine-100 hover:text-gold-400 hover:bg-wine-800/60 transition-colors">
                    <svg class="w-4 h-4 shrink-0 text-gold-400/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Profil
                </a>
                <hr class="border-wine-800/80 my-1.5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button role="menuitem" type="submit"
                        class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-red-300 hover:text-red-100 hover:bg-red-900/40 transition-colors cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    @endauth
</div>

<style>
    [x-cloak] { display: none !important }
    .rp-theme { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; color: #A9D6A1; border: 1px solid rgba(143, 201, 135, .35); background: transparent; cursor: pointer; transition: background .2s, transform .2s }
    .rp-theme:hover { background: rgba(143, 201, 135, .15); transform: rotate(12deg) }
    .rp-theme .i-sun { display: none }
    html[data-theme="dark"] .rp-theme .i-sun { display: block }
    html[data-theme="dark"] .rp-theme .i-moon { display: none }
    .rp-av { width: 32px; height: 32px; flex: none; border-radius: 50%; object-fit: cover; border: 2px solid rgba(169, 214, 161, .55); display: grid; place-items: center; background: #2D5A27; color: #fff; font: 700 13px 'Fraunces', Georgia, serif }
</style>

<script>
    /* Tombol tema. Memakai fase capture + stopImmediatePropagation supaya tidak bentrok
       kalau layout/skin lain juga memasang handler yang sama (tema tidak berganti dua kali). */
    (function () {
        var btn = document.getElementById('rp-theme');
        if (!btn || btn.dataset.rpBound) return;
        btn.dataset.rpBound = '1';
        btn.addEventListener('click', function (e) {
            e.stopImmediatePropagation();
            var r = document.documentElement, n = r.dataset.theme === 'dark' ? 'light' : 'dark';
            r.dataset.theme = n;
            try { localStorage.setItem('rp-theme', n); } catch (x) { }
        }, true);
    })();
</script>