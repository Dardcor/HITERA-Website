/** @type {import('tailwindcss').Config} */
// Dikonversi dari tailwind.config.ts versi Next.js — token warna/radius/shadow sama persis.
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/View/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                background: {
                    primary: 'var(--bg-primary)',
                    secondary: 'var(--bg-secondary)',
                    card: 'var(--bg-card)',
                    'card-hover': 'var(--bg-card-hover)',
                },
                text: {
                    primary: 'var(--text-primary)',
                    secondary: 'var(--text-secondary)',
                    muted: 'var(--text-muted)',
                },
                accent: {
                    blue: 'var(--accent-blue)',
                    'blue-dim': 'var(--accent-blue-dim)',
                    green: 'var(--accent-green)',
                    'green-dim': 'var(--accent-green-dim)',
                    red: 'var(--accent-red)',
                    'red-dim': 'var(--accent-red-dim)',
                    yellow: 'var(--accent-yellow)',
                    'yellow-dim': 'var(--accent-yellow-dim)',
                },
                border: {
                    DEFAULT: 'var(--border)',
                    focus: 'var(--border-focus)',
                },
            },
            borderRadius: {
                DEFAULT: 'var(--radius)',
                sm: 'var(--radius-sm)',
            },
            boxShadow: {
                DEFAULT: 'var(--shadow)',
            },
        },
    },
    plugins: [],
};
