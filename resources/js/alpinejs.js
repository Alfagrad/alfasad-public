window.alpinecfg = {
    screens: {
        xl: 1280,
        'top-menu-middle': 768,
        'top-menu-big': 1280,

        'middle': 768,
        'big': 1280,
        lg: 1024,
        left: 1024,
        md: 768,
        sm: 640,
    },
    screen: (screen) => window.innerWidth >= window.alpinecfg.screens[screen]
};

document.addEventListener('alpine:init', () => {
    Alpine.data('dropdown', (breakpoint = 'xl', invert = true) => ({
        show: false,
        responsive: false,

        close: {
            ['@click']() { this.show = false }
        },

        root: {
            ['@resize.window']() { this.screen() },
            ['@click.outside']() { this.show = false },
        },

        init() {
            this.screen()
        },

        screen() {
            this.responsive = invert ? !alpinecfg.screen(breakpoint) : alpinecfg.screen(breakpoint)
        },

        item: {
            ['x-show']() { return this.show || this.responsive },
            ['x-transition']() { }
        },

        trigger: {
            ['@click']() { this.show = !this.show },
            [':class']() { return { 'revert': this.show } }
        },

    }));
});

document.addEventListener('alpine:init', () => {
    Alpine.data('menu', () => ({
        opened: 0,

        item: {
            ['x-show']() { return this.show },
            ['x-transition']() { }
        },

        trigger: {
            ['@click']() { this.show = !this.show },
        },

    }));
});

document.addEventListener('alpine:init', () => {
    Alpine.data('categories', () => ({
        show: false,

        subcategories: {
            ['x-show']() { return this.show },
            ['x-transition']() { }
        },

        click: {
            ['@click']() { this.show = !this.show },
        },

        hover: {
            ['@mouseover']() { this.show = true },
            ['@mouseover.away']() { this.show = false },
        },

    }));
});



// document.addEventListener('alpine:init', () => {
//     Alpine.data('toggle', () => ({
//         show: false,

//         root: {
//             ['@click.outside']() { this.show = false }
// x-on:mouseover = "timeOpen = setTimeout(()=>open=true, 100)"
// x-on:mouseover.away = "clearTimeout(timeOpen);open=false"
//         },

//         item: {
//             ['x-show']() { return this.show },
//             ['x-transition']() { }
//         },

//         trigger: {
//             ['@click']() { this.show = !this.show },
//         },

//     }));
// });