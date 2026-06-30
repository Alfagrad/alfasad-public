import anime from 'animejs/lib/anime.es.js';

export default class Animations {

    fade(targets, options = {}) {
        const base = {
            ...this.base(targets),
            delay: anime.stagger(200),
        }

        return {
            in: () => {
                options = {
                    ...base,
                    ...{
                        opacity: [0, 1],
                        translateY: [-50, 0],
                        begin: () => this.display(targets, options.display)
                    },
                    ...options
                }
                return anime(options).finished
            },

            out: () => {
                options = {
                    ...base,
                    ...{
                        opacity: [1, 0],
                        translateY: [0, -50],
                        complete: () => this.display(targets, 'none')
                    },
                    ...options
                }
                return anime(options).finished
            }
        }
    }
    // fadeIn(targets, options = {}) {

    //     options = this.fadeOptions({
    //         targets: targets,
    //         opacity: [0, 1],
    //         translateY: [-50, 0],
    //         complete: () => { }
    //     })
    //     return anime(options).finished;
    // }

    // fadeOut(targets, options = {}) {
    //     options = this.fadeOptions({
    //         targets: targets,
    //         opacity: [1, 0],
    //         translateY: [0, -50],
    //         begin: () => { }
    //     })
    //     return anime(options).finished;
    // }

    // fadeOptions(options) {
    //     return Object.assign(
    //         {
    //             duration: 300,
    //             easing: 'easeOutQuad',
    //             delay: anime.stagger(200),
    //         },
    //         this.displayToggle(options),
    //         options
    //     );
    // }

    // fadeOptions(options) {
    //     return Object.assign(
    //         {
    //             duration: 300,
    //             easing: 'easeOutQuad',
    //             delay: anime.stagger(200),
    //         },
    //         this.displayToggle(options),
    //         options
    //     );
    // }

    bgBlackout(targets, options = {}) {
        const base = this.base(targets)

        return {
            in: () => {
                options = {
                    ...base,
                    ...{
                        backgroundColor: ['rgba(0, 0, 0, 0)', 'rgba(0, 0, 0, 0.5)'],
                        begin: () => this.display(targets, options.display)
                    },
                    ...options
                }
                return anime(options).finished
            },

            out: () => {
                options = {
                    ...base,
                    ...{
                        backgroundColor: ['rgba(0, 0, 0, 0.5)', 'rgba(0, 0, 0, 0)'],
                        complete: () => this.display(targets, 'none')
                    },
                    ...options
                }
                return anime(options).finished
            }
        }
    }

    // bgBlackoutIn(targets, options = {}) {
    //     const standart = {
    //         targets: targets,
    //         backgroundColor: ['rgba(0, 0, 0, 0)', 'rgba(0, 0, 0, 0.5)'],
    //         complete: () => { }
    //     }
    //     options = this.bgBlackoutOptions(Object.assign(standart, options))
    //     anime(options);
    // }

    // bgBlackoutOut(targets, options = {}) {
    //     options = this.bgBlackoutOptions({
    //         targets: targets,
    //         backgroundColor: ['rgba(0, 0, 0, 0.5)', 'rgba(0, 0, 0, 0)'],
    //         begin: () => { }
    //     })
    //     anime(options);
    // }

    // bgBlackoutOptions(options) {
    //     return Object.assign(
    //         {
    //             duration: 300,
    //             easing: 'easeOutQuad',
    //         },
    //         this.displayToggle(options),
    //         options
    //     );
    // }

    base(targets) {
        return {
            targets: targets,
            duration: 300,
            easing: 'easeOutQuad',
        }
    }

    display(targets, display = 'block') {
        if (typeof targets === 'string') {
            targets = document.querySelector(targets)
        }
        targets.style.display = display

    }

}