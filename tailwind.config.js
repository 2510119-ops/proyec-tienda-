import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                // Verde menta: acción de compra (incentiva el clic).
                menta: {
                    50: '#F0FDF6', 100: '#DAFBEA', 200: '#B7F4D6', 300: '#86E9BB',
                    400: '#4FD79C', 500: '#27BC81', 600: '#189868', 700: '#157854',
                    800: '#145F45', 900: '#114E3A', 950: '#052E21',
                },
                // Azul pastel: confianza y marca.
                cielo: {
                    50: '#F0F7FF', 100: '#DFEDFF', 200: '#C5DFFF', 300: '#9EC9FF',
                    400: '#6FA9FC', 500: '#4A87F2', 600: '#3167DE', 700: '#2952B6',
                    800: '#274692', 900: '#263D74', 950: '#1A2746',
                },
                // Lila: acentos y novedades.
                lila: {
                    50: '#F8F6FF', 100: '#F1ECFF', 200: '#E4DBFF', 300: '#CDBDFF',
                    400: '#B096FE', 500: '#946FF7', 600: '#7F4FEA', 700: '#6D3CCE',
                    800: '#5B33A8', 900: '#4B2C86', 950: '#2E1A57',
                },
                // Durazno: descuentos y urgencia suave.
                durazno: {
                    50: '#FFF7F3', 100: '#FFEDE5', 200: '#FFD8C7', 300: '#FFBB9F',
                    400: '#FF9366', 500: '#FB6E38', 600: '#E9511B', 700: '#C13D14',
                    800: '#9A3416', 900: '#7C2F16', 950: '#431407',
                },
                // Superficies del modo oscuro (azul grisáceo, no negro puro).
                tinta: {
                    50: '#F6F7FA', 100: '#EBEEF4', 200: '#D8DEEA', 300: '#B4BECF',
                    400: '#8593A9', 500: '#5F6D85', 600: '#47536A', 700: '#2A3242',
                    800: '#1C2331', 900: '#141A26', 950: '#0C111B',
                },
                // Fondo pastel muy suave: no cansa la vista en sesiones largas.
                crema: '#F5F8FD',
            },

            boxShadow: {
                suave: '0 4px 20px -4px rgba(38, 61, 116, 0.10), 0 2px 8px -2px rgba(38, 61, 116, 0.06)',
                elevada: '0 18px 40px -12px rgba(38, 61, 116, 0.22)',
            },

            keyframes: {
                aparecer: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },

            animation: {
                aparecer: 'aparecer .5s ease-out both',
            },
        },
    },

    plugins: [forms],
};
