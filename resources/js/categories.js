import CategorySelectedEvent from './events/CategorySelectedEvent.js'
import Location from './plugins/Location.js';

const triggers = document.getElementsByClassName('js-categories-modal-trigger');
[...triggers].forEach(trigger => {
    trigger.addEventListener('click', event => {
        const categories = document.getElementById('categories-mobile');
        const inner = categories.querySelector(':scope > div')

        /** Закрытие по клику по кнопке открытия*/
        if (trigger.classList.contains('open')) {
            trigger.classList.remove('open')
            inner.style.left = ''
            categories.style.opacity = '';
            setTimeout(() => categories.style.display = '', 300)
            return
        }

        /** Открытие враппера */
        categories.style.transition = 'opacity .3s ease'
        categories.style.display = 'block'
        trigger.classList.add('open')
        setTimeout(() => {
            categories.style.opacity = '1';
        }, 10);

        /** Открытие списка категорий */
        inner.style.transition = 'left .3s ease'
        setTimeout(() => {
            inner.style.left = 0
        }, 10);

        /** Закрытие */
        categories.addEventListener('click', (e) => {
            e.stopPropagation()

            if (!e.target.matches('.modal-close, .categories, .js-categories-modal-trigger')) {
                return
            }

            if (trigger.classList.contains('open')) {
                trigger.classList.remove('open')
            }

            inner.style.left = ''
            categories.style.opacity = '';
            setTimeout(() => categories.style.display = '', 300)
        })
    })
})
