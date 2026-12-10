/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/**/*.blade.php', './resources/**/*.js'],
    theme: {
        extend: {
            colors: {
                ivory: '#F8F5ED',
                forest: '#234B3B',
                sage: '#A8B99A',
                terracotta: '#C56E4A',
                charcoal: '#242923',
            },
            fontFamily: {
                sans: ['DM Sans', 'sans-serif'],
                editorial: ['Playfair Display', 'serif'],
            },
        },
    },
    plugins: [],
};
