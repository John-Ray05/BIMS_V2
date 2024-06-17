const defaultTheme = require("tailwindcss/defaultTheme");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            screens: { 'sm-custom': '900px', 'sm-custom1': '500px', 'custom': '500px', 'custom-sm': '200px', 'custom-sm1': '500px',
            },
            letterSpacing: {
            'custom': '5px', // Custom letter-spacing
            }
        },
    },

    plugins: [
        require("@tailwindcss/forms"),
    ],

    darkMode: 'class'
};
