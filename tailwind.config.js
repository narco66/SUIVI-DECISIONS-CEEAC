import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    // Safelist pour les classes générées dynamiquement via Blade ({{ $var }})
    safelist: [
        // Backgrounds
        { pattern: /^bg-ceeac-(blue|green|yellow|red|silver)$/ },
        { pattern: /^bg-ceeac-blue-(dark|mid|pale)$/ },
        { pattern: /^bg-ceeac-(green|yellow|red)-pale$/ },
        { pattern: /^bg-ceeac-(blue|green|yellow|red)$/, variants: ['hover', 'group-hover'] },
        { pattern: /^bg-ceeac-blue-(dark|mid|pale)$/, variants: ['hover', 'group-hover'] },
        // Textes
        { pattern: /^text-ceeac-(blue|green|yellow|red)$/ },
        { pattern: /^text-ceeac-blue-(dark|mid)$/ },
        { pattern: /^text-ceeac-(blue|green|yellow|red)$/, variants: ['hover', 'group-hover'] },
        // Bordures
        { pattern: /^border-ceeac-(blue|green|yellow|red)$/ },
        { pattern: /^border-ceeac-blue-(dark|mid|pale)$/ },
        // Groupes hover
        'group-hover:text-white',
        'group-hover:bg-ceeac-blue',
        'group-hover:bg-ceeac-green',
        'group-hover:bg-ceeac-yellow',
        'group-hover:text-ceeac-blue',
        'group-hover:text-ceeac-green',
        'group-hover:text-ceeac-yellow',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },

            colors: {
                // ── Bleu institutionnel CEEAC ──────────────────────
                'ceeac-blue': {
                    DEFAULT: '#003F87',
                    dark:    '#00296B',
                    mid:     '#1A5CAD',
                    pale:    '#E8EEF8',
                },
                // ── Vert CEEAC ─────────────────────────────────────
                'ceeac-green': {
                    DEFAULT: '#2E7D32',
                    pale:    '#E8F5E9',
                },
                // ── Jaune CEEAC ────────────────────────────────────
                'ceeac-yellow': {
                    DEFAULT: '#F9A825',
                    pale:    '#FFF8E1',
                },
                // ── Rouge CEEAC ────────────────────────────────────
                'ceeac-red': {
                    DEFAULT: '#C62828',
                    pale:    '#FFEBEE',
                },
                // ── Gris institutionnel ────────────────────────────
                'ceeac-silver': '#F5F7FA',
            },

            boxShadow: {
                'ceeac': '0 4px 24px rgba(0, 63, 135, 0.10)',
                'ceeac-lg': '0 8px 40px rgba(0, 63, 135, 0.15)',
            },
        },
    },

    plugins: [forms],
};
