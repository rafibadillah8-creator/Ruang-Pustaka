{{-- Embed SVG Mercusuar dari public/images/banner/mercusuar.svg tanpa tombol switcher internal --}}
@php
    $msRaw = '';
    $msPath = public_path('images/banner/mercusuar.svg');
    if (is_file($msPath)) {
        $msRaw = (string) file_get_contents($msPath);
        // Hapus script internal dan tombol switcher agar latar banner bersih
        $msRaw = preg_replace('/<script\b[^>]*>[\s\S]*?<\/script>/i', '', $msRaw);
        $msRaw = preg_replace('/<g\s+id="ms-switcher"[\s\S]*?<\/g>\s*(?=<\/svg>)/i', '', $msRaw);
        // Pastikan atribut svg pas mengisi container banner
        $msRaw = preg_replace('/<svg\b([^>]*)>/', '<svg$1 class="rp-ms-svg" aria-hidden="true">', $msRaw, 1);
    }
@endphp
{!! $msRaw !!}
