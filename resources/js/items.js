import axios from 'axios';
import CategorySelectedEvent from './events/CategorySelectedEvent.js'
import Alerts from './plugins/Alerts.js';
import Location from './plugins/Location.js';
import SearchTriggeredEvent from './events/SearchTriggeredEvent.js';
import PartnerSegmentSelectedEvent from './events/PartnerSegmentSelectedEvent.js';
import ItemsSortedEvent from './events/ItemsSortedEvent.js';
import { set } from 'lodash'

const catalogue = {}
var lastHref = null

const run = () => {
    const block = document.getElementById('items')

    if (!block) {
        return
    }

    // const preloader = block?.querySelector('[data-loading]')
    const segment = Location.first()
    let previous = ''
    let catalogueCategory = null
    const categoriesForToggle = document.getElementById('categories-for-toggle')

    if (categoriesForToggle) {
        categoriesForToggle.addEventListener('click', (e) => {
            if (e.target.tagName === 'A') {
                catalogueCategory = e.target.href.split('/').pop().split('?')[0]
            }
        })
    }

    axios.interceptors.request.use(config => {
        previous = block?.innerHTML;

        // if (preloader) {
        //     preloader.classList.remove('hidden')
        //     block.innerHTML = preloader.outerHTML
        // }

        return config
    })

    axios.interceptors.response.use(response => {
        block.innerHTML = response.data
        document.querySelectorAll('.items').forEach(e => set(catalogue, `${e.dataset.parent_id_1c}.${e.dataset.id_1c}`, e))

        /** Скрываем категории для переключения */
        if (response.config.url.includes('search')) {
            new Promise((resolve, reject) => {
                if (!categoriesForToggle) {
                    reject()
                }
                categoriesForToggle.style.opacity = 0
                setTimeout(() => { resolve(categoriesForToggle) }, window.getTransitionTime(categoriesForToggle))
            }).then(categoriesForToggle => {
                categoriesForToggle.remove()
            })

        }
        return response
    })

    const request = event => {
        let url

        if (event.detail.url) {
            url = new URL(event.detail.url)
        } else {
            url = new URL(window.location.href);
        }

        let get = new URLSearchParams(url.search);

        if (event.detail.sort) {
            get.set('sort', event.detail.sort ?? '')

            if (catalogueCategory) {
                url.pathname = `/catalogue/${catalogueCategory}`;
            }
        }

        url.search = get.toString();
        url = url.toString();

        axios.get(url)
            .then(() => {
                window.history.pushState({}, '', url);
                document.querySelectorAll('.lazy-category').forEach(e => e.addEventListener('click', e => {
                    lastHref = addFilter(e.target.href)
                    loadMore(e, lastHref)
                }))
                loadMoreButton()
            })
            .catch(response => {
                block.innerHTML = previous
                const alerts = new Alerts()
                alerts.error(['Товары не загружены. Пожалуйста попробуйте еще раз'])
            })
    }

    window.addEventListener(ItemsSortedEvent.name, request);

    window.addEventListener(CategorySelectedEvent.name, request);
    window.addEventListener(PartnerSegmentSelectedEvent.name, event => {
        axios.get(window.location.pathname)
    });

    window.addEventListener('agreement-updated', event => {
        axios.get(window.location.pathname)
    });

    window.addEventListener(SearchTriggeredEvent.name, request);

    if (segment == 'catalogue') {
        window.dispatchEvent(new CategorySelectedEvent)
    }

    if (segment == 'search') {
        window.dispatchEvent(new SearchTriggeredEvent)
    }

}

/**
 * 
 * LazyLoading
 * 
 */

const loadMoreButton = () => {
    /** Обрабочик события */
    const click = e => loadMore(e)

    const lazyCategory = e => loadMore(e, e.target.href)

    /** Кнопка */
    const element = document.getElementById('load-more');

    if (!element) return;

    /** Обсервер (entries - события отслеживаемого элемента) */
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target)
                element.click()
            }
        })
    }, {
        rootMargin: '0px 0px 500px 0px'
    });
    observer.observe(element);

    /** Вешаем обработчик на кнопку */
    element.addEventListener('click', click);
};



const loadMore = (e, href = null) => {
    e.preventDefault()

    const loadMoreAxios = axios.create()
    const block = document.getElementById('items')
    const button = e.target
    const preloader = window.preloader({ position: '', classes: 'h-20' })

    /** Коллбэк вставки данных в блок в зависимоти от того передан УРЛ или нет*/
    const changeContent = href
        /** Замена */
        ? (block, elements) => block.replaceChildren(...elements)
        /** Добавление */
        : (block, elements) => {
            /** Блок с одной категорией (уценка, новинки ...) */
            const singular = block.querySelector('.singular .js-lines-block')
            if (singular) {
                /** Добавляем внутрь блока категории */
                singular.append(...elements[0].querySelectorAll('.js-lines-block > div'))
                if (elements[1]) {
                    block.append(elements[1])
                }
            } else {
                /** Добавляем внутрь главного блока */
                block.append(...elements)
            }
        }
    href = href ?? button.href

    const promise = new Promise(resolve => {
        /** Показываем прелоадер */
        block.querySelector('#load-more-status')?.replaceChildren(preloader)
        resolve()
    }).then(() => {
        /** Запрос */
        return loadMoreAxios.get(href)
    }).then(response => {
        /** Создание DOM элементов с ответом и добавление коллекцию */
        const elements = window.createElementsFromHtml(response.data)
        elements.forEach((e) => {
            e.classList.add('transition-opacity', 'duration-1000', 'opacity-0')
            const id = e.dataset.id_1c
            const parent = e.dataset.parent_id_1c
            if (!id) {
                return
            }
            catalogue[id] = e
            set(catalogue, `${parent}.${id}`, e)
        })
        return new Promise(resolve => resolve(elements))
    }).then(elements => {
        /** Убираем прелоадер */
        window.opacityToggle(preloader, true)
        block.querySelector('#load-more-status')?.remove()
        return new Promise(resolve => resolve(elements))
    }).then(elements => {
        /** Добавляем DOM элементы с ответом */
        changeContent(document.getElementById('items'), elements)
        setTimeout(() => elements.forEach(e => window.opacityToggle(e)), 10)
    }).then(() => {
        /** Вешаем обработчик на кнопку */
        loadMoreButton()
    })
    return promise
}

/**
 * 
 * Фильтрация
 * 
 */

/** По имени */
const filterNameInput = document.getElementById('filter-name')
let filterNameTimeout = null
filterNameInput.addEventListener('input', e => {
    clearTimeout(filterNameTimeout)
    const preloader = window.preloader()
    const div = e.target.closest('div')
    const removePreloader = () => { div.removeChild(preloader) }
    preloader.style.opacity = '1'
    filterNameTimeout = setTimeout(() => {
        div.appendChild(preloader)
        loadMore(e, addFilter())
            .then(() => {
                removePreloader()
            })
            .catch(() => {
                removePreloader()
            })
    }, 1000);
});

const addFilter = (url) => {
    url = url ?? lastHref ?? window.location.href;
    url = new URL(url);
    url.searchParams.set('filters[name]', filterNameInput.value);

    return url.toString()
};

run();