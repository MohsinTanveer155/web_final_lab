import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Poppins', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#6366F1',
                    50: '#EEF2FF',
                    100: '#EDEBFF',
                },
                accent: {
                    DEFAULT: '#EC4899'
                }
            },
            container: {
                center: true,
                padding: '1rem',
            },
            boxShadow: {
                'soft-lg': '0 10px 25px rgba(2,6,23,0.08)'
            }
        },
    },

    plugins: [forms],
};
