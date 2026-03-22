import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Lato', ...defaultTheme.fontFamily.sans],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                dark: {
                    900: '#0D1117',
                    800: '#161B27',
                    700: '#1E2A3A',
                },
                status: {
                    success: '#22C55E',
                    threat: '#EF4444',
                    warning: '#F59E0B',
                },
                accent: {
                    primary: '#3B82F6',
                    secondary: '#6366F1',
                },
                text: {
                    muted: '#94A3B8',
                    primary: '#F1F5F9',
                },
            },
            backgroundColor: {
                'glass': 'rgba(22, 27, 39, 0.75)',
            },
            backdropFilter: {
                'blur': 'blur(12px)',
            },
            boxShadow: {
                'glow-blue': 'inset 0 0 0 1px rgba(59, 130, 246, 0.5)',
                'glow-blue-inset': '0 0 20px rgba(59, 130, 246, 0.3)',
            },
            animation: {
                'pulse-glow': 'pulse-glow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'blink': 'blink 1s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'scan': 'scan 2s ease-in-out infinite',
                'glow-pulse': 'glow-pulse 3s ease-in-out infinite',
            },
            keyframes: {
                'pulse-glow': {
                    '0%, 100%': { boxShadow: '0 0 0px rgba(59, 130, 246, 0.4)' },
                    '50%': { boxShadow: '0 0 20px rgba(59, 130, 246, 0.8)' },
                },
                'blink': {
                    '0%, 49%': { opacity: '1' },
                    '50%, 100%': { opacity: '0' },
                },
                'scan': {
                    '0%, 100%': { transform: 'translateY(-100%)' },
                    '50%': { transform: 'translateY(100%)' },
                },
                'glow-pulse': {
                    '0%, 100%': {
                        'box-shadow': '0 0 5px rgba(59, 130, 246, 0.3), inset 0 0 0 1px rgba(59, 130, 246, 0.3)',
                    },
                    '50%': {
                        'box-shadow': '0 0 20px rgba(59, 130, 246, 0.6), inset 0 0 0 1px rgba(59, 130, 246, 0.6)',
                    },
                },
            },
            opacity: {
                '75': '0.75',
            },
        },
    },
    plugins: [],
};
