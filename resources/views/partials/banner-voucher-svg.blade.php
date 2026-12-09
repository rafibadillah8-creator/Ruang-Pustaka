{{-- Embed SVG Voucher (Hutan & Sungai) dari public/images/banner/voucher.svg sebagai latar bersih --}}
@php
    $vpRaw = '';
    $vpPath = public_path('images/banner/voucher.svg');
    if (is_file($vpPath)) {
        $vpRaw = (string) file_get_contents($vpPath);
        // Hapus script internal, teks statis, kartu statis, dan switcher agar konten dinamis voucher tampil bersih
        $vpRaw = preg_replace('/<script\b[^>]*>[\s\S]*?<\/script>/i', '', $vpRaw);
        $vpRaw = preg_replace('/<rect\s+id="vp-static-scrim"[^>]*\/>/i', '', $vpRaw);
        $vpRaw = preg_replace('/<g\s+id="vp-static-text"[\s\S]*?(?=<g\s+id="vp-static-card")/i', '', $vpRaw);
        $vpRaw = preg_replace('/<g\s+id="vp-static-card"[\s\S]*?(?=<g\s+id="vp-switcher")/i', '', $vpRaw);
        $vpRaw = preg_replace('/<g\s+id="vp-switcher"[\s\S]*?<\/g>\s*<\/g>\s*<\/svg>/i', "</g>\n</svg>", $vpRaw);
        // Hilangkan rx="12" pada clipPath agar pas mengikuti radius container banner
        $vpRaw = str_replace('<rect width="1200" height="450" rx="12"/>', '<rect width="1200" height="450"/>', $vpRaw);
        $vpRaw = preg_replace('/<svg\b([^>]*)>/', '<svg$1 class="rp-vp-svg" aria-hidden="true">', $vpRaw, 1);
    }
@endphp
{!! $vpRaw !!}
