import Animations from "./Animations";
import { gsap } from "gsap";

export default class Modal {
    triggers = []
    constructor({ selector = '.modal', options = {} } = {}) {
        this.animations = new Animations();

        this.modals = document.querySelectorAll(selector);
        if (this.modals.length <= 0) {
            return
            throw new Error("Модальные окна не найдены на странице!");
        }

        this.options = Object.assign(
            {
                closed: [],
                closeOnWrapper: true,
                duration: 300,
                events: [],
                fullScreen: true,
                selector: selector
            },
            options
        );

        this.init();
    }

    init() {
        this.modals.forEach(modal => {
            let trigger = document.getElementById(modal.dataset.modalTrigger)
            this.triggers.push(trigger)
            trigger.addEventListener("click", (event) => {
                this.open(modal, event)
            });
            modal.addEventListener('click', event => {
                if (event.target.closest('[data-modal-close]') || (this.options.closeOnWrapper && event.target.hasAttribute('data-modal-wrapper'))) {
                    this.close(modal)
                }
            })
        });

        this.options.events.forEach(event => event())
    }

    open(modal, event) {
        const content = modal.querySelector('[data-modal-content]')
        gsap.to(modal, { display: 'flex' })
        gsap.from(modal, { opacity: 0.5 })
        // gsap.to(modal, { opacity: 0.5 })
        gsap.to(modal.querySelector('[data-modal-wrapper]'), { backgroundColor: 'rgba(0, 0, 0, 0.7)' })
        gsap.from(content, { y: -200 })
    }

    close(modal) {
        close = (modal) => {
            gsap.to(modal, { opacity: 0 })
            gsap.to(modal.querySelector('[data-modal-wrapper]'), { duration: 1, backgroundColor: 'rgba(0, 0, 0, 0.0)' })
            const content = modal.querySelector('[data-modal-content]')
            gsap.to(content, {
                y: -200, onComplete: () => {
                    gsap.to(content, { duration: 0, y: 0 })
                    gsap.to(modal, { duration: 0, display: 'none', opacity: 1 })
                }
            })
        }

        if (modal) {
            close(modal)
        } else {
            this.modals.forEach(modal => {
                close(modal)
            })
        }

        this.options.closed.forEach(event => event())
    }

    wrapper(modal) {
        return modal.closest('.modal-wrapper')
    }

}