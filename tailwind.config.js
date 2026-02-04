export default {
  content: [
  "./resources/**/*.blade.php",
  "./resources/**/*.js",
],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui'],
      },
    },
  },
  plugins: [require('flowbite/plugin')],
}

