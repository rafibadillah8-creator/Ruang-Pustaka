{{-- resources/views/partials/admin-dialog.blade.php --}}
{{-- Gaya + skrip bersama untuk pop-up admin (<dialog class="ad-dlg">).
     Dipakai halaman Kelola Buku dan Voucher. Cukup di-include SEKALI per halaman. --}}

@push('styles')
<style>
    /* ===== Pop-up admin ===== */
    .ad-dlg { border: 0; padding: 0; margin: auto; width: min(40rem, calc(100% - 24px)); max-height: calc(100dvh - 24px); border-radius: 20px; background: var(--rp-surface, #fff); color: var(--rp-ink, #1F2937); box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .6); overflow: hidden; font-family: 'Plus Jakarta Sans', system-ui, sans-serif }
    .ad-dlg::backdrop { background: rgba(11, 21, 16, .7); backdrop-filter: blur(3px) }
    .ad-dlg[open] { display: flex; flex-direction: column; animation: adPop .22s cubic-bezier(.2, .8, .2, 1) }
    .ad-dlg[open]::backdrop { animation: adFade .22s ease-out }
    @keyframes adPop { from { opacity: 0; transform: translateY(12px) scale(.97) } }
    @keyframes adFade { from { opacity: 0 } }
    @media (prefers-reduced-motion: reduce) { .ad-dlg[open], .ad-dlg[open]::backdrop { animation: none } }

    .ad-form { display: flex; flex-direction: column; flex: 1; min-height: 0 }
    .ad-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 20px 24px 14px; border-bottom: 1px solid var(--rp-line, #D5E1DC) }
    .ad-title { margin: 0; font: 700 1.3rem/1.2 'Fraunces', Georgia, serif }
    .ad-sub { margin: 4px 0 0; font-size: 13px; color: var(--rp-soft, #4B5563) }
    .ad-x { flex: none; width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--rp-line, #D5E1DC); background: var(--rp-surface, #fff); color: inherit; font-size: 20px; line-height: 1; cursor: pointer; transition: background .15s, transform .2s }
    .ad-x:hover { background: var(--rp-surface2, #E2ECE9); transform: rotate(90deg) }
    .ad-body { flex: 1; min-height: 0; overflow-y: auto; padding: 18px 24px; display: grid; gap: 16px; align-content: start }
    .ad-foot { display: flex; justify-content: flex-end; gap: 10px; padding: 14px 24px; border-top: 1px solid var(--rp-line, #D5E1DC); background: var(--rp-surface, #fff) }

    .ad-row { display: grid; gap: 16px }
    @media (min-width: 560px) { .ad-row--2 { grid-template-columns: 1fr 1fr } }
    .ad-field { min-width: 0 }
    .ad-lbl { display: block; margin: 0 0 6px; font-size: 13px; font-weight: 600 }
    .ad-hint { margin: 5px 0 0; font-size: 12px; color: var(--rp-soft, #4B5563) }
    .ad-in { display: block; width: 100%; padding: 10px 12px; border: 1px solid var(--rp-line, #D5E1DC); border-radius: 12px; background: var(--rp-bg, #F4F7F6); color: inherit; font: inherit; font-size: 14px; line-height: 1.4 }
    textarea.ad-in { resize: vertical; min-height: 84px }
    .ad-in:focus-visible { outline: 2px solid #4F8F46; outline-offset: 2px }
    .ad-in::placeholder { color: var(--rp-soft, #4B5563); opacity: .8 }
    .ad-chk { display: flex; align-items: center; gap: 10px; font-size: 14px; cursor: pointer }
    .ad-chk input { width: 16px; height: 16px; accent-color: #2D5A27 }

    .ad-btn { padding: 10px 18px; border-radius: 999px; border: 1px solid transparent; background: #2D5A27; color: #fff; font: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s, transform .1s }
    .ad-btn:hover { background: #234A1F }
    .ad-btn:active { transform: scale(.97) }
    .ad-btn[disabled] { opacity: .7; cursor: progress }
    .ad-btn--ghost { background: transparent; color: inherit; border-color: var(--rp-line, #D5E1DC) }
    .ad-btn--ghost:hover { background: var(--rp-surface2, #E2ECE9) }
    .ad-btn:focus-visible, .ad-x:focus-visible { outline: 2px solid #4F8F46; outline-offset: 2px }

    .ad-err { padding: 12px 14px; border-radius: 12px; background: rgba(220, 38, 38, .08); border: 1px solid rgba(220, 38, 38, .35); color: #B91C1C; font-size: 13px }
    html[data-theme="dark"] .ad-err { color: #FCA5A5 }
    .ad-err ul { margin: 6px 0 0; padding-left: 18px }
</style>
@endpush

@push('scripts')
<script>
    (function () {
        /* Buka pop-up: adOpen('id-dialog') */
        window.adOpen = function (id) {
            var d = document.getElementById(id);
            if (!d || typeof d.showModal !== 'function') return null;
            if (!d.open) {
                document.documentElement.style.overflow = 'hidden';
                d.showModal();
            }
            return d;
        };

        /* Tutup lewat tombol [data-ad-close] atau klik latar gelap (hanya kalau tekan & lepas sama-sama di latar) */
        var downOnBackdrop = false;
        document.addEventListener('mousedown', function (e) {
            downOnBackdrop = !!(e.target.matches && e.target.matches('dialog.ad-dlg'));
        });
        document.addEventListener('click', function (e) {
            var x = e.target.closest && e.target.closest('[data-ad-close]');
            if (x) {
                var d = x.closest('dialog');
                if (d) d.close();
                return;
            }
            if (downOnBackdrop && e.target.matches && e.target.matches('dialog.ad-dlg')) e.target.close();
            downOnBackdrop = false;
        });

        /* Kembalikan scroll halaman saat pop-up tertutup (event "close" tidak menggelembung, jadi pakai capture) */
        document.addEventListener('close', function (e) {
            if (e.target.matches && e.target.matches('dialog.ad-dlg')) document.documentElement.style.overflow = '';
        }, true);
    })();
</script>
@endpush