import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    plum: '#2B1224',          // Text primary, dark backgrounds (contrast on cream > 13:1)
                    'plum-deep': '#4A1D3A',     // Dark accent background
                    'plum-dark': '#1F0B19',     // Footer deepest background
                    secondary: '#5A3A47',      // Text secondary (contrast on cream > 7:1)
                    muted: '#785161',          // Text muted (contrast on cream ~ 4.9:1)
                    cream: '#FFF8F4',          // Luxury cream page background
                    'cream-text': '#FFF1E6',    // High-contrast text on dark plum backgrounds
                    blush: '#FFE9F0',          // Soft blush background / card tint
                    border: '#F0CFD9',         // Subtle luxury card border
                    rose: '#B0455F',           // High-contrast rose gold for small text / accents (>= 4.5:1)
                    'rose-deco': '#D4748B',    // Decorative rose gold borders/lines
                    gold: '#8A6200',           // Dark gold for text on light backgrounds (>= 5.5:1)
                    'gold-light': '#E7C873',   // Light gold for text on dark backgrounds (>= 9.8:1)
                    'btn-start': '#C2185B',    // High-contrast primary button gradient start
                    'btn-end': '#8E2457',      // High-contrast primary button gradient end
                    'btn-hover-start': '#A2134B',
                    'btn-hover-end': '#731A45',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                'serif-luxury': ['"Playfair Display"', 'serif'],
            },
            boxShadow: {
                'luxury-sm': '0 4px 14px rgba(43, 18, 36, 0.05)',
                'luxury-md': '0 10px 30px rgba(43, 18, 36, 0.06)',
                'luxury-lg': '0 16px 36px rgba(43, 18, 36, 0.1)',
                'luxury-gold': '0 6px 20px rgba(138, 98, 0, 0.25)',
            },
        },
    },

    plugins: [forms],
};
