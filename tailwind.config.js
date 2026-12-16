import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                'navy-dark': '#070A12',
                'navy-primary': '#0B111E',
                'navy-card': '#131B2E',
                'cream-light': '#F4EFEA',
                'gold-primary': '#DFBE88',
                'gold-hover': '#C9A363',
                'charcoal-text': '#12161F',
            },
            fontFamily: {
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            backgroundImage: {
                'gold-gradient': 'linear-gradient(135deg, #E8CFA2 0%, #DFBE88 50%, #C9A363 100%)',
                'navy-radial': 'radial-gradient(circle at top right, rgba(223, 190, 136, 0.14), transparent 55%)',
            },
        },
    },

    plugins: [forms],
};
