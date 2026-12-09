{{-- resources/views/partials/auth-hero.blade.php --}}
{{-- Panel ilustrasi sisi kiri halaman login/register. Pakai: @include('partials.auth-hero') --}}
{{-- Hanya tampil di layar lebar (lg ke atas). Tinggi mengikuti kolom induknya. --}}
<aside class="rph-panel" aria-label="Ruang Pustaka">
    <svg class="rph-waves" viewBox="0 0 800 340" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,120 C120,30 220,235 420,175 C600,120 695,250 800,195 L800,340 L0,340 Z" fill="rgba(79,143,70,.22)" />
        <path d="M0,210 C175,155 310,295 540,215 C665,172 745,260 800,245 L800,340 L0,340 Z" fill="rgba(143,201,135,.16)" />
    </svg>

    <header class="rph-head">
        <a href="{{ url('/') }}" class="rph-brand" aria-label="Ruang Pustaka, ke beranda">
            <img src="{{ asset('images/logo-tunas.svg') }}" alt="" width="44" height="44">
            <span class="rph-logo"><span>ruang</span><span class="rph-l2">pustaka</span></span>
        </a>
        <h1 class="rph-tag">Belajar lebih mudah, membaca lebih praktis!</h1>
        <p class="rph-sub">Baca di Ruang Pustaka, raih wawasan jadi lebih seru.</p>
    </header>

    <div class="rph-art">
        <svg viewBox="0 0 640 460" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi dua siswa membaca e-book bersama maskot burung hantu">
        <defs>
          <!-- PAINTERLY BRUSH EDGE FILTER (makes strokes feel hand-painted) -->
          <filter id="rph-brushEdge" x="-10%" y="-10%" width="120%" height="120%">
            <feTurbulence type="fractalNoise" baseFrequency="0.035" numOctaves="3" result="noise" />
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="3.2" xChannelSelector="R" yChannelSelector="G" />
          </filter>

          <!-- SOFT GOUACHE BLUR / HALO -->
          <filter id="rph-magicHalo" x="-40%" y="-40%" width="180%" height="180%">
            <feGaussianBlur stdDeviation="12" result="blur" />
            <feMerge>
              <feMergeNode in="blur" />
              <feMergeNode in="SourceGraphic" />
            </feMerge>
          </filter>

          <filter id="rph-coinGlow" x="-40%" y="-40%" width="180%" height="180%">
            <feGaussianBlur stdDeviation="5" result="blur" />
            <feMerge>
              <feMergeNode in="blur" />
              <feMergeNode in="SourceGraphic" />
            </feMerge>
          </filter>

          <!-- GRADIENTS -->
          <!-- Radial Golden Magic Burst -->
          <radialGradient id="rph-tabletAura" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#fffbeb" stop-opacity="1" />
            <stop offset="28%" stop-color="#fef08a" stop-opacity="0.85" />
            <stop offset="65%" stop-color="#fbbf24" stop-opacity="0.28" />
            <stop offset="100%" stop-color="#10b981" stop-opacity="0" />
          </radialGradient>

          <radialGradient id="rph-mascotAura" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#ecfdf5" stop-opacity="0.95" />
            <stop offset="55%" stop-color="#a7f3d0" stop-opacity="0.35" />
            <stop offset="100%" stop-color="#a7f3d0" stop-opacity="0" />
          </radialGradient>

          <!-- Painterly Golden Ribbon -->
          <linearGradient id="rph-ribbonMain" x1="0%" y1="0%" x2="100%" y2="50%">
            <stop offset="0%" stop-color="#f59e0b" />
            <stop offset="35%" stop-color="#fbbf24" />
            <stop offset="65%" stop-color="#fde047" />
            <stop offset="100%" stop-color="#f59e0b" />
          </linearGradient>

          <linearGradient id="rph-ribbonHighlight" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#fef9c3" stop-opacity="0.85" />
            <stop offset="100%" stop-color="#fde047" stop-opacity="0.2" />
          </linearGradient>

          <!-- Skin & Hair Painterly Shading -->
          <linearGradient id="rph-skinWarm" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#ffedd5" />
            <stop offset="55%" stop-color="#fdba74" />
            <stop offset="100%" stop-color="#fb923c" />
          </linearGradient>

          <linearGradient id="rph-hairDeep" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#334155" />
            <stop offset="55%" stop-color="#1e293b" />
            <stop offset="100%" stop-color="#0f172a" />
          </linearGradient>

          <!-- Crisp Shirt with Mint/Teal Bounce Shadow -->
          <linearGradient id="rph-shirtMint" x1="15%" y1="0%" x2="85%" y2="100%">
            <stop offset="0%" stop-color="#ffffff" />
            <stop offset="60%" stop-color="#ecfdf5" />
            <stop offset="100%" stop-color="#99f6e4" />
          </linearGradient>

          <!-- Desk with Soft Fade-Out at the Bottom (like Ruangguru) -->
          <linearGradient id="rph-deskTop" x1="0%" y1="0%" x2="100%" y2="20%">
            <stop offset="0%" stop-color="#f59e0b" />
            <stop offset="50%" stop-color="#fbbf24" />
            <stop offset="100%" stop-color="#f59e0b" />
          </linearGradient>
          <linearGradient id="rph-deskFadeMask" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#ffffff" stop-opacity="1" />
            <stop offset="72%" stop-color="#ffffff" stop-opacity="0.92" />
            <stop offset="100%" stop-color="#ffffff" stop-opacity="0" />
          </linearGradient>
          <mask id="rph-fadeBottomMask">
            <rect x="0" y="0" width="640" height="460" fill="url(#rph-deskFadeMask)" />
          </mask>

          <!-- Emerald & Mint Book Covers -->
          <linearGradient id="rph-bookEmerald" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#10b981" />
            <stop offset="100%" stop-color="#047857" />
          </linearGradient>
          <linearGradient id="rph-bookTeal" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#2dd4bf" />
            <stop offset="100%" stop-color="#0d9488" />
          </linearGradient>

          <!-- XP / Leaf Coin Gradient -->
          <linearGradient id="rph-xpGreen" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#a3e635" />
            <stop offset="55%" stop-color="#65a30d" />
            <stop offset="100%" stop-color="#3f6212" />
          </linearGradient>
          <linearGradient id="rph-goldMedallion" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#fde047" />
            <stop offset="50%" stop-color="#f59e0b" />
            <stop offset="100%" stop-color="#b45309" />
          </linearGradient>
        </defs>

        <!-- 1. AMBIENT GLOW BEHIND CHARACTERS -->
        <circle cx="320" cy="122" r="78" fill="url(#rph-mascotAura)" />
        <circle cx="350" cy="212" r="125" fill="url(#rph-tabletAura)" />

        <!-- 2. BACK LAYER OF SWIRLING GOLDEN RIBBON (Painterly Brush Edges) -->
        <g filter="url(#rph-brushEdge)">
          <!-- Left sweeping loop behind girl -->
          <path d="M185,258 C95,222 88,125 182,115 C255,107 295,180 345,205"
                fill="none" stroke="url(#rph-ribbonMain)" stroke-width="24" stroke-linecap="round" />
          <path d="M185,255 C102,220 96,130 185,120 C248,113 288,176 342,202"
                fill="none" stroke="url(#rph-ribbonHighlight)" stroke-width="8" stroke-linecap="round" />

          <!-- Right sweeping loop behind boy -->
          <path d="M352,208 C410,165 445,88 525,112 C585,130 562,218 482,250"
                fill="none" stroke="url(#rph-ribbonMain)" stroke-width="22" stroke-linecap="round" />
          <path d="M356,204 C412,162 448,96 522,117 C575,132 554,210 482,244"
                fill="none" stroke="url(#rph-ribbonHighlight)" stroke-width="7" stroke-linecap="round" />
        </g>

        <!-- 3. FLUTTERING LOOSE PAGES (Background) -->
        <g fill="#ecfdf5" opacity="0.92" filter="url(#rph-brushEdge)">
          <path d="M98,215 Q122,206 132,220 Q114,224 98,215 Z" />
          <path d="M95,275 Q120,256 138,274 Q115,282 95,275 Z" fill="#ffffff" />
          <path d="M518,225 Q540,210 550,224 Q534,232 518,225 Z" />
          <path d="M498,255 Q524,244 534,264 Q512,268 498,255 Z" fill="#ffffff" />
        </g>

        <!-- 4. LEFT STUDENT (Cheerful Girl Reaching Toward Magic) -->
        <g id="student-girl" filter="url(#rph-brushEdge)">
          <!-- Back Hair -->
          <path d="M170,152 C152,175 152,208 164,224 L232,220 C238,195 232,160 212,145 Z" fill="url(#rph-hairDeep)" />
          <!-- Hair Teal Rim Highlight -->
          <path d="M168,158 C156,178 158,200 165,214" fill="none" stroke="#34d399" stroke-width="3.5" stroke-linecap="round" opacity="0.7" />

          <!-- Raised Right Arm (Reaching into Light) -->
          <path d="M232,220 C252,204 274,175 288,150 L300,158 C286,188 264,222 242,240 Z" fill="url(#rph-skinWarm)" />
          <!-- Open Hand -->
          <path d="M286,152 L292,135 M291,154 L300,138 M296,156 L306,144 M284,154 L278,144"
                stroke="#fdba74" stroke-width="4" stroke-linecap="round" />

          <!-- Shirt Torso & Left Sleeve -->
          <path d="M168,220 L236,214 L250,295 L162,295 Z" fill="url(#rph-shirtMint)" />
          <!-- Left Sleeve & Arm holding pen -->
          <path d="M170,220 L142,254 L168,268 L184,245 Z" fill="url(#rph-shirtMint)" />
          <path d="M152,260 C166,276 184,284 206,288 L210,276 C190,272 176,265 164,252 Z" fill="url(#rph-skinWarm)" />
          <!-- Collar Shadow -->
          <path d="M188,217 L206,238 L224,215 Z" fill="#6ee7b7" opacity="0.65" />
          <path d="M186,216 L206,236 L225,214" fill="none" stroke="#059669" stroke-width="2" />

          <!-- Neck & Head -->
          <rect x="195" y="198" width="16" height="22" rx="6" fill="#fb923c" />
          <circle cx="203" cy="176" r="28" fill="url(#rph-skinWarm)" />
          <!-- Warm Rim Light on Cheek -->
          <path d="M222,158 A26,26 0 0,1 224,192" fill="none" stroke="#fef08a" stroke-width="3" opacity="0.8" />
          <!-- Rosy Blush -->
          <ellipse cx="195" cy="184" rx="6" ry="3.5" fill="#fb7185" opacity="0.4" />
          <ellipse cx="222" cy="182" rx="5" ry="3" fill="#fb7185" opacity="0.35" />
          <!-- Eyes & Joyful Open Smile -->
          <path d="M193,171 Q198,166 203,171" fill="none" stroke="#0f172a" stroke-width="2.6" stroke-linecap="round" />
          <path d="M214,170 Q219,165 224,170" fill="none" stroke="#0f172a" stroke-width="2.6" stroke-linecap="round" />
          <path d="M202,184 Q212,197 221,183 Z" fill="#e11d48" />
          <path d="M205,184 Q212,186 219,184" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
          <!-- Bangs -->
          <path d="M174,172 C176,142 228,138 232,168 C218,155 196,154 174,172 Z" fill="url(#rph-hairDeep)" />
          <!-- Pen in Left Hand -->
          <line x1="205" y1="268" x2="215" y2="298" stroke="#047857" stroke-width="5" stroke-linecap="round" />
          <polygon points="215,298 218,305 212,300" fill="#0f172a" />
        </g>

        <!-- 5. RIGHT STUDENT (Joyful Boy Holding Glowing E-Reader) -->
        <g id="student-boy" filter="url(#rph-brushEdge)">
          <!-- Raised Right Arm holding glowing e-book -->
          <path d="M404,225 C382,216 364,205 348,195 L340,208 C358,222 378,234 400,242 Z" fill="url(#rph-skinWarm)" />

          <!-- Shirt Torso & Left Sleeve -->
          <path d="M398,216 L468,218 L480,295 L390,295 Z" fill="url(#rph-shirtMint)" />
          <!-- Left Extended Sleeve & Hand -->
          <path d="M466,218 L496,248 L475,268 L452,242 Z" fill="url(#rph-shirtMint)" />
          <path d="M482,260 C475,274 456,280 434,274 L438,260 C454,264 466,260 472,250 Z" fill="url(#rph-skinWarm)" />
          <!-- Collar Shadow -->
          <path d="M412,216 L428,238 L446,217 Z" fill="#6ee7b7" opacity="0.65" />
          <path d="M411,216 L428,236 L447,217" fill="none" stroke="#059669" stroke-width="2" />

          <!-- Neck & Head -->
          <rect x="421" y="196" width="16" height="22" rx="6" fill="#fb923c" />
          <circle cx="430" cy="174" r="28" fill="url(#rph-skinWarm)" />
          <!-- Warm Rim Light from Tablet -->
          <path d="M406,158 A26,26 0 0,0 406,192" fill="none" stroke="#fef08a" stroke-width="3.5" opacity="0.85" />
          <!-- Blush -->
          <ellipse cx="414" cy="181" rx="5.5" ry="3.2" fill="#fb7185" opacity="0.38" />
          <ellipse cx="438" cy="183" rx="5.5" ry="3.2" fill="#fb7185" opacity="0.35" />
          <!-- Expressive Eyes & Wide Smile -->
          <circle cx="416" cy="170" r="3.2" fill="#0f172a" />
          <circle cx="433" cy="171" r="3.2" fill="#0f172a" />
          <circle cx="415" cy="169" r="1.1" fill="#ffffff" />
          <circle cx="432" cy="170" r="1.1" fill="#ffffff" />
          <path d="M412,184 Q422,197 433,184 Z" fill="#e11d48" />
          <!-- Textured Hair -->
          <path d="M401,170 C398,138 446,132 458,162 C464,174 456,190 452,190 C450,174 446,162 436,156 C422,152 410,158 401,170 Z" fill="url(#rph-hairDeep)" />
          <path d="M412,146 C424,138 440,140 449,150" fill="none" stroke="#34d399" stroke-width="2.5" stroke-linecap="round" opacity="0.55" />

          <!-- GLOWING E-READER TABLET -->
          <g transform="translate(332, 184) rotate(-24)" filter="url(#rph-magicHalo)">
            <rect x="0" y="0" width="32" height="44" rx="5" fill="#fef9c3" stroke="#fde047" stroke-width="2.5" />
            <rect x="4" y="5" width="24" height="32" rx="2" fill="#ffffff" />
          </g>
        </g>

        <!-- 6. MASKOT: logo Ruang Pustaka -->
        <g transform="translate(290, 96)" filter="url(#rph-magicHalo)"><g class="rph-float-a">
            <!-- Logo tengah: tunas animasi (partials/logo-sprout-animated.blade.php) -->
            <circle cx="30" cy="34" r="30" fill="#ECFDF5" stroke="#ffffff" stroke-width="2.5" />
            <circle cx="30" cy="34" r="26" fill="none" stroke="#8FC987" stroke-width="1.5" opacity=".7" />
            @include('partials.logo-sprout-animated', ['x' => 10, 'y' => 14, 'size' => 40])
        </g></g>

        <!-- 7. STUDY DESK & BOOKS (With Soft Bottom Fade Mask) -->
        <g mask="url(#rph-fadeBottomMask)">
          <!-- Desk Tabletop -->
          <polygon points="182,290 458,290 495,435 145,435" fill="url(#rph-deskTop)" filter="url(#rph-brushEdge)" />
          <!-- Warm golden bounce highlight in center of desk -->
          <ellipse cx="320" cy="320" rx="115" ry="40" fill="#fef08a" opacity="0.35" />

          <!-- Open Book Center (Pages Fluttering) -->
          <g transform="translate(232, 246)" filter="url(#rph-brushEdge)">
            <path d="M4,46 Q40,34 52,48 L52,18 Q36,4 0,18 Z" fill="#ffffff" stroke="#99f6e4" stroke-width="1.5" />
            <path d="M100,46 Q64,34 52,48 L52,18 Q68,4 104,18 Z" fill="#ecfdf5" stroke="#99f6e4" stroke-width="1.5" />
            <!-- Extra flipping sheets -->
            <path d="M52,48 Q42,6 18,0 Q38,16 52,18 Z" fill="#ffffff" />
            <path d="M52,48 Q46,12 28,6 Q44,20 52,18 Z" fill="#d1fae5" />
          </g>

          <!-- Blue/Emerald Hardcover Books Middle -->
          <g transform="translate(308, 250)" filter="url(#rph-brushEdge)">
            <polygon points="0,34 38,24 62,36 22,46" fill="url(#rph-bookEmerald)" />
            <polygon points="0,34 22,46 22,55 0,43" fill="#065f46" />
            <polygon points="22,46 62,36 62,45 22,55" fill="#ecfdf5" />
            <!-- Top Stacked Book -->
            <polygon points="4,22 40,12 64,24 26,34" fill="url(#rph-bookTeal)" />
            <polygon points="4,22 26,34 26,42 4,30" fill="#0f766e" />
            <polygon points="26,34 64,24 64,32 26,42" fill="#ffffff" />
          </g>

          <!-- Stack of White/Mint Paper & Books on Right -->
          <g transform="translate(362, 248)" filter="url(#rph-brushEdge)">
            <rect x="0" y="34" width="66" height="12" rx="3" fill="#059669" />
            <rect x="4" y="23" width="62" height="11" rx="2" fill="#ffffff" stroke="#a7f3d0" stroke-width="1" />
            <rect x="2" y="12" width="64" height="11" rx="2" fill="#ecfdf5" stroke="#6ee7b7" stroke-width="1" />
            <rect x="6" y="1" width="58" height="11" rx="2" fill="#ffffff" stroke="#a7f3d0" stroke-width="1" />
          </g>

          <!-- Foreground Left Emerald Notebook -->
          <g transform="translate(205, 314)" filter="url(#rph-brushEdge)">
            <polygon points="18,0 105,0 88,42 0,42" fill="url(#rph-bookEmerald)" />
            <polygon points="0,42 88,42 88,50 0,50" fill="#064e3b" />
            <polygon points="22,6 96,6 82,36 8,36" fill="#d1fae5" opacity="0.45" />
          </g>

          <!-- Foreground Right Open Notebook + Pen + Eraser -->
          <g transform="translate(330, 310)" filter="url(#rph-brushEdge)">
            <!-- Mint Eraser -->
            <polygon points="20,-10 38,-14 44,-4 26,0" fill="#a7f3d0" />
            <polygon points="20,-10 26,0 26,6 20,-4" fill="#34d399" />
            <!-- Open Lined Pages -->
            <polygon points="0,6 84,2 106,46 18,52" fill="#ffffff" />
            <line x1="16" y1="16" x2="78" y2="12" stroke="#99f6e4" stroke-width="2.5" stroke-linecap="round" />
            <line x1="20" y1="26" x2="84" y2="22" stroke="#99f6e4" stroke-width="2.5" stroke-linecap="round" />
            <line x1="24" y1="36" x2="88" y2="32" stroke="#99f6e4" stroke-width="2.5" stroke-linecap="round" />
            <!-- Tilted Pen -->
            <line x1="-12" y1="4" x2="18" y2="48" stroke="#047857" stroke-width="7" stroke-linecap="round" />
            <line x1="-12" y1="4" x2="18" y2="48" stroke="#fde047" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="2 36" />
          </g>

          <!-- Foreground Swirling Pages + Golden Speed Arc -->
          <g filter="url(#rph-brushEdge)">
            <path d="M128,312 Q165,288 195,315 Q162,330 128,312 Z" fill="#ecfdf5" opacity="0.9" />
            <path d="M148,342 Q180,326 204,350 Q174,360 148,342 Z" fill="#ffffff" opacity="0.88" />
            <path d="M435,312 Q470,295 496,322 Q466,336 435,312 Z" fill="#ffffff" opacity="0.9" />
            <path d="M425,358 C462,335 492,298 514,264" fill="none" stroke="#fde047" stroke-width="8" stroke-linecap="round" opacity="0.78" />
          </g>
        </g>

        <!-- 8. FOREGROUND GOLDEN LIGHT STREAMS + FLOATING E-BOOK COINS & MEDALLIONS -->
        <!-- Light rays connecting tablet to girl's hand -->
        <path d="M334,194 C308,185 288,186 270,188" fill="none" stroke="#fef08a" stroke-width="3.5" stroke-linecap="round" opacity="0.85" />
        <path d="M332,204 C312,202 296,204 282,208" fill="none" stroke="#fde047" stroke-width="2.5" stroke-linecap="round" opacity="0.75" />

        <!-- Badge 1: Top-Left Glowing XP Coin -->
        <g transform="translate(132, 92) rotate(-18)" filter="url(#rph-coinGlow)"><g class="rph-float-a">
          <ellipse cx="26" cy="17" rx="26" ry="17" fill="url(#rph-xpGreen)" stroke="#ecfccb" stroke-width="2.2" />
          <text x="26" y="23" text-anchor="middle" fill="#ffffff" font-size="16" font-weight="800" letter-spacing="0.5">XP</text>
        </g></g>

        <!-- Badge 2: Upper-Mid-Left Tilted XP Coin -->
        <g transform="translate(226, 108) rotate(14)" filter="url(#rph-coinGlow)"><g class="rph-float-b">
          <ellipse cx="19" cy="12" rx="19" ry="12" fill="url(#rph-xpGreen)" stroke="#ecfccb" stroke-width="1.8" />
          <text x="19" y="16" text-anchor="middle" fill="#ffffff" font-size="12" font-weight="800">XP</text>
        </g></g>

        <!-- Badge 3: Ornate Golden Book/Compass Medallion -->
        <g transform="translate(398, 66) rotate(18)" filter="url(#rph-coinGlow)"><g class="rph-float-b">
          <ellipse cx="22" cy="26" rx="21" ry="26" fill="url(#rph-goldMedallion)" stroke="#fef08a" stroke-width="2.5" />
          <path d="M22,8 L22,44 M10,20 L34,20 M10,32 L34,32 M14,12 L30,40 M30,12 L14,40"
                stroke="#fef08a" stroke-width="1.8" opacity="0.85" stroke-linecap="round" />
          <circle cx="22" cy="26" r="6" fill="#fef08a" />
        </g></g>

        <!-- Badge 4: Top-Right Small XP Coin -->
        <g transform="translate(496, 98) rotate(-15)" filter="url(#rph-coinGlow)"><g class="rph-float-a">
          <ellipse cx="18" cy="11" rx="18" ry="11" fill="url(#rph-xpGreen)" stroke="#ecfccb" stroke-width="1.8" />
          <text x="18" y="15" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="800">XP</text>
        </g></g>

        <!-- Badge 5: Left Green Ornate Pustaka Emblem -->
        <g transform="translate(174, 224) rotate(-20)" filter="url(#rph-coinGlow)"><g class="rph-float-b">
          <ellipse cx="22" cy="24" rx="21" ry="24" fill="url(#rph-xpGreen)" stroke="#fef08a" stroke-width="2.5" />
          <!-- Little open book icon inside -->
          <path d="M12,18 Q22,14 22,22 Q22,14 32,18 L32,31 Q22,27 22,33 Q22,27 12,31 Z" fill="#fef9c3" />
        </g></g>

        <!-- Badge 6: Right Emerald Crystal Bookmark Gem -->
        <g transform="translate(486, 198) rotate(16)" filter="url(#rph-coinGlow)"><g class="rph-float-a">
          <polygon points="22,0 40,14 34,42 10,42 4,14" fill="url(#rph-bookTeal)" stroke="#fef08a" stroke-width="2.5" />
          <polygon points="22,6 32,16 28,36 16,36 12,16" fill="#99f6e4" opacity="0.65" />
        </g></g>

        <!-- Badge 7: Bottom-Left Tilted XP Coin -->
        <g transform="translate(202, 344) rotate(56)" filter="url(#rph-coinGlow)"><g class="rph-float-a">
          <ellipse cx="21" cy="14" rx="21" ry="14" fill="url(#rph-xpGreen)" stroke="#ecfccb" stroke-width="2" />
          <text x="21" y="19" text-anchor="middle" fill="#ffffff" font-size="13" font-weight="800">XP</text>
        </g></g>

        <!-- 9. SPARKLES & MAGICAL BOKEH -->
        <g fill="#ffffff">
          <path d="M126,112 L129,119 L136,122 L129,125 L126,132 L123,125 L116,122 L123,119 Z" />
          <path d="M188,88 L190,93 L195,95 L190,97 L188,102 L186,97 L181,95 L186,93 Z" />
          <path d="M416,124 L419,131 L426,134 L419,137 L416,144 L413,137 L406,134 L413,131 Z" />
          <path d="M532,90 L534,96 L540,98 L534,100 L532,106 L530,100 L524,98 L530,96 Z" />
          <path d="M358,142 L360,147 L365,149 L360,151 L358,156 L356,151 L351,149 L356,147 Z" />
          <path d="M524,196 L526,202 L532,204 L526,206 L524,212 L522,206 L516,204 L522,202 Z" />
          <circle cx="284" cy="126" r="2.5" opacity="0.85" />
          <circle cx="366" cy="112" r="2" opacity="0.8" />
          <circle cx="468" cy="150" r="2.8" fill="#fef08a" opacity="0.9" />
          <circle cx="155" cy="195" r="2.2" fill="#fef08a" opacity="0.8" />
        </g>
      </svg>
    </div>

    <p class="rph-copy">&copy; {{ date('Y') }} Ruang Pustaka. All rights reserved.</p>
