<?php
/**
 * Tailwind runtime config.
 *
 * Colours point at the CSS custom properties in assets/css/tokens.css, so a
 * component is authored once and both themes resolve through html.dark.
 * Never add a raw hex here: if a value is missing, add a token instead.
 *
 * Opacity modifiers (`bg-action/10`) do not work on hex-valued variables with
 * the Play CDN. Use the HSL triplet where a tint is needed:
 *   bg-[hsl(var(--c-action-hsl)/.08)]
 */
?>
<script>
    tailwind.config = {
        // dark: variants follow the <html>.dark class set by theme_toggle.js.
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    canvas:  'var(--c-canvas)',
                    surface: 'var(--c-surface)',
                    inset:   'var(--c-inset)',

                    line: {
                        DEFAULT: 'var(--c-border)',
                        subtle:  'var(--c-border-subtle)',
                        strong:  'var(--c-border-strong)',
                    },

                    ink: {
                        DEFAULT: 'var(--c-text)',
                        mid:     'var(--c-text-2)',
                        muted:   'var(--c-text-muted)',
                        faint:   'var(--c-text-faint)',
                    },

                    action: {
                        DEFAULT: 'var(--c-action)',
                        hover:   'var(--c-action-hover)',
                        text:    'var(--c-action-text)',
                        soft:    'var(--c-action-soft)',
                    },

                    ok:   { bg: 'var(--c-ok-bg)',   fg: 'var(--c-ok-fg)',   bd: 'var(--c-ok-bd)',   dot: 'var(--c-ok-dot)' },
                    info: { bg: 'var(--c-info-bg)', fg: 'var(--c-info-fg)', bd: 'var(--c-info-bd)', dot: 'var(--c-info-dot)' },
                    warn: { bg: 'var(--c-warn-bg)', fg: 'var(--c-warn-fg)', bd: 'var(--c-warn-bd)', dot: 'var(--c-warn-dot)' },
                    crit: { bg: 'var(--c-crit-bg)', fg: 'var(--c-crit-fg)', bd: 'var(--c-crit-bd)', dot: 'var(--c-crit-dot)' },
                    neut: { bg: 'var(--c-neut-bg)', fg: 'var(--c-neut-fg)', bd: 'var(--c-neut-bd)', dot: 'var(--c-neut-dot)' },

                    // Legacy aliases still referenced by untouched admin markup.
                    brand: {
                        blue:     'var(--c-action)',
                        darkblue: 'var(--c-action-hover)',
                        navy:     'var(--c-chrome)',
                        sidebar:  'var(--c-chrome)',
                        lightbg:  'var(--c-canvas)',
                    },
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
            }
        }
    }
</script>
