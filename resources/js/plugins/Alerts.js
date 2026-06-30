import Animations from "./Animations";

export default class Alerts {

    constructor(selector = '.alerts', options = {}) {
        this.options = Object.assign({
            animations: {
                in: 'in',
                out: 'out',
            },
            classes: {
                error: 'color-error',
                success: 'color-success'
            },
            close: {
                auto: true,
                delay: 3000,
            }
        }, options)

        this.alerts = document.querySelector(selector)
        this.animations = new Animations()
        this.messages = this.alerts.querySelector('[data-alerts-messages]')

    }

    error(messages) {
        messages = this.concat(messages)
        this.run(messages, this.options.classes.error)
    }

    success(messages) {
        messages = this.concat(messages)
        this.run(messages)
    }

    run(messages, type) {
        const { content, fade, delay } = this.promises()
        content(messages, type)
            .then(() => fade(this.options.animations.in))
            .then(() => delay())
            .then(() => fade(this.options.animations.out))
            .then(() => content('', type))
    }

    promises() {
        return {
            content: (messages, type) => new Promise(resolve => {
                this.messages.innerHTML = messages
                this.alerts.classList.add(type ?? this.options.classes.success)
                resolve()
            }),

            fade: (method) => this.animations.fade(this.alerts, { display: 'flex' })[method](),

            delay: () => new Promise(resolve => {
                setTimeout(() => resolve(), this.options.close.delay)
            })
        }
    }

    concat(messages = []) {
        return [].concat(messages).map(message => '<li>' + message + '</li>').join('')
    }
}