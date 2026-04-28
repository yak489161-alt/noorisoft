/** @type {import('tailwindcss').Config} */
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    darkMode: 'class',
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        container: {
            center: true,
            padding: {
                DEFAULT: '1.25rem',
                sm: '1.5rem',
                lg: '2rem',
            },
            screens: {
                '2xl': '1200px',
            },
        },
        extend: {
            colors: {
                ink: {
                    50:  '#f6f8fb',
                    100: '#eaeef5',
                    200: '#cfd7e6',
                    300: '#a6b3cc',
                    400: '#6f7f9e',
                    500: '#4b5a7a',
                    600: '#33405c',
                    700: '#222c44',
                    800: '#141b2e',
                    900: '#0b1020',
                    950: '#060a18',
                },
                brand: {
                    50:  '#ecf5ff',
                    100: '#d6e9ff',
                    200: '#add3ff',
                    300: '#7ab7ff',
                    400: '#4b9bff',
                    500: '#1f7cf7',
                    600: '#0f60d6',
                    700: '#0c4ba5',
                    800: '#0b3b7f',
                    900: '#0a2d60',
                },
                accent: {
                    400: '#22d3ee',
                    500: '#06b6d4',
                    600: '#0891b2',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                farsi: ['Estedad', 'Vazirmatn', '"Noto Naskh Arabic"', 'Tahoma', ...defaultTheme.fontFamily.sans],
                pashto: ['"Noto Naskh Arabic"', 'Estedad', 'Vazirmatn', 'Tahoma', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                'soft': '0 1px 2px rgba(11, 16, 32, 0.04), 0 8px 24px -8px rgba(11, 16, 32, 0.08)',
                'glow': '0 0 0 1px rgba(31, 124, 247, 0.2), 0 20px 60px -20px rgba(31, 124, 247, 0.35)',
                'panel': '0 1px 0 rgba(255,255,255,0.04) inset, 0 30px 80px -20px rgba(6, 10, 24, 0.45)',
            },
            backgroundImage: {
                'grid-light':
                    "linear-gradient(to right, rgba(15,23,42,0.06) 1px, transparent 1px), linear-gradient(to bottom, rgba(15,23,42,0.06) 1px, transparent 1px)",
                'grid-dark':
                    "linear-gradient(to right, rgba(148,163,184,0.08) 1px, transparent 1px), linear-gradient(to bottom, rgba(148,163,184,0.08) 1px, transparent 1px)",
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'pulse-slow': {
                    '0%, 100%': { opacity: '.9' },
                    '50%':     { opacity: '.55' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.7s ease-out both',
                'pulse-slow': 'pulse-slow 6s ease-in-out infinite',
            },
        },
    },
    plugins: [forms, typography],
};
