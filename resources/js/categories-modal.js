import CategorySelectedEvent from './events/CategorySelectedEvent.js'
import Location from './plugins/Location.js';

const triggers = document.getElementsByClassName('js-categories-modal-trigger-btn');
[...triggers].forEach(trigger => {
    trigger.addEventListener('click', event => {
        const categories = document.getElementById('categories-modal');

        if (trigger.classList.contains('open')) {
            categories.style.transition = 'opacity .1s ease';
            categories.style.opacity = '';
            setTimeout(() => categories.style.display = '', 100);
        }

        trigger.classList.toggle('open')

        /** Открытие враппера */
        categories.style.transition = 'opacity .3s ease';
        categories.style.display = 'block';
        setTimeout(() => {
            categories.style.opacity = '1';
        }, 10);

        /** Закрытие */
        categories.addEventListener('click', (e) => {
            e.stopPropagation();

            if (!e.target.matches('.modal-close, .categories')) {
                return
            }

            categories.style.opacity = '';
            setTimeout(() => categories.style.display = '', 100);
            trigger.classList.remove('open');
        })
    })
})
