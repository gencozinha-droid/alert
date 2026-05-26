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
          primary: '#5E7C8D',
          'primary-hover': '#4D6977',
          'primary-light': '#6B8C9D',
        },
        inst: {
          bg:        '#F4F1EC',
          'bg-2':    '#ECE7E1',
          'bg-3':    '#E7E2DB',
          'bg-4':    '#DDD6CE',
          sidebar:   '#EEE7DF',
          'sidebar-2':'#E5DDD4',
          'sidebar-3':'#D8CEC3',
          text:      '#4A4744',
          'text-2':  '#5B5752',
          'text-3':  '#4E4A46',
          icon:      '#6A7D8F',
          'card-blue':'#7A97A8',
          'card-blue-2':'#8AA9BA',
          'card-green':'#7E9F8B',
          'card-green-2':'#8EAF9A',
          'card-orange':'#C89A62',
          'card-orange-2':'#D5A874',
          'card-red':  '#B9786F',
          'card-red-2':'#C8877E',
          footer:    '#E7E1DA',
          'footer-2':'#D8CEC3',
        },
      },
      backdropBlur: {
        xs: '2px',
      },
    },
  },
  plugins: [forms],
}
