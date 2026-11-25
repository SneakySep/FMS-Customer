<script>
    tailwind.config = {
        // dark: variants follow the <html>.dark class set by theme_toggle.js.
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    brand: {
                        blue: '#0066ff',
                        darkblue: '#0052cc',
                        navy: '#0C0C0D',
                        sidebar: '#08080A',
                        lightbg: '#f8fafc',
                    },
                    navy: {
                        50:  '#eef2ff',
                        100: '#e0e7ff',
                        200: '#c7d2fe',
                        700: '#1d2e6a',
                        800: '#152252',
                        900: '#121213',
                        950: '#0C0C0D',
                    }
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                }
            }
        }
    }
</script>
