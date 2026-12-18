/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./index.html', './assets/js/**/*.js'],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        heading: ['Outfit', 'Inter', 'system-ui', 'sans-serif'],
      },
      colors: {
        ink: '#0a0a0a',
        card: '#121212',
        line: '#1f1f1f',
      },
      boxShadow: {
        glow: '0 0 24px -6px rgba(245, 158, 11, 0.35)',
      },
    },
  },
  plugins: [],
};
