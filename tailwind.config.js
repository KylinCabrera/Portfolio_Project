/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class', // This is the magic line for Night Mode
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}