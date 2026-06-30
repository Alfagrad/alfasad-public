import { _ } from 'lodash'

export default class Dropdown {

    base = {
        events: {
            opening: () => { },
            opened: () => { },
            closing: () => { },
            closed: () => { },
        },
        selectors: {
            content: 'dropdown-content',
            dropdown: '.dropdown',
            trigger: 'dropdown-trigger'
        }
    }

    constructor(selector = 'body', options = {}) {
        this.options = {
            ...this.base,
            ...options
        }

        this.root = document.querySelector(selector)

        if (!this.root) {
            return
        }

        this.root.addEventListener('click', event => {
            const trigger = event.target.dataset[_.camelCase(this.options.selectors.trigger)]
                ? event.target
                : event.target.closest(`[data-${this.options.selectors.trigger}]`)

            if (!trigger) {
                return
            }

            const contenId = trigger.dataset[_.camelCase(this.options.selectors.content)]
            const dropdown = trigger.closest(this.options.selectors.dropdown)
            const content = contenId
                ? this.root.querySelector(`#${contenId}`)
                : dropdown?.querySelector(`[data-${this.options.selectors.content}]`)

            if (!content) {
                return
            }

            if (!dropdown.classList.contains('opened')) {
                this.open(content)
            } else {
                this.close(content)
            }

            dropdown.classList.toggle('opened')
        })

    }

    open(content) {
        content.style.height = content.scrollHeight + 'px'
    }

    close(content) {
        content.style.height = '0px'
    }

}