/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./static_website/**/*.{html,js}"],
  theme: {
    extend: {
      colors: {
        "top-color": "#3d8036", // update to any accent you want
        heading: "#ffffff", // heading text color; change as needed
      },
    },
  },
  plugins: [],
};
