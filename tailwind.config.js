import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                heading: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#EDF6F8',
                    100: '#D4EAEF',
                    200: '#A9D4DF',
                    300: '#78B7C6',
                    400: '#3D9AB1',
                    500: '#0A8AA9',
                    600: '#077A97',
                    700: '#095E70',
                    800: '#074B5A',
                    900: '#053A46',
                    950: '#03252E',
                }
            },
            keyframes: {
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                }
            },
            animation: {
                shimmer: 'shimmer 1.5s infinite',
            }
        },
    },

    plugins: [forms],
};
