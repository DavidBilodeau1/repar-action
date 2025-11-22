import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#f0f9f0',
                    100: '#daf2da',
                    200: '#b8e5b8',
                    300: '#8dd38d',
                    400: '#5fb85f',
                    500: '#288b28',  // Main primary color
                    600: '#207020',
                    700: '#1a5a1a',
                    800: '#164816',
                    900: '#123b12',
                    950: '#082108',
                },
                secondary: {
                    50: '#f6f7f6',
                    100: '#e3e7e3',
                    200: '#c7cfc7',
                    300: '#a5b3a5',
                    400: '#8da18a',  // Main secondary color
                    500: '#6d826a',
                    600: '#566854',
                    700: '#465446',
                    800: '#3a463a',
                    900: '#323b32',
                    950: '#1a201a',
                },
            },
        },
    },

    plugins: [forms, typography],
};
