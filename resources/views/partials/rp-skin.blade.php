{{-- Tema bersama Ruang Pustaka (terang/gelap) --}}
<script>
    (function () {
        try {
            var saved = localStorage.getItem('rp-theme');
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    })();

    function rpToggleTheme() {
        var cur = document.documentElement.getAttribute('data-theme');
        var next = cur === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('rp-theme', next); } catch (err) {}
    }

    // Tombol tema utama (#rp-theme): satu pengendali untuk semua halaman yang memuat skin ini.
    // Memakai delegasi event, jadi tidak ada tombol yang diganti/di-clone (dropdown Alpine tetap hidup).
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented) return;
        var t = e.target.closest && e.target.closest('#rp-theme');
        if (!t) return;
        e.preventDefault();
        e.stopImmediatePropagation(); // cegah pengendali tema lain (mis. dari app.js) ikut menggeser tema lagi
        rpToggleTheme();
    }, true); // fase capture: jalan lebih dulu dari pengendali lain

    // Kompatibilitas halaman lama: tombol ikon di <header> (panel admin lama) tanpa id.
    // Tombol ber-Alpine (x-data / @click), dropdown profil, dan #rp-theme dilewati.
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('header button').forEach(function (btn) {
            if (btn.id === 'rp-theme' || btn.closest('[x-data]')) return;
            if (btn.textContent.includes('Keluar') || !btn.querySelector('svg')) return;
            btn.addEventListener('click', function (e) { e.preventDefault(); rpToggleTheme(); });
        });
    });
</script>

<style>
    :root {
        --rp-bg: #F6F1E7;
        --rp-surface: #FFFFFF;
        --rp-ink: #1F2937;
        --rp-soft: #5B6670;
        --rp-line: #D5E1DC;
        --rp-accent: #2D5A27;
        --rp-link: #2D5A27;
        color-scheme: light;
    }

    html[data-theme="dark"] {
        --rp-bg: #0F1A15;
        --rp-surface: #16211C;
        --rp-ink: #E6EEEA;
        --rp-soft: #9DB0A8;
        --rp-line: #2A3B34;
        --rp-accent: #2D5A27;
        --rp-link: #8FC987;
        color-scheme: dark;
    }

    html[data-theme="dark"] body {
        background-color: var(--rp-bg) !important;
        color: var(--rp-ink) !important;
    }

    html[data-theme="dark"] .bg-white,
    html[data-theme="dark"] header,
    html[data-theme="dark"] nav {
        background-color: var(--rp-surface) !important;
        color: var(--rp-ink) !important;
        border-color: var(--rp-line) !important;
    }

    /* Foto profil navbar / avatar bulat selalu melingkar sempurna */
    .rp-av {
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        max-width: 32px !important;
        max-height: 32px !important;
        flex: none !important;
        border-radius: 9999px !important;
        -webkit-border-radius: 9999px !important;
        object-fit: cover !important;
        border: 2px solid rgba(169, 214, 161, .55) !important;
        display: grid !important;
        place-items: center !important;
        background: #2D5A27 !important;
        color: #fff !important;
        font: 700 13px 'Fraunces', Georgia, serif !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }
</style>