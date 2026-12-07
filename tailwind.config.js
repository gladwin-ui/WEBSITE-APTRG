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
        sans:    ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'], // teks
        display: ['"Space Grotesk"', '"Plus Jakarta Sans"', 'ui-sans-serif', 'sans-serif'], // judul
      },
      // Semua kelas transition* tanpa durasi/easing eksplisit ikut kurva halus ini (bawaan Tailwind 150ms terasa patah)
      transitionDuration: { DEFAULT: '350ms' },
      transitionTimingFunction: {
        DEFAULT: 'cubic-bezier(.22,1,.36,1)',
        out: 'cubic-bezier(.22,1,.36,1)',
        'in-out': 'cubic-bezier(.65,0,.35,1)',
      },
      colors: {
        primary: {
          DEFAULT: '#C1121F', // merah utama (button, aksen, heading bar)
          dark:    '#8E0D17', // hover / state aktif
          light:   '#F7E4E6', // background section lembut (flat, bukan gradient)
        },
        ink:  '#111111',      // teks utama
        body: '#4B4B4B',      // teks paragraf
        line: '#E5E5E5',      // border / divider
        surface: '#FFFFFF',   // background kartu
        canvas:  '#F7F7F7',   // background section abu netral
      },
    },
  },
  plugins: [],
}
