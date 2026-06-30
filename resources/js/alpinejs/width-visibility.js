document.addEventListener('alpine:init', () => {
    Alpine.data('width', (size) => ({
        visibility: true,
        sizes: {
            xs: 100,
            md: 200,
            lg: 300,
            xl: 400,
            '2xl': 500
        },

        root: {
            ['x-resize']() { this.width() },
        },

        width() {
            this.visibility = this.$el.offsetWidth >= (isNaN(size) ? this.sizes[size] : size)
        },

        init() {
            this.width()
        },

        hide: {
            ['x-show']() { return !this.visibility },
        },

        show: {
            ['x-show']() { return this.visibility },
        },

    }));
});