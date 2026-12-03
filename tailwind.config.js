import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Warna utama panel. Ganti skala ini untuk menyesuaikan brand proyek.
                primary: {
                    50: '#eef8ff',
                    100: '#d9eeff',
                    200: '#bce2ff',
                    300: '#8ed1ff',
                    400: '#59b6fb',
                    500: '#098dec',
                    600: '#0072c9',
                    700: '#005ba3',
                    800: '#064e86',
                    900: '#0b416f',
                },
            },
            keyframes: {
                'loading-bar': {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(300%)' },
                },
            },
            animation: {
                'loading-bar': 'loading-bar 1s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
