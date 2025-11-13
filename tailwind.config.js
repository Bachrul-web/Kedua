import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./resources/views/welcome-split.blade.php",
  ],
  theme: {
    extend: {
      colors: {
        // warna khusus portal (opsional)
        kaling: '#4f46e5',   // indigo-600
        pkk: '#ec4899',      // pink-600
      },
    },
  },
  plugins: [forms],
}