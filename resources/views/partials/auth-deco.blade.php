{{-- resources/views/partials/auth-deco.blade.php --}}
{{-- Hiasan tepi (daun + tumpukan buku) untuk sisi form login/register. --}}
{{-- Pasang di dalam kolom form yang diberi class "rpd-pane"; form dibungkus class "rpd-form". --}}
<div class="rpd-deco" aria-hidden="true">
    <svg width="0" height="0" style="position:absolute">
        <defs>
            <g id="rpd-leaf">
                <path d="M0,0 C14,-22 46,-24 72,0 C46,24 14,22 0,0Z" />
                <path d="M3,0 L62,0" stroke="#fff" stroke-opacity=".35" stroke-width="1.4" fill="none" stroke-linecap="round" />
            </g>
        </defs>
    </svg>

    {{-- Cabang daun kanan atas --}}
    <svg class="rpd-tr" viewBox="0 0 300 300" fill="none">
        <g class="rpd-sway">
            <path d="M310,-10 C255,35 205,62 150,135" stroke="#4F8F46" stroke-opacity=".55" stroke-width="3" stroke-linecap="round" />
            <g fill="#2D5A27" fill-opacity=".55">
                <use href="#rpd-leaf" transform="translate(286,8) rotate(150)" />
                <use href="#rpd-leaf" transform="translate(262,26) rotate(55) scale(.9)" />
                <use href="#rpd-leaf" transform="translate(238,46) rotate(160) scale(1.1)" />
            </g>
            <g fill="#4F8F46" fill-opacity=".55">
                <use href="#rpd-leaf" transform="translate(212,66) rotate(65) scale(1)" />
                <use href="#rpd-leaf" transform="translate(186,92) rotate(165) scale(1.15)" />
                <use href="#rpd-leaf" transform="translate(166,114) rotate(75) scale(.85)" />
            </g>
            <use href="#rpd-leaf" fill="#8FC987" fill-opacity=".7" transform="translate(150,135) rotate(115) scale(.7)" />
            <circle cx="232" cy="92" r="4" fill="#C28E38" fill-opacity=".8" />
            <circle cx="120" cy="40" r="2.5" fill="#C28E38" fill-opacity=".6" />
        </g>
    </svg>

    {{-- Rumpun daun kiri bawah --}}
    <svg class="rpd-bl" viewBox="0 0 300 300" fill="none">
        <g class="rpd-sway rpd-sway--b">
            <path d="M-10,312 C40,262 70,205 140,150" stroke="#4F8F46" stroke-opacity=".55" stroke-width="3" stroke-linecap="round" />
            <g fill="#2D5A27" fill-opacity=".5">
                <use href="#rpd-leaf" transform="translate(14,290) rotate(-35)" />
                <use href="#rpd-leaf" transform="translate(38,262) rotate(-130) scale(.95)" />
                <use href="#rpd-leaf" transform="translate(62,232) rotate(-30) scale(1.1)" />
            </g>
            <g fill="#4F8F46" fill-opacity=".5">
                <use href="#rpd-leaf" transform="translate(88,204) rotate(-125)" />
                <use href="#rpd-leaf" transform="translate(112,176) rotate(-25) scale(1.1)" />
                <use href="#rpd-leaf" transform="translate(130,158) rotate(-110) scale(.8)" />
            </g>
            <use href="#rpd-leaf" fill="#8FC987" fill-opacity=".7" transform="translate(140,150) rotate(-60) scale(.65)" />
            <circle cx="70" cy="190" r="3.5" fill="#C28E38" fill-opacity=".75" />
        </g>
    </svg>

    {{-- Tumpukan buku kanan bawah --}}
    <svg class="rpd-br" viewBox="0 0 220 160" fill="none">
        <g class="rpd-sway rpd-sway--c">
            <rect x="40" y="108" width="150" height="26" rx="5" fill="#2D5A27" fill-opacity=".6" />
            <rect x="52" y="112" width="120" height="3" rx="1.5" fill="#fff" fill-opacity=".35" />
            <g transform="rotate(-4 120 100)">
                <rect x="58" y="80" width="126" height="26" rx="5" fill="#4F8F46" fill-opacity=".6" />
                <rect x="70" y="84" width="96" height="3" rx="1.5" fill="#fff" fill-opacity=".35" />
            </g>
            <g transform="rotate(3 120 74)">
                <rect x="70" y="52" width="108" height="26" rx="5" fill="#1F3D1B" fill-opacity=".6" />
                <rect x="82" y="56" width="78" height="3" rx="1.5" fill="#C28E38" fill-opacity=".85" />
            </g>
            <path d="M150,52 v-20 l8,6 l8,-6 v20" fill="#C28E38" fill-opacity=".8" />
            <path d="M96,22 l3,7 l7,3 l-7,3 l-3,7 l-3,-7 l-7,-3 l7,-3z" fill="#8FC987" fill-opacity=".8" />
        </g>
    </svg>
</div>

<style>
    .rpd-pane { position: relative; overflow: hidden; }
    .rpd-form { position: relative; z-index: 2; }
    .rpd-deco { position: absolute; inset: 0; pointer-events: none; z-index: 1; }
    .rpd-deco svg.rpd-tr { position: absolute; top: 0; right: 0; width: clamp(150px, 24vw, 300px); height: auto; }
    .rpd-deco svg.rpd-bl { position: absolute; bottom: 0; left: 0; width: clamp(140px, 22vw, 280px); height: auto; }
    .rpd-deco svg.rpd-br { position: absolute; bottom: 14px; right: 18px; width: clamp(110px, 14vw, 190px); height: auto; }
    html[data-theme="dark"] .rpd-deco { opacity: .7; }
    @keyframes rpdSway { 0%, 100% { transform: rotate(0) } 50% { transform: rotate(1.6deg) } }
    .rpd-sway { transform-origin: 100% 0; animation: rpdSway 7s ease-in-out infinite; }
    .rpd-sway--b { transform-origin: 0 100%; animation-duration: 8s; }
    .rpd-sway--c { transform-origin: 50% 100%; animation-duration: 9s; }
    @media (max-width: 640px) { .rpd-deco svg.rpd-br { display: none; } }
    @media (prefers-reduced-motion: reduce) { .rpd-sway { animation: none; } }
</style>