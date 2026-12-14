/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './index.php',
    './includes/**/*.php',
    './assets/js/main.js',
    './assets/js/code-generator.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Outfit', 'sans-serif'],
        heading: ['Space Grotesk', 'sans-serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      colors: {
        slate: {
          950: '#0f172a',
        },
        gold: {
          light: '#F3D27A',
          main: '#E5B85B',
          dark: '#B88933',
          surface: 'rgba(229, 184, 91, 0.12)',
          line: 'rgba(229, 184, 91, 0.34)',
        },
      },
    },
  },
  plugins: [],
};