</aside>

<style>
    /* ===== Panel kiri login (semua kelas berawalan rph- agar tidak bentrok) ===== */
    .rph-panel {
        position: relative; display: none; flex-direction: column; align-items: stretch; justify-content: space-between; gap: 12px;
        width: 100%; height: 100%; min-height: 100vh; padding: 44px 48px 0; overflow: hidden; text-align: left; color: #fff;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        background:
            radial-gradient(70% 45% at 50% 78%, rgba(79, 143, 70, .38) 0%, transparent 70%),
            linear-gradient(165deg, #1F3D1B 0%, #173014 48%, #0F1714 100%);
    }
    @media (min-width: 1024px) { .rph-panel { display: flex; } }
    .rph-panel::before {
        content: ""; position: absolute; inset: 0; opacity: .07; pointer-events: none; z-index: 1;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .rph-panel::after { content: ""; position: absolute; width: 380px; height: 380px; right: -140px; top: 18%; border-radius: 50%; background: radial-gradient(closest-side, rgba(194, 142, 56, .20), transparent); filter: blur(10px); pointer-events: none; z-index: 1; }
    .rph-waves { position: absolute; left: 0; bottom: 0; width: 100%; height: 46%; pointer-events: none; z-index: 1; }
    .rph-head { position: relative; z-index: 3; display: flex; flex-direction: column; align-items: flex-start; gap: 14px; }
    .rph-head .rph-brand { margin-bottom: 8px; }
    .rph-brand { display: inline-flex; align-items: center; gap: 12px; color: #fff; text-decoration: none; }
    .rph-brand img { object-fit: contain; }
    .rph-logo { font-family: 'Fraunces', Georgia, serif; font-size: 2.4rem; font-weight: 800; line-height: .88; letter-spacing: -.02em; text-align: left; text-shadow: 0 4px 18px rgba(0, 0, 0, .25); }
    .rph-logo span { display: block; }
    .rph-l2 { display: inline-flex !important; align-items: baseline; gap: 4px; }
    .rph-l2::after { content: ""; display: inline-block; width: 26px; height: 3px; background: #C28E38; border-radius: 3px; transform: translateY(-2px); }
    .rph-tag { max-width: 520px; font-family: 'Fraunces', Georgia, serif; font-size: clamp(1.7rem, 2.6vw, 2.5rem); font-weight: 800; line-height: 1.15; letter-spacing: -.01em; color: #F4F7F6; }
    .rph-tag::after { content: ""; display: block; width: 64px; height: 4px; margin-top: 16px; border-radius: 4px; background: #C28E38; }
    .rph-sub { max-width: 420px; margin-top: -6px; font-size: .95rem; line-height: 1.6; color: #E2ECE9; }
    .rph-copy { position: absolute; z-index: 4; left: 48px; bottom: 16px; margin: 0; font-size: 12px; color: rgba(226, 236, 233, .7); }
    .rph-art { position: relative; z-index: 3; width: 112%; max-width: 720px; align-self: center; margin: 0 -6% -34px; transform: rotate(-1.5deg); }
    .rph-art svg { display: block; width: 100%; height: auto; overflow: visible; }
    @keyframes rphFloatA { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-6px) } }
    @keyframes rphFloatB { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(5px) } }
    .rph-float-a { animation: rphFloatA 4.5s ease-in-out infinite; }
    .rph-float-b { animation: rphFloatB 5.2s ease-in-out infinite; }
    @media (prefers-reduced-motion: reduce) { .rph-float-a, .rph-float-b { animation: none; } }
</style>