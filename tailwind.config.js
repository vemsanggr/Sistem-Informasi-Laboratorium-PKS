/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                forest: {
                    50: '#eef7f1',
                    100: '#d9ecdf',
                    500: '#25814e',
                    600: '#1d6b40',
                    700: '#185536',
                    900: '#123b28',
                },
                ink: '#17251f',
            },
            boxShadow: {
                panel: '0 8px 26px rgba(27, 55, 39, .055)',
            },
        },
    },
    plugins: [],
};
