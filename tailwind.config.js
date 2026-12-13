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
      },
    },
  },
  plugins: [],
};
