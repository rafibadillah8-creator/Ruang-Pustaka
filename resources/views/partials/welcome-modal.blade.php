{{--
    Pop-up "Selamat Datang di Ruang Pustaka"
    Pasang SATU baris ini di welcome.blade.php, tepat sebelum </body>:
        @include('partials.welcome-modal')
    Muncul sekali per sesi browser (tab ditutup lalu dibuka lagi = muncul lagi).
--}}
<style id="rpw-style">
    html.rpw-lock{overflow:hidden}
    #rpw{padding:0;border:0;background:transparent;max-width:none;max-height:none;overflow:visible;color:inherit}
    #rpw::backdrop{background:rgba(15,23,20,.55);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px)}
    #rpw[open]{animation:rpwPop .38s cubic-bezier(.22,1,.36,1) both}
    #rpw[open]::backdrop{animation:rpwFade .3s ease both}
    @keyframes rpwPop{from{opacity:0;transform:translateY(14px) scale(.97)}to{opacity:1;transform:none}}
    @keyframes rpwFade{from{opacity:0}to{opacity:1}}

    .rpw-card{box-sizing:border-box;position:relative;width:min(92vw,480px);max-height:90vh;overflow:auto;padding:34px 34px 30px;text-align:center;
        background:var(--rp-surface,#FFFFFF);color:var(--rp-ink,#1F2937);border:1px solid var(--rp-line,#D5E1DC);border-radius:20px;
        box-shadow:0 44px 80px -34px rgba(15,36,16,.6)}
    .rpw-art{width:min(100%,340px);aspect-ratio:460/272;margin:0 auto;background:#FFFFFF;border-radius:16px}
    .rpw-title{margin:18px 0 10px;font-family:'Fraunces',Georgia,serif;font-size:22px;line-height:1.25;font-weight:700;letter-spacing:-.01em;color:var(--rp-ink,#1F2937)}
    .rpw-text{max-width:38ch;margin:0 auto 24px;font-size:14px;line-height:1.7;color:var(--rp-soft,#4B5563)}
    .rpw-btn{display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:0 28px;border:0;border-radius:10px;cursor:pointer;
        font:600 14px/1 'Plus Jakarta Sans',system-ui,sans-serif;color:#FFFFFF;background:#2D5A27;box-shadow:0 14px 22px -14px rgba(45,90,39,.85);
        transition:background .2s,transform .2s,box-shadow .2s}
    .rpw-btn:hover{background:#234A1F;transform:translateY(-1px)}
    .rpw-x{position:absolute;top:14px;right:14px;width:36px;height:36px;display:grid;place-items:center;border-radius:10px;cursor:pointer;
        color:var(--rp-soft,#4B5563);background:var(--rp-surface,#FFFFFF);border:1px solid var(--rp-line,#D5E1DC);transition:background .2s,color .2s}
    .rpw-x:hover{background:#E2ECE9;color:#2D5A27}
    html[data-theme="dark"] .rpw-x:hover{background:rgba(143,201,135,.16);color:#8FC987}
    .rpw-btn:focus-visible,.rpw-x:focus-visible{outline:2px solid #4F8F46;outline-offset:3px}
    @media(max-width:480px){.rpw-card{padding:28px 20px 24px}.rpw-title{font-size:20px}}
    @media(prefers-reduced-motion:reduce){#rpw[open],#rpw[open]::backdrop{animation:none}.rpw-btn{transition:none}}
</style>

<dialog id="rpw" aria-labelledby="rpw-title" aria-describedby="rpw-text">
    <div class="rpw-card">
        <button type="button" class="rpw-x" data-rpw-close aria-label="Tutup">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>

        <div class="rpw-art">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 460 272"
              width="100%"
              height="100%"
              role="img"
              aria-label="Ilustrasi dua pembaca buku bersama ikon tunas Ruang Pustaka yang beranimasi"
              class="rp-welcome-svg"
            >
              <style>
                .rp-welcome-svg .rpw-blob { transform-box: fill-box; transform-origin: center; animation: rpwABlobIn .6s cubic-bezier(.22,1,.36,1) 0s both; }
                .rp-welcome-svg .rpw-left { animation: rpwALeftIn .65s cubic-bezier(.22,1,.36,1) .08s both; }
                .rp-welcome-svg .rpw-right { animation: rpwARightIn .65s cubic-bezier(.22,1,.36,1) .16s both; }
                .rp-welcome-svg .rpw-head-l { transform-box: view-box; transform-origin: 120px 156px; animation: rpwAHeadL 5.5s ease-in-out .8s infinite; }
                .rp-welcome-svg .rpw-head-r { transform-box: view-box; transform-origin: 340px 156px; animation: rpwAHeadR 5.8s ease-in-out 1.1s infinite; }
                .rp-welcome-svg .rpw-book { animation: rpwABookBob 4.4s ease-in-out .9s infinite; }
                .rp-welcome-svg .rpw-trail { animation: rpwATrail 3.6s linear infinite; }

                @keyframes rpwABlobIn { from { opacity: 0; transform: scale(.88); } to { opacity: 1; transform: scale(1); } }
                @keyframes rpwALeftIn { from { opacity: 0; transform: translateX(-18px) translateY(8px); } to { opacity: 1; transform: translateX(0) translateY(0); } }
                @keyframes rpwARightIn { from { opacity: 0; transform: translateX(18px) translateY(8px); } to { opacity: 1; transform: translateX(0) translateY(0); } }
                @keyframes rpwAHeadL { 0%,100% { transform: rotate(0); } 45% { transform: rotate(2.2deg); } 75% { transform: rotate(-1deg); } }
                @keyframes rpwAHeadR { 0%,100% { transform: rotate(0); } 50% { transform: rotate(-2.4deg); } 80% { transform: rotate(1deg); } }
                @keyframes rpwABookBob { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-2.5px); } }
                @keyframes rpwATrail { 0%,100% { opacity: .45; stroke-dashoffset: 0; } 50% { opacity: .85; stroke-dashoffset: -12; } }

                @media (prefers-reduced-motion: reduce) {
                  .rp-welcome-svg * { animation: none !important; }
                }
    
                .rpw-sprout .pivot-ground { transform-box: view-box; transform-origin: 256px 444px; }
                .rpw-sprout .pivot-stem { transform-box: view-box; transform-origin: 256px 438px; }
                .rpw-sprout .pivot-leaf { transform-box: view-box; transform-origin: 256px 398px; }
                .rpw-sprout .pivot-bud { transform-box: view-box; transform-origin: 266px 108px; }

                .rpw-sprout .ground-in { stroke-dasharray: 320; animation: rpwBGroundIn .45s cubic-bezier(.22,1,.36,1) 0s both; }
                .rpw-sprout .stem-in { stroke-dasharray: 440; animation: rpwBStemIn .56s cubic-bezier(.22,1,.36,1) .14s both; }
                .rpw-sprout .bract-in { animation: rpwBFillIn .4s ease-out .54s both; }
                .rpw-sprout .l-fill-in { animation: rpwBFillIn .58s cubic-bezier(.22,1,.36,1) .48s both; }
                .rpw-sprout .l-line-in { stroke-dasharray: 840; animation: rpwBOutlineIn .74s cubic-bezier(.22,1,.36,1) .28s both; }
                .rpw-sprout .r-fill-in { animation: rpwBFillIn .58s cubic-bezier(.22,1,.36,1) .56s both; }
                .rpw-sprout .r-line-in { stroke-dasharray: 840; animation: rpwBOutlineIn .74s cubic-bezier(.22,1,.36,1) .36s both; }
                .rpw-sprout .bud-in { animation: rpwBBudIn .64s cubic-bezier(.22,1,.36,1) .8s both; }
                .rpw-sprout .vein-in { stroke-dasharray: 180; animation: rpwBVeinIn .4s cubic-bezier(.22,1,.36,1) var(--vd, .88s) both; }

                .rpw-sprout .ground-stay { animation: rpwBGroundStay 4.2s ease-in-out 1.5s infinite; }
                .rpw-sprout .wind-root { animation: rpwBWindRoot 4.2s ease-in-out 1.5s infinite; }
                .rpw-sprout .wind-left { animation: rpwBWindLeft 4.2s ease-in-out 1.5s infinite; }
                .rpw-sprout .wind-right { animation: rpwBWindRight 4.2s ease-in-out 1.5s infinite; }
                .rpw-sprout .wind-bud { animation: rpwBWindBud 4.2s ease-in-out 1.5s infinite; }
                .rpw-sprout .vein-stay { stroke-dasharray: 180; animation: rpwBVeinStay 4.2s ease-in-out var(--vsd, 1.5s) infinite; }

                @keyframes rpwBGroundIn { 0% { stroke-dashoffset: 320; opacity: 0; } 12% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
                @keyframes rpwBStemIn { 0% { stroke-dashoffset: 440; opacity: 0; } 10% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
                @keyframes rpwBOutlineIn { 0% { stroke-dashoffset: 840; opacity: 0; } 8% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
                @keyframes rpwBFillIn { 0% { opacity: 0; transform: scale(.3); } 72% { opacity: 1; transform: scale(1.07); } 100% { opacity: 1; transform: scale(1); } }
                @keyframes rpwBBudIn { 0% { opacity: 0; transform: rotate(-72deg) scale(.2); } 64% { opacity: 1; transform: rotate(12deg) scale(1.12); } 84% { opacity: 1; transform: rotate(-4deg) scale(.98); } 100% { opacity: 1; transform: rotate(0) scale(1); } }
                @keyframes rpwBVeinIn { 0% { stroke-dashoffset: 180; opacity: 0; } 20% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: .94; } }

                @keyframes rpwBGroundStay { 0%,100% { transform: scaleX(1); } 35% { transform: scaleX(1.04); } 70% { transform: scaleX(.95); } }
                @keyframes rpwBWindRoot { 0%,100% { transform: rotate(0) translateY(0); } 25% { transform: rotate(3.4deg) translateY(-2px); } 55% { transform: rotate(-3.2deg) translateY(-4px); } 80% { transform: rotate(1.8deg) translateY(-1px); } }
                @keyframes rpwBWindLeft { 0%,100% { transform: rotate(0) scaleX(1); } 28% { transform: rotate(-5deg) scaleX(.93); } 58% { transform: rotate(4.2deg) scaleX(1.04); } 82% { transform: rotate(-2deg) scaleX(.98); } }
                @keyframes rpwBWindRight { 0%,100% { transform: rotate(0) scaleX(1); } 26% { transform: rotate(5.4deg) scaleX(.92); } 56% { transform: rotate(-4.8deg) scaleX(1.05); } 80% { transform: rotate(2.4deg) scaleX(.97); } }
                @keyframes rpwBWindBud { 0%,100% { transform: rotate(0) scale(1); } 30% { transform: rotate(10deg) scale(1.08); } 62% { transform: rotate(-9deg) scale(.96); } 84% { transform: rotate(4deg) scale(1.03); } }
                @keyframes rpwBVeinStay { 0%,20%,100% { stroke-dashoffset: 0; opacity: .92; } 45% { stroke-dashoffset: 18; opacity: .55; } 65% { stroke-dashoffset: 0; opacity: 1; } }

                @media (prefers-reduced-motion: reduce) {
                  .rpw-sprout * { animation: none !important; }
                }
  
              </style>

              <path class="rpw-blob" d="M 88 228 C 44 214, 34 150, 74 112 C 108 78, 146 98, 178 66 C 210 34, 268 32, 304 68 C 344 106, 404 102, 412 162 C 420 218, 368 242, 310 236 C 246 230, 140 244, 88 228 Z" fill="#E2ECE9" />

              <path class="rpw-trail" d="M 164 176 Q 168 140 192 122" fill="none" stroke="#7FA392" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="3 5" />
              <path class="rpw-trail" d="M 294 176 Q 290 140 268 122" fill="none" stroke="#7FA392" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="3 5" />

              <g stroke="#111827" stroke-width="1.8" stroke-linecap="round">
                <line x1="154" y1="42" x2="162" y2="48" />
                <line x1="306" y1="42" x2="298" y2="48" />
                <line x1="146" y1="62" x2="156" y2="62" />
                <line x1="314" y1="62" x2="304" y2="62" />
              </g>

              <svg x="170" y="8" width="120" height="120" viewBox="0 0 512 512" class="rpw-sprout">
                <g class="pivot-ground ground-stay">
                <path class="ground-in" d="M 135 426 Q 256 462 377 426" fill="none" stroke="#2B6547" stroke-width="15" stroke-linecap="round" />
              </g>

              <g class="pivot-stem wind-root">
                <g class="pivot-leaf wind-left">
                  <path class="pivot-leaf l-fill-in" d="M 256 398 C 166 396, 68 334, 67 222 C 66 130, 124 96, 166 102 C 204 107, 238 152, 254 198 L 256 398 Z" fill="#2B6547" />
                  <path class="l-line-in" d="M 256 398 C 166 396, 68 334, 67 222 C 66 130, 124 96, 166 102 C 204 107, 238 152, 254 198 L 256 398 Z" fill="none" stroke="#183D29" stroke-width="16" stroke-linejoin="round" />
                  <path class="vein-in vein-stay" style="--vd:.88s;--vsd:1.82s" d="M 168 152 Q 204 156 236 184" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                  <path class="vein-in vein-stay" style="--vd:.98s;--vsd:1.66s" d="M 134 220 Q 184 218 224 244" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                  <path class="vein-in vein-stay" style="--vd:1.08s;--vsd:1.50s" d="M 112 294 Q 168 282 214 304" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                </g>

                <g class="pivot-leaf wind-right">
                  <path class="pivot-leaf r-fill-in" d="M 256 398 C 272 288, 294 186, 344 134 C 374 103, 418 112, 434 158 C 454 214, 432 320, 348 368 C 314 388, 282 396, 256 398 Z" fill="#4EAF7C" />
                  <path class="r-line-in" d="M 256 398 C 272 288, 294 186, 344 134 C 374 103, 418 112, 434 158 C 454 214, 432 320, 348 368 C 314 388, 282 396, 256 398 Z" fill="none" stroke="#183D29" stroke-width="16" stroke-linejoin="round" />
                  <path class="vein-in vein-stay" style="--vd:.96s;--vsd:1.90s" d="M 316 156 Q 338 154 358 162" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                  <path class="vein-in vein-stay" style="--vd:1.06s;--vsd:1.74s" d="M 284 232 Q 335 209 384 224" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                  <path class="vein-in vein-stay" style="--vd:1.16s;--vsd:1.58s" d="M 289 294 Q 345 276 398 292" fill="none" stroke="#ECEFEF" stroke-width="10" stroke-linecap="round" />
                </g>

                <path class="stem-in" d="M 256 438 L 256 108" fill="none" stroke="#183D29" stroke-width="16" stroke-linecap="round" />
                <path class="pivot-bud bract-in" d="M 248 124 C 246 82, 266 56, 294 37 C 301 34, 305 42, 297 50 C 306 53, 306 66, 292 78 L 272 114 C 266 125, 252 128, 248 124 Z" fill="#183D29" />
                <g class="pivot-bud wind-bud">
                  <g class="pivot-bud bud-in">
                    <path d="M 276 94 C 272 68, 290 50, 314 54 C 334 58, 338 80, 318 94 C 300 105, 282 104, 276 94 Z" fill="#67C093" stroke="#183D29" stroke-width="11" stroke-linejoin="round" />
                  </g>
                </g>
              </g>
              </svg>

              <!-- Left Reader (E-Book) -->
              <g class="rpw-left">
                <path d="M 104 166 C 68 178, 54 214, 70 238 C 86 254, 124 248, 152 228 C 166 218, 174 202, 166 184 C 158 170, 148 164, 140 163 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M 104 166 Q 124 177 142 164" fill="none" stroke="#111827" stroke-width="2.2" stroke-linecap="round" />
                <path d="M 124 173 L 125 186" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                <circle cx="129" cy="179" r="1.8" fill="#111827" />
                <g class="rpw-head-l">
                  <path d="M 96 124 C 82 126, 78 144, 88 153 C 96 160, 106 154, 106 144 Z" fill="#111827" />
                  <path d="M 111 149 L 111 166 C 118 172, 130 172, 136 164 L 136 152" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M 107 124 C 107 144, 120 156, 135 153 C 144 151, 148 142, 147 134 L 154 129 L 144 121 C 140 112, 114 112, 107 124 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M 103 132 C 95 112, 110 95, 132 98 C 145 100, 150 111, 144 119 C 134 116, 122 117, 113 126 C 110 130, 106 134, 103 132 Z" fill="#111827" />
                  <path d="M 107 130 C 101 130, 101 140, 108 140" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                  <path d="M 129 119 Q 135 116 140 119" fill="none" stroke="#111827" stroke-width="1.8" stroke-linecap="round" />
                  <circle cx="135" cy="125" r="1.8" fill="#111827" />
                  <path d="M 134 140 Q 139 143 144 138" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                </g>
                <g class="rpw-book">
                  <g transform="rotate(-11 168 206)">
                    <rect x="144" y="174" width="50" height="64" rx="8" fill="#8FC987" stroke="#111827" stroke-width="2.2" />
                    <rect x="150" y="181" width="38" height="48" rx="3.5" fill="#FFFFFF" stroke="#111827" stroke-width="1.6" />
                    <line x1="156" y1="191" x2="176" y2="191" stroke="#2D5A27" stroke-width="2.2" stroke-linecap="round" />
                    <line x1="156" y1="199" x2="182" y2="199" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="156" y1="206" x2="180" y2="206" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="156" y1="213" x2="174" y2="213" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="156" y1="220" x2="181" y2="220" stroke="#4EAF7C" stroke-width="1.8" stroke-linecap="round" />
                  </g>
                  <path d="M 85 204 C 78 228, 96 244, 122 238 C 136 234, 146 226, 152 217" fill="none" stroke="#111827" stroke-width="2.2" stroke-linecap="round" />
                  <path d="M 140 207 C 146 202, 155 205, 153 212 C 151 218, 142 220, 138 214" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                  <path d="M 142 218 C 148 214, 157 217, 154 224 C 152 229, 143 229, 139 224" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                </g>
              </g>

              <!-- Right Reader (Open Book) -->
              <g class="rpw-right">
                <path d="M 356 166 C 392 178, 406 214, 390 238 C 374 254, 336 248, 308 228 C 294 218, 286 202, 294 184 C 302 170, 312 164, 320 163 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M 318 164 Q 338 177 356 166" fill="none" stroke="#111827" stroke-width="2.2" stroke-linecap="round" />
                <path d="M 336 173 L 335 186" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                <g class="rpw-head-r">
                  <path d="M 324 152 L 324 164 C 330 172, 342 172, 349 166 L 349 149" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M 353 124 C 353 144, 340 156, 325 153 C 316 151, 312 142, 313 134 L 306 129 L 316 121 C 320 112, 346 112, 353 124 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                  <path d="M 317 118 C 312 106, 324 92, 342 93 C 348 93, 351 88, 354 91 C 362 98, 366 118, 356 138 C 351 128, 345 121, 336 119 C 328 117, 322 119, 317 118 Z" fill="#111827" />
                  <path d="M 353 130 C 359 130, 359 140, 352 140" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                  <circle cx="322" cy="126" r="5.2" fill="none" stroke="#111827" stroke-width="1.7" />
                  <circle cx="335" cy="126" r="5.2" fill="none" stroke="#111827" stroke-width="1.7" />
                  <line x1="327.2" y1="126" x2="329.8" y2="126" stroke="#111827" stroke-width="1.6" />
                  <circle cx="321" cy="126" r="1.6" fill="#111827" />
                  <circle cx="334" cy="126" r="1.6" fill="#111827" />
                  <path d="M 316 139 Q 321 143 326 140" fill="none" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                </g>
                <g class="rpw-book">
                  <g transform="rotate(8 294 208)">
                    <path d="M 254 196 Q 294 204 334 196 L 331 232 Q 294 240 257 232 Z" fill="#4EAF7C" stroke="#111827" stroke-width="2.2" stroke-linejoin="round" />
                    <path d="M 258 188 Q 277 184 294 194 L 294 230 Q 276 224 259 227 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linejoin="round" />
                    <path d="M 294 194 Q 311 184 330 188 L 329 227 Q 312 224 294 230 Z" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linejoin="round" />
                    <path d="M 303 190 L 303 211 L 307 207 L 311 211 L 311 189 Z" fill="#FACC15" stroke="#111827" stroke-width="1.4" stroke-linejoin="round" />
                    <line x1="264" y1="198" x2="287" y2="200" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="264" y1="206" x2="287" y2="208" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="264" y1="214" x2="284" y2="216" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                    <line x1="300" y1="216" x2="322" y2="214" stroke="#111827" stroke-width="1.6" stroke-linecap="round" />
                  </g>
                  <path d="M 374 204 C 382 228, 364 244, 338 238 C 324 234, 314 226, 308 218" fill="none" stroke="#111827" stroke-width="2.2" stroke-linecap="round" />
                  <path d="M 326 216 C 320 212, 312 216, 314 222 C 316 227, 325 227, 328 222" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                  <path d="M 276 218 C 282 214, 290 218, 288 224 C 286 229, 277 229, 274 224" fill="#FFFFFF" stroke="#111827" stroke-width="2" stroke-linecap="round" />
                </g>
              </g>
            </svg>
        </div>

        <h2 id="rpw-title" class="rpw-title">Selamat Datang di Ruang Pustaka</h2>
        <p id="rpw-text" class="rpw-text">
            E-book yang kamu beli dapat dibaca langsung melalui platform Ruang Pustaka, sehingga kamu bisa
            menikmati berbagai koleksi bacaan dengan mudah dan nyaman kapan saja.
        </p>
        <button type="button" class="rpw-btn" data-rpw-close autofocus>Saya Mengerti</button>
    </div>
</dialog>

<script>
    (function () {
        var KEY = 'rp-welcome-seen';          // ganti nilai ini kalau ingin pop-up muncul lagi untuk semua orang
        var d = document.getElementById('rpw');
        if (!d || typeof d.showModal !== 'function') return;
        try { if (sessionStorage.getItem(KEY)) return; } catch (e) {}

        function lock(on) { document.documentElement.classList.toggle('rpw-lock', on); }
        function open() { if (!d.open) { d.showModal(); lock(true); } }

        // semua cara menutup (tombol, X, Esc, klik di luar) berakhir di event "close"
        d.addEventListener('close', function () {
            lock(false);
            try { sessionStorage.setItem(KEY, '1'); } catch (e) {}
        });
        d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
        d.querySelectorAll('[data-rpw-close]').forEach(function (b) {
            b.addEventListener('click', function () { d.close(); });
        });

        if (document.readyState === 'complete') setTimeout(open, 350);
        else window.addEventListener('load', function () { setTimeout(open, 350); });
    })();
</script>