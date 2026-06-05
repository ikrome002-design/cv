/** @type {import('tailwindcss').Config} */
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    darkMode: 'class',
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{js,ts,vue}',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: [
                    'Inter',
                    'ui-sans-serif',
                    'system-ui',
                    '-apple-system',
                    'Segoe UI',
                    'Roboto',
                    'Helvetica Neue',
                    'Arial',
                    'sans-serif',
                ],
                mono: [
                    'JetBrains Mono',
                    'ui-monospace',
                    'SFMono-Regular',
                    'Menlo',
                    'Monaco',
                    'Consolas',
                    'Liberation Mono',
                    'Courier New',
                    'monospace',
                ],
            },
            colors: {
                accent: {
                    DEFAULT: '#22d3ee',
                    50: '#ecfeff',
                    100: '#cffafe',
                    200: '#a5f3fc',
                    300: '#67e8f9',
                    400: '#22d3ee',
                    500: '#06b6d4',
                    600: '#0891b2',
                    700: '#0e7490',
                    800: '#155e75',
                    900: '#164e63',
                    950: '#083344',
                },
                ink: {
                    DEFAULT: '#0b1020',
                    deep: '#05070f',
                    soft: '#10172a',
                    line: '#1f2a44',
                },
            },
            backgroundImage: {
                'hero-radial':
                    'radial-gradient(ellipse 80% 60% at 70% 20%, rgba(34,211,238,0.18), transparent 60%), radial-gradient(ellipse 70% 60% at 20% 80%, rgba(99,102,241,0.18), transparent 60%)',
                'grid-faint':
                    'linear-gradient(rgba(148,163,184,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,0.06) 1px, transparent 1px)',
            },
            backgroundSize: {
                'grid-32': '32px 32px',
            },
            boxShadow: {
                'glow-accent':
                    '0 0 0 1px rgba(34,211,238,0.4), 0 10px 50px -10px rgba(34,211,238,0.35), 0 0 80px -20px rgba(99,102,241,0.45)',
            },
            keyframes: {
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'pulse-ring': {
                    '0%, 100%': { boxShadow: '0 0 0 0 rgba(34,211,238,0.45)' },
                    '50%': { boxShadow: '0 0 0 12px rgba(34,211,238,0)' },
                },
            },
            animation: {
                'fade-in-up': 'fade-in-up 700ms cubic-bezier(0.22, 1, 0.36, 1) both',
                'pulse-ring': 'pulse-ring 3.5s ease-in-out infinite',
            },
        },
    },
    plugins: [forms, typography],
};
