{{-- resources/views/partials/logo-sprout-animated.blade.php --}}
{{-- Logo tunas animasi (tumbuh lalu bergoyang pelan). Dipasang di dalam <svg> lain, mis. ilustrasi auth-hero:
     @include('partials.logo-sprout-animated', ['x' => 10, 'y' => 14, 'size' => 40]) --}}
<svg
  x="{{ $x ?? 0 }}"
  y="{{ $y ?? 0 }}"
  width="{{ $size ?? 100 }}"
  height="{{ $size ?? 100 }}"
  viewBox="0 0 512 512"
  aria-hidden="true"
  class="botanical-sprout-icon"
>
  @verbatim
  <style>
    .botanical-sprout-icon .pivot-ground { transform-box: view-box; transform-origin: 256px 444px; }
    .botanical-sprout-icon .pivot-stem { transform-box: view-box; transform-origin: 256px 438px; }
    .botanical-sprout-icon .pivot-leaf { transform-box: view-box; transform-origin: 256px 398px; }
    .botanical-sprout-icon .pivot-bud { transform-box: view-box; transform-origin: 266px 108px; }

    .botanical-sprout-icon .ground-in { stroke-dasharray: 320; animation: spGroundIn .45s cubic-bezier(.22,1,.36,1) 0s both; }
    .botanical-sprout-icon .stem-in { stroke-dasharray: 440; animation: spStemIn .56s cubic-bezier(.22,1,.36,1) .14s both; }
    .botanical-sprout-icon .bract-in { animation: spFillIn .4s ease-out .54s both; }
    .botanical-sprout-icon .l-fill-in { animation: spFillIn .58s cubic-bezier(.22,1,.36,1) .48s both; }
    .botanical-sprout-icon .l-line-in { stroke-dasharray: 840; animation: spOutlineIn .74s cubic-bezier(.22,1,.36,1) .28s both; }
    .botanical-sprout-icon .r-fill-in { animation: spFillIn .58s cubic-bezier(.22,1,.36,1) .56s both; }
    .botanical-sprout-icon .r-line-in { stroke-dasharray: 840; animation: spOutlineIn .74s cubic-bezier(.22,1,.36,1) .36s both; }
    .botanical-sprout-icon .bud-in { animation: spBudIn .64s cubic-bezier(.22,1,.36,1) .8s both; }
    .botanical-sprout-icon .vein-in { stroke-dasharray: 180; animation: spVeinIn .4s cubic-bezier(.22,1,.36,1) var(--vd, .88s) both; }

    .botanical-sprout-icon .ground-stay { animation: spGroundStay 4.2s ease-in-out 1.5s infinite; }
    .botanical-sprout-icon .wind-root { animation: spWindRoot 4.2s ease-in-out 1.5s infinite; }
    .botanical-sprout-icon .wind-left { animation: spWindLeft 4.2s ease-in-out 1.5s infinite; }
    .botanical-sprout-icon .wind-right { animation: spWindRight 4.2s ease-in-out 1.5s infinite; }
    .botanical-sprout-icon .wind-bud { animation: spWindBud 4.2s ease-in-out 1.5s infinite; }
    .botanical-sprout-icon .vein-stay { stroke-dasharray: 180; animation: spVeinStay 4.2s ease-in-out var(--vsd, 1.5s) infinite; }

    @keyframes spGroundIn { 0% { stroke-dashoffset: 320; opacity: 0; } 12% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
    @keyframes spStemIn { 0% { stroke-dashoffset: 440; opacity: 0; } 10% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
    @keyframes spOutlineIn { 0% { stroke-dashoffset: 840; opacity: 0; } 8% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: 1; } }
    @keyframes spFillIn { 0% { opacity: 0; transform: scale(.3); } 72% { opacity: 1; transform: scale(1.07); } 100% { opacity: 1; transform: scale(1); } }
    @keyframes spBudIn { 0% { opacity: 0; transform: rotate(-72deg) scale(.2); } 64% { opacity: 1; transform: rotate(12deg) scale(1.12); } 84% { opacity: 1; transform: rotate(-4deg) scale(.98); } 100% { opacity: 1; transform: rotate(0) scale(1); } }
    @keyframes spVeinIn { 0% { stroke-dashoffset: 180; opacity: 0; } 20% { opacity: 1; } 100% { stroke-dashoffset: 0; opacity: .94; } }

    @keyframes spGroundStay { 0%,100% { transform: scaleX(1); } 35% { transform: scaleX(1.04); } 70% { transform: scaleX(.95); } }
    @keyframes spWindRoot { 0%,100% { transform: rotate(0) translateY(0); } 25% { transform: rotate(3.4deg) translateY(-2px); } 55% { transform: rotate(-3.2deg) translateY(-4px); } 80% { transform: rotate(1.8deg) translateY(-1px); } }
    @keyframes spWindLeft { 0%,100% { transform: rotate(0) scaleX(1); } 28% { transform: rotate(-5deg) scaleX(.93); } 58% { transform: rotate(4.2deg) scaleX(1.04); } 82% { transform: rotate(-2deg) scaleX(.98); } }
    @keyframes spWindRight { 0%,100% { transform: rotate(0) scaleX(1); } 26% { transform: rotate(5.4deg) scaleX(.92); } 56% { transform: rotate(-4.8deg) scaleX(1.05); } 80% { transform: rotate(2.4deg) scaleX(.97); } }
    @keyframes spWindBud { 0%,100% { transform: rotate(0) scale(1); } 30% { transform: rotate(10deg) scale(1.08); } 62% { transform: rotate(-9deg) scale(.96); } 84% { transform: rotate(4deg) scale(1.03); } }
    @keyframes spVeinStay { 0%,20%,100% { stroke-dashoffset: 0; opacity: .92; } 45% { stroke-dashoffset: 18; opacity: .55; } 65% { stroke-dashoffset: 0; opacity: 1; } }

    @media (prefers-reduced-motion: reduce) {
      .botanical-sprout-icon * { animation: none !important; }
    }
  </style>
  @endverbatim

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