const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    fontSize: {
        'xxs':'.563rem',
        'xs': '.75rem',
        'sm': '.875rem',
        'tiny': '.875rem',
        'base': '1rem',
        'lg': '1.125rem',
        'xl': '1.25rem',
        '2xl': '1.5rem',
        '3xl': '1.875rem',
        '4xl': '2.25rem',
        '5xl': '3rem',
        '6xl': '4rem',
        '7xl': '5rem',
    },
    theme: {
        extend: {
            fontFamily: {
                sans: ['Rubik','Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                turquesa: {
                    50: '#d6f5f4',
                    100: '#aeeae9',
                    200: '#9ae5e4',
                    300: '#71dad9',
                    400: '#49d0ce',
                    500: '#31bdba',
                    600: '#2aa2a0',
                    700: '#258e8c',
                    800: '#1f7a78',
                    900: '#155150',
                },
            }
        },
        zIndex: {
            '0': 0,
            '10': 10,
            '20': 20,
            '30': 30,
            '40': 40,
            '50': 50,
            '25': 25,
            '60': 60,
            '70': 70,
            '75': 75,
            '80': 80,
            '90': 90,
            '100': 100,
            'auto': 'auto',
        },
        boxShadow: {
            sm: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
            DEFAULT: '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
            md: '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
            lg: '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
            xl: '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)','2xl': '0 25px 50px -12px rgba(0, 0, 0, 0.25)','3xl': '0 35px 60px -15px rgba(0, 0, 0, 0.3)',
            inner: 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.06)',
            none: 'none',
            outer: '0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19)', //6px 4px 6px 4px rgba(0, 0, 0, 0.1), 4px 2px 4px 2px rgba(0, 0, 0, 0.06)
        },
        backgroundColor: theme => ({
            ...theme('colors'),
            'plomo': '#666666',
            'gris': '#F2F2F2',
            'primary': '#3490dc',
            'secondary': '#ffed4a',
            'danger': '#e3342f',
            'muydebil': '#ffcc00',
            'debil': '#36b9cc',
            'normal': '#1cc88a',
            'fuerte': '#4e73df',
            'muyfuerte': '#e74a3b',
        }),
    },

    variants: {
        extend: {
            opacity: ['disabled'],
        },
    },


    plugins: [require('@tailwindcss/forms'), require('@tailwindcss/typography')],
};
