import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: ['class'],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{vue,js,ts,jsx,tsx}',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Google Sans Flex Variable', 'Google Sans', ...defaultTheme.fontFamily.sans],
                serif: ['Google Sans Flex Variable', 'Google Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // shadcn base (existing components)
                background: 'hsl(var(--background))',
                foreground: 'hsl(var(--foreground))',
                card: {
                    DEFAULT: 'hsl(var(--card))',
                    foreground: 'hsl(var(--card-foreground))',
                },
                popover: {
                    DEFAULT: 'hsl(var(--popover))',
                    foreground: 'hsl(var(--popover-foreground))',
                },
                primary: {
                    DEFAULT: 'hsl(var(--primary))',
                    foreground: 'hsl(var(--primary-foreground))',
                },
                secondary: {
                    DEFAULT: 'hsl(var(--secondary))',
                    foreground: 'hsl(var(--secondary-foreground))',
                },
                muted: {
                    DEFAULT: 'hsl(var(--muted))',
                    foreground: 'hsl(var(--muted-foreground))',
                },
                accent: {
                    DEFAULT: 'hsl(var(--accent))',
                    foreground: 'hsl(var(--accent-foreground))',
                },
                destructive: {
                    DEFAULT: 'hsl(var(--destructive))',
                    foreground: 'hsl(var(--destructive-foreground))',
                },
                border: 'hsl(var(--border))',
                input: 'hsl(var(--input))',
                ring: 'hsl(var(--ring))',
                chart: {
                    1: 'hsl(var(--chart-1))',
                    2: 'hsl(var(--chart-2))',
                    3: 'hsl(var(--chart-3))',
                    4: 'hsl(var(--chart-4))',
                    5: 'hsl(var(--chart-5))',
                },
                sidebar: {
                    DEFAULT: 'hsl(var(--sidebar-background))',
                    foreground: 'hsl(var(--sidebar-foreground))',
                    primary: 'hsl(var(--sidebar-primary))',
                    'primary-foreground': 'hsl(var(--sidebar-primary-foreground))',
                    accent: 'hsl(var(--sidebar-accent))',
                    'accent-foreground': 'hsl(var(--sidebar-accent-foreground))',
                    border: 'hsl(var(--sidebar-border))',
                    ring: 'hsl(var(--sidebar-ring))',
                },
                // hairflystudio design tokens (DESIGN.md)
                espresso: '#2A1A12',
                walnut: '#5B290C',
                leather: '#82512F',
                brass: '#B88A44',
                linen: '#F6F0E8',
                sand: '#E6D8C6',
                paper: '#FFFBF5',
                // hairflystudio muted text (DESIGN.md: #706050)
                // Note: shadcn's muted (light gray bg) is kept separate above
                mutedText: '#706050',
                // status colors
                success: '#4F7A4A',
                error: '#A23B2A',
            },
            borderRadius: {
                lg: 'var(--radius)',
                md: 'calc(var(--radius) - 2px)',
                sm: 'calc(var(--radius) - 4px)',
                card: '12px',
                chip: '10px',
                pill: '9999px',
            },
            spacing: {
                screen: '20px',
                section: '24px',
                item: '12px',
            },
            fontSize: {
                'page-title': ['28px', { lineHeight: '34px' }],
                'section-title': ['20px', { lineHeight: '26px' }],
                body: ['16px', { lineHeight: '24px' }],
                label: ['15px', { lineHeight: '20px' }],
                caption: ['13px', { lineHeight: '18px' }],
                'booking-code': ['32px', { lineHeight: '40px' }],
            },
            maxWidth: {
                content: '480px',
            },
        },
    },
    plugins: [require('tailwindcss-animate')],
};
