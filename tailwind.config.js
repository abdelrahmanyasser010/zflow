export default {
  darkMode: 'class',
  content: ['./resources/**/*.{blade.php,js,vue}'],
  theme: {
    extend: {
      colors: {
        // brand = ZFlow navy/blue. Scale mirrors Tailwind blue (900 is the original #1E3A8A);
        // `dark` is ZFlow's custom deep navy used for hero/footer surfaces.
        brand: {
          DEFAULT: '#1E3A8A',
          dark: '#0F1E4A',
          50: '#EFF6FF',
          100: '#DBEAFE',
          200: '#BFDBFE',
          300: '#93C5FD',
          400: '#60A5FA',
          500: '#3B82F6',
          600: '#2563EB',
          700: '#1D4ED8',
          800: '#1E40AF',
          900: '#1E3A8A',
          950: '#172554',
        },
        // accent = cyan used for actions and highlights. Scale mirrors Tailwind cyan
        // (500 is the original #06B6D4).
        accent: {
          DEFAULT: '#06B6D4',
          50: '#ECFEFF',
          100: '#CFFAFE',
          200: '#A5F3FC',
          300: '#67E8F9',
          400: '#22D3EE',
          500: '#06B6D4',
          600: '#0891B2',
          700: '#0E7490',
          800: '#155E75',
          900: '#164E63',
          950: '#083344',
        },
        // ---- Semantic theme tokens (light/dark values live in app.css as
        // rgb channel variables; .dark on <html> switches them). ----
        surface: 'rgb(var(--c-page) / <alpha-value>)',          // page background
        card: 'rgb(var(--c-card) / <alpha-value>)',             // cards & panels
        elevated: 'rgb(var(--c-elevated) / <alpha-value>)',     // tinted surfaces, inputs, rails
        line: {
          DEFAULT: 'rgb(var(--c-border) / <alpha-value>)',     // refined borders
          soft: 'rgb(var(--c-border-soft) / <alpha-value>)',   // subtle dividers
        },
        heading: 'rgb(var(--c-heading) / <alpha-value>)',       // headings
        body: 'rgb(var(--c-body) / <alpha-value>)',              // body text
        muted: 'rgb(var(--c-muted) / <alpha-value>)',           // muted text
      },
      boxShadow: {
        soft: '0 1px 2px rgb(var(--c-shadow) / 0.05), 0 4px 12px rgb(var(--c-shadow) / 0.05)',
        lift: '0 16px 40px rgb(var(--c-shadow) / 0.22)',
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        arabic: ['"IBM Plex Sans Arabic"', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
