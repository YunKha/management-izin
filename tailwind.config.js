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
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                mono: ['DM Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                navy: {
                    50:  '#f0f4ff',
                    100: '#dce6ff',
                    200: '#b4c8ff',
                    300: '#799fff',
                    400: '#3b6eff',
                    500: '#1e4db7',
                    600: '#1a3f9e',
                    700: '#152847',
                    800: '#0f1f3d',
                    900: '#0a1528',
                },
                brand: {
                    DEFAULT: '#1e4db7',
                    light:   '#2563eb',
                    dark:    '#1a3f9e',
                },
            },
            boxShadow: {
                'card':   '0 1px 3px 0 rgba(0,0,0,0.05), 0 4px 16px rgba(0,0,0,0.06)',
                'card-hover': '0 8px 24px rgba(0,0,0,0.1)',
                'blue':   '0 4px 14px rgba(37,99,235,0.35)',
                'green':  '0 4px 14px rgba(16,185,129,0.35)',
                'red':    '0 4px 14px rgba(239,68,68,0.35)',
            },
            borderRadius: {
                'xl2': '14px',
                'xl3': '18px',
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.4s ease forwards',
                'pulse-dot':  'pulseDot 2s infinite',
            },
            keyframes: {
                fadeInUp: {
                    '0%':   { opacity: '0', transform: 'translateY(14px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                pulseDot: {
                    '0%, 100%': { opacity: '1' },
                    '50%':      { opacity: '0.4' },
                },
            },
        },
    },
    plugins: [forms],
};