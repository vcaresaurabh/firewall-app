import plugin from 'tailwindcss/plugin';

/*
 * LIVE-VERSION Tailwind config.
 * Every colour family the views use is remapped to the Apple-HIG tokens in
 * resources/css/live/tokens.css, so existing classes (text-slate-400, bg-emerald-400,
 * border-slate-800/50, bg-cyan-500/5 …) follow the light / dark theme with no markup change.
 *
 *   cyan, blue  → accent (#0091FF dark / #0088FF light)     sky → cyan      teal → teal
 *   emerald, green, lime → green    yellow, amber → yellow    orange → orange
 *   red, rose → red    pink → pink    violet, indigo → indigo    purple, fuchsia → purple
 *   slate, gray, zinc, neutral, stone → Apple greys (see NEUTRAL_* below)
 *   text-white → ink (#FFF dark / #1D1D1F light); text-on-color = always #FFF (labels on filled buttons)
 *
 * text-* uses the AA-safe "-text" shade of each tone; bg/border/ring/gradients use the base tone.
 * Opacity modifiers work (/5, /30 …): colours are rgb(var(--x-rgb) / <alpha-value>).
 * Table and rules: docs/live-reskin.md.
 */

const SHADES = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950];
const rgb = (token) => `rgb(var(--${token}-rgb) / <alpha-value>)`;
const flat = (token) => Object.fromEntries(SHADES.map((s) => [s, rgb(token)]));
const ramp = (map) => Object.fromEntries(Object.entries(map).map(([s, token]) => [s, rgb(token)]));

const TONES = {
    cyan: 'accent', blue: 'accent', sky: 'cyan', teal: 'teal',
    emerald: 'green', green: 'green', lime: 'green',
    yellow: 'yellow', amber: 'yellow', orange: 'orange',
    red: 'red', rose: 'red', pink: 'pink',
    violet: 'indigo', indigo: 'indigo', purple: 'purple', fuchsia: 'purple',
};
const NEUTRALS = ['slate', 'gray', 'zinc', 'neutral', 'stone'];

// Neutral ramp by contrast with the page (the live UI is dark-first: 100 = near ink, 900 = near page).
const NEUTRAL_BG = { 50: 'ink', 100: 'ink', 200: 'ink-soft', 300: 'ink-soft', 400: 'ink2', 500: 'ink3-text', 600: 'gray2', 700: 'gray4', 800: 'track', 900: 'surface2', 950: 'bg' };
const NEUTRAL_TEXT = { 50: 'ink', 100: 'ink', 200: 'ink', 300: 'ink-soft', 400: 'ink2', 500: 'ink3-text', 600: 'ink3-text', 700: 'ink3-text', 800: 'ink3-text', 900: 'ink3-text', 950: 'ink3-text' };
const NEUTRAL_BORDER = { ...NEUTRAL_BG, 600: 'sep', 700: 'sep', 800: 'sep', 900: 'gray5', 950: 'gray6' };

const colors = {}, textColor = {}, borderColor = {};
for (const [family, tone] of Object.entries(TONES)) {
    colors[family] = flat(tone);
    textColor[family] = flat(`${tone}-text`);
}
for (const family of NEUTRALS) {
    colors[family] = ramp(NEUTRAL_BG);
    textColor[family] = ramp(NEUTRAL_TEXT);
    borderColor[family] = ramp(NEUTRAL_BORDER);
}

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    // dark: / light: variants follow <html data-theme> (set before first paint)
    darkMode: ['selector', '[data-theme="dark"]'],
    theme: {
        extend: {
            fontFamily: {
                sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"SF Pro Display"', 'Inter', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                display: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"SF Pro Text"', 'Inter', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                mono: ['ui-monospace', '"SF Mono"', 'SFMono-Regular', 'Menlo', 'Consolas', '"Liberation Mono"', 'monospace'],
            },
            colors: {
                ...colors,
                // Semantic names (prefer these in new markup)
                ink: { DEFAULT: rgb('ink'), 2: rgb('ink2'), 3: rgb('ink3-text'), soft: rgb('ink-soft') },
                page: rgb('bg'),
                surface: { DEFAULT: rgb('card-solid'), 2: rgb('surface2') },
                track: rgb('track'),
                sep: rgb('sep'),
                'on-color': '#FFFFFF',
                tone: {
                    accent: rgb('accent'), cyan: rgb('cyan'), teal: rgb('teal'), green: rgb('green'), yellow: rgb('yellow'),
                    orange: rgb('orange'), red: rgb('red'), pink: rgb('pink'), indigo: rgb('indigo'), purple: rgb('purple'),
                },
                // Legacy custom colours of this config, kept and re-pointed
                dark: { 900: rgb('bg'), 800: rgb('card-solid'), 700: rgb('surface2') },
                status: { success: rgb('green'), threat: rgb('red'), warning: rgb('orange') },
                accent: { DEFAULT: rgb('accent'), primary: rgb('accent'), secondary: rgb('indigo') },
                text: { muted: rgb('ink2'), primary: rgb('ink') },
            },
            textColor: {
                ...textColor,
                white: rgb('ink'),
                accent: { DEFAULT: rgb('accent-text'), primary: rgb('accent-text'), secondary: rgb('indigo-text') },
                tone: {
                    accent: rgb('accent-text'), cyan: rgb('cyan-text'), teal: rgb('teal-text'), green: rgb('green-text'), yellow: rgb('yellow-text'),
                    orange: rgb('orange-text'), red: rgb('red-text'), pink: rgb('pink-text'), indigo: rgb('indigo-text'), purple: rgb('purple-text'),
                },
            },
            borderColor: {
                ...borderColor,
                DEFAULT: 'var(--line)',
                card: 'var(--card-border)',
                line: 'var(--line)',
            },
            backgroundColor: {
                glass: 'var(--card)',
                card: 'var(--card)',
                inset: 'var(--inset)',
            },
            boxShadow: {
                card: 'var(--card-shadow)',
                'card-hover': 'var(--card-shadow-hover)',
                tile: 'var(--tile-depth)',
                'glow-blue': 'inset 0 0 0 1px rgb(var(--accent-rgb) / 0.5)',
                'glow-blue-inset': '0 0 20px rgb(var(--accent-rgb) / 0.3)',
            },
            transitionTimingFunction: {
                apple: 'cubic-bezier(0.22, 1, 0.36, 1)',
                pop: 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            animation: {
                'pulse-glow': 'pulse-glow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'blink': 'blink 1s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'scan': 'scan 2s ease-in-out infinite',
                'glow-pulse': 'glow-pulse 3s ease-in-out infinite',
            },
            keyframes: {
                'pulse-glow': {
                    '0%, 100%': { boxShadow: '0 0 0px rgb(var(--accent-rgb) / 0.3)' },
                    '50%': { boxShadow: '0 0 14px rgb(var(--accent-rgb) / 0.5)' },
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
                    '0%, 100%': { 'box-shadow': '0 0 4px rgb(var(--accent-rgb) / 0.2), inset 0 0 0 1px rgb(var(--accent-rgb) / 0.25)' },
                    '50%': { 'box-shadow': '0 0 14px rgb(var(--accent-rgb) / 0.4), inset 0 0 0 1px rgb(var(--accent-rgb) / 0.45)' },
                },
            },
            opacity: {
                '75': '0.75',
            },
        },
    },
    plugins: [
        plugin(({ addVariant }) => {
            addVariant('light', ':is([data-theme="light"] &)');
        }),
    ],
};
