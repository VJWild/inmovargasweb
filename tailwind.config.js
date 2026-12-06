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
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'inmo-navy': '#1A2849',  // Azul oscuro del texto "VARGAS"
                'inmo-blue': '#2B88C4',  // Azul claro de las olas
                'inmo-green': '#84CC16', // Verde de Gestión Inmobiliaria
                'inmo-gray': '#9CA3AF',  // Gris del texto "INMO"
            },
        },
    },
    plugins: [],
};
