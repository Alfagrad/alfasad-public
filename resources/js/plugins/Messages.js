export default class Messages {

    options = {
        delay: 3000,
        duration: 300,
        autoClose: false
    }

    hideTimer

    constructor() {
        this.message = document.createElement('div')
        this.message.style.overflow = 'hidden'
        this.message.style.transition = `height ${this.options.duration}ms ease`
        this.message.style.height = 0 + 'px'
    }

    error = (text, block) => {
        this.message.classList.add('msg-error')
        this.message.classList.remove('msg-success')
        this.text(text)
        this.bgBlock(block, 'bg-error-lightest')
        return this
    }

    success = (text, block) => {
        this.message.classList.remove('msg-error')
        this.message.classList.add('msg-success')
        this.text(text)
        this.bgBlock(block, 'bg-success-lightest')
        return this
    }

    text = text => this.message.innerText = text

    show = block => {
        this.hide(block)
        this.timeout(() => {
            block.appendChild(this.message)
            this.message.style.height = this.message.scrollHeight + 'px'
            if (this.options.autoClose) {
                clearTimeout(this.hideTimer)
                this.hideTimer = this.timeout(() => this.hide(block))
            }
        });

        return this
    }

    hide = block => {
        this.message.style.height = 0
        if (block.contains(this.message)) {
            this.timeout(() => block.removeChild(this.message))
        }
        return this
    }

    timeout = closure => setTimeout(closure, this.options.duration);

    removeClass = (element, starts) => [...element.classList].filter(cls => !cls.startsWith(starts)).join(' ')

    bgBlock = (block, color) => {
        if (block) {
            block.style.transition = `background-color ${this.options.duration}ms ease`
            block.classList = this.removeClass(block, 'bg-')
            block.classList.add(color)
            this.show(block)
        }
    }

}

