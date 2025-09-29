const defaultTheme = require('tailwindcss/defaultTheme');
const colors = require('tailwindcss/colors')

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
      './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
      './storage/framework/views/*.php',
      './resources/views/**/*.blade.php',
      "./resources/**/*.js"
  ],

  theme: {
    container: {
      center: true,
    },
    fontSize: {
      basic: '16px',
    },
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
        default: ['Inter'],
        botera: ['Botera-Regular'],
      },
      screens: {
        'tablet': {'max': '640px'},
        // => @media (min-width: 640px) { ... }
  
        'laptop': {'max': '1024px'},
        // => @media (min-width: 1024px) { ... }
  
        'desktop': {'max': '1280px'},
        // => @media (min-width: 1280px) { ... }
      },
      colors: {
        'primary-black': '#000',
        'primary-white': '#fff',
        'primary-grey': {
          50: '#F3F3F3',
          100: '#F6F6F6',
          150: '#C1C1C0',
          200: '#4F4F4F',
          300: '#5C5656'
        },
        'primary-orange': {
          50: '#FFA276',
          75: '#CEB372',
          100: '#FE7837',
          200: '#BC6A42',
          300: '#D5952A',
          400: '#86513A'
        },
        'primary-green': {
          400: '#475F47',
          300: '#718147',
          200: '#AAC660',
          100: '#D2DCB7',
          50: '#eef4df'
        }
      },
      safelist: [
        {
          pattern: /bg-primary-(orange|green)-(50|100|200|300|400|500)/,
        },
      ],
      content: {
        'approval': 'url("../../public/images/icons/icon-approval.png")',
        'plus': 'url("../../public/images/icons/icon-plus.png")',
        'springkle': 'url("../../public/images/icons/icon-springkle.png")',
      },
    },
  },

  plugins: [require('@tailwindcss/forms')],
};
