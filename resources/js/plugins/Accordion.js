export default class Accordion {
    constructor({ selector = '.accordion', options = {} } = {}) {
        this.accordion = document.querySelector(selector);
        if (!this.accordion) {
            return
            throw new Error("Аккордеон не найден на странице!");
        }

        this.options = Object.assign(
            {
                accordionSelector: selector,
                closeOthers: true, // Закрывать другие секции при открытии новой
                duration: 300, // Длительность анимации в мс
                events: [],
                contentSelector: '.accordion-content',
                triggerSelector: '.accordion-trigger',

            },
            options
        );

        this.init();
    }

    init() {
        const triggers = this.triggers()

        triggers.forEach((trigger) => {
            trigger.addEventListener("click", () => {
                const content = this.content(trigger)
                // console.log(trigger, content)

                // Проверить, открыта ли текущая секция
                if (content.style.maxHeight) {
                    this.close(content);
                } else {
                    if (this.options.closeOthers) {
                        this.closeAll(content);
                    }
                    this.open(content);
                }
            });
        });

        this.options.events.forEach(event => (event.bind(this))())
    }


    open(content) {
        content.classList.remove('hidden')
        content.style.maxHeight = content.scrollHeight + "px";
        content.style.transition = `max-height ${this.options.duration}ms ease`;
    }

    close(content) {
        content.style.maxHeight = null;
        setTimeout(() => content.classList.add('hidden'), this.options.duration)
        content.style.transition = `max-height ${this.options.duration}ms ease`;
    }

    closeAll(openingContent) {
        let allContents = this.accordion.querySelectorAll(this.options.contentSelector);
        if (allContents.length > 0) {
            allContents.forEach((content) => {
                if (openingContent != content) {
                    this.close(content);
                }
            });
            return;
        }
        let triggers = this.triggers()
        triggers.forEach((trigger) => {
            let content = this.content(trigger)
            if (openingContent != content) {
                this.close(content);
            }
        });
    }

    triggers(selector = 'button') {
        let triggers = this.accordion.querySelectorAll(this.options.triggerSelector)
        if (triggers.length <= 0) {
            triggers = this.accordion.querySelectorAll(selector);
        }
        return triggers
    }

    content(trigger) {
        return trigger.closest(this.options.accordionSelector + ' > ' + this.options.contentSelector) ?? trigger.nextElementSibling
    }
}