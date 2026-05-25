import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Win specificity over Bootstrap during coexistence
    important: true,

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            // ─── Typography ───────────────────────────────
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },

            // ─── Brand Colors (from custom.css :root) ─────
            colors: {
                brand: {
                    DEFAULT: '#EAB308',
                    dark: '#CA8A04',
                    light: '#FACC15',
                    50: '#FFFBEB',
                    100: '#FEF9C3',
                    200: '#FEF08A',
                    300: '#FDE047',
                    400: '#FACC15',
                    500: '#EAB308',
                    600: '#CA8A04',
                    700: '#A16207',
                    800: '#854D0E',
                    900: '#713F12',
                },
                secondary: '#FFD166',
                accent: '#EAB308',
                lavender: {
                    DEFAULT: '#C4B5FD',
                    light: '#E9DFFF',
                },
                dark: '#333333',
                // Semantic colors
                success: '#7ECBA1',
                warning: '#FFD166',
                danger: '#FF6B8A',
                info: '#87CEEB',
                // Header/Footer dark purple
                header: {
                    DEFAULT: '#4A3F5C',
                    light: '#5C4F6E',
                    dark: '#3D3350',
                    hover: '#4F4362',
                },
            },

            // ─── Border Radius ────────────────────────────
            borderRadius: {
                'sm': '0.75rem',
                'md': '1rem',
                'lg': '1.25rem',
                'xl': '1.5rem',
                '2xl': '2rem',
                '3xl': '2.5rem',
            },

            // ─── Box Shadows ──────────────────────────────
            boxShadow: {
                'soft-sm': '0 2px 8px 0 rgba(0, 0, 0, 0.04)',
                'soft-md': '0 6px 16px -2px rgba(0, 0, 0, 0.06), 0 3px 6px -2px rgba(0, 0, 0, 0.04)',
                'soft-lg': '0 12px 28px -4px rgba(0, 0, 0, 0.08), 0 6px 10px -3px rgba(0, 0, 0, 0.04)',
                'soft-xl': '0 24px 40px -8px rgba(0, 0, 0, 0.1), 0 12px 16px -6px rgba(0, 0, 0, 0.04)',
                'soft-2xl': '0 30px 60px -15px rgba(0, 0, 0, 0.12)',
                'brand': '0 16px 40px -8px rgba(234, 179, 8, 0.3)',
                'brand-sm': '0 4px 15px rgba(234, 179, 8, 0.25)',
                'brand-lg': '0 10px 30px rgba(234, 179, 8, 0.35)',
                'header': '0 4px 30px rgba(0, 0, 0, 0.15)',
                'header-scroll': '0 8px 40px rgba(0, 0, 0, 0.3)',
            },

            // ─── Background Gradients (as bg-gradient-*) ──
            backgroundImage: {
                'gradient-brand': 'linear-gradient(135deg, #FEF9C3 0%, #EAB308 50%, #FACC15 100%)',
                'gradient-brand-secondary': 'linear-gradient(135deg, #FFF4B8 0%, #FEF9C3 100%)',
                'gradient-brand-accent': 'linear-gradient(135deg, #FFECD2 0%, #FFF4B8 100%)',
                'gradient-header': 'linear-gradient(135deg, #4A3F5C 0%, #5C4F6E 50%, #4A3F5C 100%)',
                'gradient-header-scroll': 'linear-gradient(135deg, #3D3350 0%, #4F4362 50%, #3D3350 100%)',
                // Admin stat card gradients
                'gradient-purple': 'linear-gradient(135deg, #667EEA, #764BA2)',
                'gradient-green': 'linear-gradient(135deg, #11998E, #38EF7D)',
                'gradient-blue': 'linear-gradient(135deg, #4FACFE, #00F2FE)',
                'gradient-orange': 'linear-gradient(135deg, #F7971E, #FFD200)',
            },

            // ─── Transitions ──────────────────────────────
            transitionTimingFunction: {
                'bounce-in': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            transitionDuration: {
                '150': '150ms',
                '300': '300ms',
                '500': '500ms',
            },

            // ─── Z-Index ─────────────────────────────────
            zIndex: {
                'dropdown': '1000',
                'sticky': '1020',
                'fixed': '1030',
                'modal-backdrop': '1040',
                'modal': '1050',
                'popover': '1060',
                'tooltip': '1070',
                'toast': '9999',
            },

            // ─── Animations ──────────────────────────────
            keyframes: {
                'slide-up': {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'slide-down': {
                    '0%': { opacity: '0', transform: 'translateY(-10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'slide-in-right': {
                    '0%': { opacity: '0', transform: 'translateX(20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'bounce-soft': {
                    '0%, 20%, 53%, 80%, 100%': { transform: 'translate3d(0,0,0)' },
                    '40%, 43%': { transform: 'translate3d(0,-8px,0)' },
                    '70%': { transform: 'translate3d(0,-4px,0)' },
                    '90%': { transform: 'translate3d(0,-2px,0)' },
                },
            },
            animation: {
                'slide-up': 'slide-up 0.5s ease-out both',
                'slide-down': 'slide-down 0.3s ease-out both',
                'slide-in-right': 'slide-in-right 0.4s ease-out both',
                'fade-in': 'fade-in 0.3s ease-out both',
                'bounce-soft': 'bounce-soft 2s infinite',
            },
        },
    },

    plugins: [forms],
};
