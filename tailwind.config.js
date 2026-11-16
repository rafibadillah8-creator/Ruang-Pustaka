/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                serif: ['"Fraunces"', 'serif'],
            },
            colors: {
                // Teks utama: charcoal modern
                ink: {
                    900: '#1F2937',
                },
                // Hijau hutan (forest green) - warna aksen utama. Nama "wine" dipertahankan agar semua kelas lama tetap jalan.
                wine: {
                    50:  '#F1F7F4',
                    100: '#E2ECE9', // soft mint (warna sekunder)
                    200: '#C9DDC4',
                    300: '#9CC495',
                    400: '#6FA566',
                    500: '#4A8340',
                    600: '#3A6E33',
                    700: '#2D5A27', // aksen tombol/link
                    800: '#234A1F',
                    900: '#183615',
                    950: '#0F2410',
                },
                // Hijau terang untuk sorotan di atas latar gelap (nama "gold" dipertahankan)
                gold: {
                    50:  '#F1F8EF',
                    100: '#E0EFDC',
                    200: '#C6E2C0',
                    300: '#A9D6A1',
                    400: '#8FC987',
                    500: '#4F8F46',
                    600: '#2D5A27',
                },
                // Abu netral kehijauan menggantikan stone hangat
                stone: {
                    50:  '#F4F7F6',
                    100: '#E8EFEC',
                    200: '#D5E1DC',
                    300: '#BCCBC5',
                    400: '#8A9C96',
                    500: '#5F6F6A',
                    600: '#4B5A55',
                    700: '#374541',
                    800: '#1F2937',
                    900: '#111827',
                },
                // Alabaster: latar halaman
                parchment: '#F4F7F6',
            },
            boxShadow: {
                card: '0 1px 2px rgba(46,42,36,0.08), 0 8px 24px -12px rgba(46,42,36,0.22)',
            },
        },
    },
    plugins: [],
};