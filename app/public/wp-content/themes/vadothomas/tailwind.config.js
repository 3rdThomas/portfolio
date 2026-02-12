/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
    './assets/js/**/*.js',
  ],
  theme: {
    extend: {
      maxWidth: {
        'site': '1440px',
      },
      padding: {
        'site': '80px',
      }
    },
  },
  plugins: [],
}
