export default class Preloader {

    constructor() {
        this.preloader = document.createElement('div')
        this.preloader.classList.add('spinner', 'absolute', 'right-0', 'top-0', 'mr-2', 'mt-2')
    }

    show = block => block.appendChild(this.preloader)

    hide = block => {
        if (block.contains(this.preloader)) {
            block.removeChild(this.preloader)
        }
    }
}

