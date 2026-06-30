/** @type {import('tailwindcss').Config} */

const colors = require('tailwindcss/colors')
const theme = require('tailwindcss/defaultTheme')
const plugin = require('tailwindcss/plugin')

const screens = ['sm', 'md', 'lg', 'xl', 'left', 'max-sm', 'max-md', 'max-lg', 'max-xl', 'max-left']
const letters = 'abcdefghijklmnopqrstuvwxyz'.split('');

export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        './vendor/awcodes/filament-tiptap-editor/resources/**/*.blade.php',
    ],
    safelist: [
        'bg-error-light',
        ...[...Array(10).keys()].flatMap(
            size => screens.flatMap(
                screen => [`${screen}:col-span-${size}`, `${screen}:grid-x-${size}`, `${screen}:flex-x-${size}`]
            ).concat([`col-span-${size}`, `grid-x-${size}`])
        ),
        ...screens.flatMap(i => [`${i}:flex`, `${i}:grid`, `${i}:hidden`]),
        'opacity-50',
        'opacity-100',
        'cursor-not-allowed',
    ],
    theme: {
        container: {
            center: true,
            padding: {
                DEFAULT: '1rem',
            },
        },
        extend: {
            animation: {
                'wiggle': 'wiggle 3s linear infinite',
            },
            colors: {
                'error': {
                    'lightest': colors.rose[100],
                    'light': colors.rose[200],
                    'dark': colors.rose[500]
                },
                'red': colors.red,
                'main': '#AE0D36',
                'secondary': colors.teal[700],
                'stone': {
                    lightest: colors.stone[100],
                    light: colors.stone[300],
                    DEFAULT: colors.stone[500],
                    dark: colors.stone[700]
                },
                'success': {
                    lightest: colors.green[100],
                    DEFAULT: colors.green[700]
                },
                'breezy': {
                    light: colors.slate[200],
                    DEFAULT: colors.slate[300],
                    dark: colors.slate[600]
                }
            },
            flex: {
                '0': '0 0 auto'
            },
            blur: {
                xs: '2px',
            },
            boxShadow: {
                'full': '0px 4px 16px rgba(17,17,26,0.1),0px 8px 24px rgba(17,17,26,0.1),0px 16px 56px rgba(17,17,26,0.1)',

            },
            height: {
                '1em': '1em',
                '3/4em': '0.75em',
                '0%': '0%'
            },
            fontSize: {
                'xxs': '0.7rem'
            },
            gridTemplateRows: {
                '0-auto': '0 auto',
                '1fr-auto': '1fr auto',
                'auto-1fr': 'auto 1fr',
                'auto-auto-1fr': 'auto auto 1fr',
            },
            keyframes: {
                wiggle: {
                    '0%, 7%': { transform: 'rotateZ(0)' },
                    '15%': { transform: 'rotateZ(-4deg)' },
                    '20%': { transform: 'rotateZ(2deg)' },
                    '25%': { transform: 'rotateZ(-2deg)' },
                    '30%': { transform: 'rotateZ(1deg)' },
                    '35%': { transform: 'rotateZ(-0.5deg)' },
                    '40%, 100%': { transform: 'rotateZ(0)' }
                }
            },
            margin: {
                '1px': '1px',
                '1/10': '10%',
                '1/5': '20%',
            },
            padding: {
                '1px': '1px',
            },
            opacity: {
                '50': '0.5',
                'light': '.80',
            },
            scale: {
                '200': '2'
            },
            screens: {
                'xs': 410,
                'header-btn': theme.screens.xl,
                'catalogue': theme.screens.md,
                'left': theme.screens.lg,

                'middle': theme.screens.md,
                'big': theme.screens['2xl'],
            },
            transitionProperty: {
                'height': 'height',
                'max-height': 'max-height'
            }
        }
    },
    plugins: [
        plugin(function ({ addUtilities, e }) {
            const styles = {};
            styles['.ellypsis'] = { '@apply block text-nowrap overflow-hidden text-ellipsis': {} };
            addUtilities(styles, ['responsive', 'hover']);
        }),

        plugin(function ({ addUtilities, e }) {
            const areas = letters.reduce((acc, col) => {
                acc[`.grid-area-${col}`] = { ['grid-area']: col };
                return acc;
            }, {});
            areas['.grid-areas-top-menu-big'] = { ['grid-template-areas']: "'l m c'", ['grid-template-columns']: "1fr 3fr auto" }
            areas['.grid-areas-top-menu-middle'] = { ['grid-template-areas']: '"m m" "l c"', ['grid-template-columns']: "1fr auto" }
            areas['.grid-areas-top-menu-small'] = { ['grid-template-areas']: '"m l c"', ['grid-template-columns']: "auto 1fr auto" }

            areas['.grid-areas-big'] = { ['grid-template-areas']: "'a b c' 'd e e'", ['grid-template-columns']: "1fr 3fr auto" }
            areas['.grid-areas-wide'] = { ['grid-template-areas']: "'a b c' 'e e e'", ['grid-template-columns']: "1fr 3fr auto" }
            areas['.grid-areas-middle'] = { ['grid-template-areas']: "'b b b' 'a a c' 'e e e'", ['grid-template-columns']: "1fr auto" }
            areas['.grid-areas-small'] = { ['grid-template-areas']: "'b a c' 'e e e'", ['grid-template-columns']: "auto 1fr auto" }

            areas['.grid-areas-item-big'] = { ['grid-template-areas']: "'a b'", ['grid-template-columns']: "1fr 1fr" }
            areas['.grid-areas-item-small'] = { ['grid-template-areas']: "'b' 'a'", ['grid-template-columns']: "1fr" }

            addUtilities(areas, ['responsive']);
        }),

        plugin(function ({ addUtilities, e }) {
            const spaces = [1, 2, 4, 8];

            const flex = spaces.reduce((acc, space) => {
                let key = '@apply flex flex-col space-y-' + space;
                acc[`.flex-y-${space}`] = {
                    [key]: {},
                };
                key = '@apply flex space-x-' + space;
                acc[`.flex-x-${space}`] = {
                    [key]: {},
                };

                return acc;
            }, {});
            flex['.flex-y'] = { '@apply flex flex-col': {} };

            addUtilities(flex, ['responsive', 'hover']);
        }),

        plugin(function ({ addUtilities, e }) {
            const cols = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12];

            const grid = cols.reduce((acc, col) => {
                let key = '@apply grid gap-2 grid-cols-' + col;
                acc[`.grid-x-${col}`] = {
                    [key]: {},
                };
                acc[`.grid-x`] = { ['@apply grid gap-2']: {} };
                return acc;
            }, {});

            addUtilities(grid, ['responsive']);
        }),
        plugin(function ({ addUtilities }) {
            const transitions = Object.keys(theme.transitionProperty).reduce((acc, col) => {
                let key = '@apply transition-' + col;
                acc[`.t-${col}`] = {
                    [key]: {},
                };
                return acc;
            }, {});
            addUtilities(transitions, ['responsive']);
        }),

        plugin(function ({ addUtilities, e }) {
            const paddings = { xs: 1, sm: 3, md: 4, lg: 8 };

            const pads = Object.keys(paddings).reduce((acc, padding) => {
                let size = '@apply p-' + paddings[padding];
                acc[`.p-${padding}-square`] = {
                    [size]: {}
                };
                size = '@apply px-' + paddings[padding] + ' py-' + Math.floor(paddings[padding] / 2);
                acc[`.p-${padding}`] = {
                    [size]: {}
                };
                size = '@apply px-' + paddings[padding];
                acc[`.px-${padding}`] = {
                    [size]: {}
                };
                size = '@apply py-' + Math.floor(paddings[padding] / 2);
                acc[`.py-${padding}`] = {
                    [size]: {}
                };
                return acc;
            }, {});

            addUtilities(pads, ['responsive']);
        }),

        plugin(function groupPeer({ addVariant }) {
            let pseudoVariants = [
                // ... Any other pseudo variants you want to support. 
                // See https://github.com/tailwindlabs/tailwindcss/blob/6729524185b48c9e25af62fc2372911d66e7d1f0/src/corePlugins.js#L78
                "checked",
            ].map((variant) =>
                Array.isArray(variant) ? variant : [variant, `&:${variant}`],
            );

            for (let [variantName, state] of pseudoVariants) {
                addVariant(`group-peer-${variantName}`, (ctx) => {
                    let result = typeof state === "function" ? state(ctx) : state;
                    return result.replace(/&(\S+)/, ":merge(.peer)$1 ~ .group &");
                });
            }
        }),
    ],
}
