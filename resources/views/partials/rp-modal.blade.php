{{--
    rp-modal.blade.php
    Modal dialog global (alert + confirm) untuk Ruang Pustaka.
    Di-include sekali via rp-skin.blade.php — tersedia di semua halaman.
    API:
      rpAlert(message, type)              — 'success'|'error'|'warning'|'info'
      rpConfirm(message, onConfirm, opts) — opts: { title, confirmText, cancelText, danger }
--}}
<div id="rp-modal-backdrop"
     style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.45);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:1rem;">
    <div id="rp-modal-box"
         style="background:var(--rp-surface,#fff);border-radius:1.25rem;box-shadow:0 25px 60px -10px rgba(0,0,0,.35);max-width:22rem;width:100%;padding:1.75rem 1.5rem 1.5rem;text-align:center;position:relative;transform:scale(.95);transition:transform .18s cubic-bezier(.34,1.56,.64,1);font-family:'Plus Jakarta Sans',system-ui,sans-serif;">

        {{-- Icon area --}}
        <div id="rp-modal-icon" style="width:52px;height:52px;border-radius:50%;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;"></div>

        {{-- Title --}}
        <p id="rp-modal-title" style="font-size:.8rem;font-weight:700;color:var(--rp-ink,#1F2937);margin:0 0 .35rem;"></p>

        {{-- Message --}}
        <p id="rp-modal-msg" style="font-size:.75rem;color:var(--rp-soft,#4B5563);margin:0 0 1.5rem;line-height:1.5;"></p>

        {{-- Buttons --}}
        <div id="rp-modal-btns" style="display:flex;gap:.75rem;justify-content:center;"></div>
    </div>
</div>

<script>
(function () {
    /* ---- Internal helpers ---- */
    var backdrop = document.getElementById('rp-modal-backdrop');
    var box      = document.getElementById('rp-modal-box');
    var iconEl   = document.getElementById('rp-modal-icon');
    var titleEl  = document.getElementById('rp-modal-title');
    var msgEl    = document.getElementById('rp-modal-msg');
    var btnsEl   = document.getElementById('rp-modal-btns');

    var ICONS = {
        success: { bg:'#DCFCE7', color:'#16A34A', svg:'<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' },
        error:   { bg:'#FEE2E2', color:'#DC2626', svg:'<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>' },
        warning: { bg:'#FEF3C7', color:'#D97706', svg:'<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>' },
        info:    { bg:'#DBEAFE', color:'#2563EB', svg:'<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/></svg>' },
        confirm: { bg:'#FEE2E2', color:'#DC2626', svg:'<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>' },
    };

    function btnStyle(variant) {
        var base = 'cursor:pointer;border:none;border-radius:.7rem;font-size:.75rem;font-weight:600;padding:.6rem 1.4rem;transition:opacity .15s;font-family:inherit;';
        if (variant === 'primary')  return base + 'background:#2D5A27;color:#fff;';
        if (variant === 'danger')   return base + 'background:#DC2626;color:#fff;';
        if (variant === 'cancel')   return base + 'background:var(--rp-surface2,#E2ECE9);color:var(--rp-soft,#4B5563);';
        return base;
    }

    function open() {
        backdrop.style.display = 'flex';
        setTimeout(function(){ box.style.transform = 'scale(1)'; }, 10);
    }

    function close() {
        box.style.transform = 'scale(.95)';
        setTimeout(function(){ backdrop.style.display = 'none'; }, 170);
    }

    // Close on backdrop click
    backdrop.addEventListener('click', function(e){ if (e.target === backdrop) close(); });

    // Close on Escape
    document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && backdrop.style.display === 'flex') close(); });

    /* ---- Public API ---- */

    /**
     * rpAlert(message, type)
     * type: 'success' | 'error' | 'warning' | 'info'
     * Returns Promise resolved when user clicks OK.
     */
    window.rpAlert = function (message, type, callback) {
        type = type || 'info';
        var ic = ICONS[type] || ICONS.info;

        iconEl.style.background = ic.bg;
        iconEl.style.color      = ic.color;
        iconEl.innerHTML        = ic.svg;

        var titles = { success:'Berhasil!', error:'Terjadi Kesalahan', warning:'Perhatian', info:'Informasi' };
        titleEl.textContent = titles[type] || 'Informasi';
        msgEl.textContent   = message;

        btnsEl.innerHTML = '';
        var ok = document.createElement('button');
        ok.textContent = 'Tutup';
        ok.style.cssText = btnStyle('primary');
        ok.addEventListener('click', function(){ close(); if (typeof callback === 'function') callback(); });
        btnsEl.appendChild(ok);

        open();
        return { then: function(fn){ callback = fn; return this; } };
    };

    /**
     * rpConfirm(message, onConfirm, opts)
     * opts: { title, confirmText, cancelText, danger }
     */
    window.rpConfirm = function (message, onConfirm, opts) {
        opts = opts || {};
        var ic = ICONS.confirm;

        iconEl.style.background = ic.bg;
        iconEl.style.color      = ic.color;
        iconEl.innerHTML        = ic.svg;

        titleEl.textContent = opts.title || 'Konfirmasi';
        msgEl.textContent   = message;

        btnsEl.innerHTML = '';

        var cancel = document.createElement('button');
        cancel.textContent = opts.cancelText || 'Batal';
        cancel.style.cssText = btnStyle('cancel');
        cancel.addEventListener('click', close);

        var confirm = document.createElement('button');
        confirm.textContent = opts.confirmText || (opts.danger ? 'Hapus' : 'Ya, Lanjutkan');
        confirm.style.cssText = btnStyle(opts.danger !== false ? 'danger' : 'primary');
        confirm.addEventListener('click', function(){
            close();
            if (typeof onConfirm === 'function') onConfirm();
        });

        btnsEl.appendChild(cancel);
        btnsEl.appendChild(confirm);

        open();
    };
})();
</script>
