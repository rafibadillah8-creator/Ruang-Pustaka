{{--
    Tombol "Sign in with Google" (gaya resmi Google) + pemisah "or".

    Pasang di LUAR </form>, tepat di bawah form dan di atas tulisan "Don't have an account?" / "Already have an account?":

      Halaman login   : @include('partials.google-button')
      Halaman register: @include('partials.google-button', ['label' => 'Sign up with Google'])
--}}
<style id="rp-gbtn-style">
    .rp-gwrap{max-width:400px;margin:20px auto 0}
    .rp-gdiv{display:flex;align-items:center;gap:12px;margin:0 0 16px;font-size:12px;color:#6B7280}
    .rp-gdiv::before,.rp-gdiv::after{content:"";flex:1;height:1px;background:#D5E1DC}
    .rp-gbtn{display:flex;align-items:center;justify-content:center;gap:12px;box-sizing:border-box;width:100%;min-height:44px;padding:0 16px;
        border:1px solid #747775;border-radius:10px;background:#FFFFFF;color:#1F1F1F;text-decoration:none;cursor:pointer;
        font:500 14px/20px 'Roboto','Plus Jakarta Sans',system-ui,sans-serif;transition:background-color .2s,box-shadow .2s}
    .rp-gbtn:hover{background:#F8FAF9;box-shadow:0 1px 2px rgba(60,64,67,.3),0 1px 3px 1px rgba(60,64,67,.15)}
    .rp-gbtn:focus-visible{outline:2px solid #2D5A27;outline-offset:3px}
    html[data-theme="dark"] .rp-gdiv{color:#9DB0A8}
    html[data-theme="dark"] .rp-gdiv::before,html[data-theme="dark"] .rp-gdiv::after{background:#2A3B34}
    html[data-theme="dark"] .rp-gbtn{background:#131314;border-color:#8E918F;color:#E3E3E3}
    html[data-theme="dark"] .rp-gbtn:hover{background:#1E1F20}
    @media(prefers-reduced-motion:reduce){.rp-gbtn{transition:none}}
</style>

<div class="rp-gwrap">
    <div class="rp-gdiv" role="separator"><span>{{ $divider ?? 'or' }}</span></div>

    <a href="{{ route('google.redirect') }}" class="rp-gbtn">
        <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        <span>{{ $label ?? 'Sign in with Google' }}</span>
    </a>
</div>