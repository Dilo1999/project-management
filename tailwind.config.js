import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/js/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // LITUS brand navy (wordmark) — primary
                brand: {
                    50: '#EEF2FC',
                    100: '#DCE3F8',
                    200: '#B9C7F0',
                    300: '#8CA2E3',
                    400: '#5A76CF',
                    500: '#3451B5',
                    600: '#1F3A9A',
                    700: '#152D85',
                    800: '#0D2577',
                    900: '#0A1B57',
                    950: '#071238',
                },
                // LITUS bird mark teal — accent
                accent: {
                    50: '#ECFBF8',
                    100: '#CFF5EE',
                    200: '#9FEADD',
                    300: '#64D8C6',
                    400: '#33C4AE',
                    500: '#20B8A0',
                    600: '#159581',
                    700: '#137768',
                    800: '#135F54',
                    900: '#134E46',
                },
                canvas: '#F4F6FA',
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                card: '0 1px 2px rgba(15,23,42,.04), 0 4px 16px rgba(15,23,42,.04)',
                'card-hover': '0 2px 4px rgba(15,23,42,.05), 0 12px 32px rgba(15,23,42,.08)',
                pop: '0 12px 40px rgba(15,23,42,.14)',
            },
        },
    },
    plugins: [],
};
