/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './parts/**/*.{php,html}',
    './templates/**/*.html',
    './blocks/**/*.{php,js,jsx}',
    './src/**/*.{js,jsx}',
  ],
  theme: {
    extend: {
      colors: {
        'ntara-blue': '#5296C5',
        'charcoal': '#333333',
        'steel-gray': '#666666',
        'cloud-gray': '#E8E8E8',
      },
    },
  },
  plugins: [],
};
