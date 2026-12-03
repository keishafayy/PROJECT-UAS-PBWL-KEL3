import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#D95D39',
                    50: '#FBEAE5',
                    100: '#F6D5CC',
                    200: '#EDAA99',
                    300: '#E47F66',
                    400: '#DC6A4F',
                    500: '#D95D39',
                    600: '#B84A2A',
                    700: '#933A21',
                    800: '#6E2B18',
                    900: '#491D10',
                },
                sage: {
                    DEFAULT: '#5C7A67',
                    50: '#EEF3F0',
                    100: '#DCE7E1',
                    200: '#B9CFC3',
                    300: '#96B7A5',
                    400: '#799381',
                    500: '#5C7A67',
                    600: '#4A6253',
                    700: '#384A3F',
                    800: '#26322A',
                    900: '#141A16',
                },
                cream: '#FAF8F5',
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                xl: '1rem',
                '2xl': '1.25rem',
            },
            boxShadow: {
                soft: '0 4px 20px -4px rgba(0,0,0,0.08)',
            },
        },
    },

    plugins: [forms],
};
EOF