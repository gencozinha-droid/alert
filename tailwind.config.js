import forms from '@tailwindcss/forms';

export default {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        alert: {
          primary: '#5F6F52',
          'primary-hover': '#4A5A3D',
        },
      },
    },
  },
  plugins: [forms],
}
