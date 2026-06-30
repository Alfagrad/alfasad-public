import axios from 'axios';
import Alerts from './plugins/Alerts.js';

let lastUrl = window.location.href

/**
 * Основная загрузка (категории, поиск, сортировка)
 */
const fetchItems = async (url) => {
    const block = document.getElementById('items')
    let previous = block.innerHTML
    if (!block) return

    try {
        lastUrl = url

        // block.innerHTML = ''

        const response = await axios.get(url)

        block.innerHTML = response.data
        previous = block.innerHTML

        initLoadMore()
        initLazyLinks()

        window.history.pushState({}, '', url)

    } catch (e) {
        block.innerHTML = previous
        const alerts = new Alerts()
        alerts.error(['Товары не загружены. Пожалуйста попробуйте еще раз'])
    }
}

/**
 * Load More
 */
const loadMore = async (url) => {
    const block = document.getElementById('items')
    const status = document.getElementById('load-more-status')

    if (!status) return

    const preloader = window.preloader({ position: '', classes: 'h-20' })
    status.innerHTML = ''
    status.appendChild(preloader)

    try {
        const response = await axios.get(url)

        const elements = window.createElementsFromHtml(response.data)

        elements.forEach(el => {
            el.classList.add('opacity-0', 'transition-opacity', 'duration-500')
            block.appendChild(el)

            setTimeout(() => {
                window.opacityToggle(el)
            }, 50)
        })

        status.remove()

        initLoadMore()

    } catch (e) {
        status.innerHTML = 'Ошибка загрузки'
    }
}

/**
 * Кнопка Load More + авто подгрузка
 */
const initLoadMore = () => {
    const btn = document.getElementById('load-more')

    if (!btn) return

    // клик
    btn.onclick = (e) => {
        e.preventDefault()
        loadMore(btn.href)
    }

    // автоподгрузка при скролле
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target)
                btn.click()
            }
        })
    }, {
        rootMargin: '0px 0px 300px 0px'
    })

    observer.observe(btn)
}

/**
 * Ленивая навигация по категориям
 */
const initLazyLinks = () => {
    document.querySelectorAll('.lazy-category').forEach(link => {
        link.onclick = (e) => {
            e.preventDefault()
            fetchItems(link.href)
        }
    })
}

/**
 * Фильтр по имени
 */
const initFilter = () => {
    const input = document.getElementById('filter-name')

    if (!input) return

    const urlParams = new URLSearchParams(location.search);
    const filterName = urlParams.get('filters[name]');

    if (filterName) {
        input.value = decodeURIComponent(filterName);
    }

    let timeout = null

    input.addEventListener('input', () => {
        clearTimeout(timeout)

        timeout = setTimeout(() => {
            const url = new URL(lastUrl)
            url.searchParams.set('filters[name]', input.value)

            fetchItems(url.toString())
        }, 500)
    })
}

/**
 * Сортировка
 */
const initSorting = () => {
    window.addEventListener('items-sorted', (event) => {
        const url = new URL(lastUrl)
        url.searchParams.set('sort', event.detail.sort || '')

        fetchItems(url.toString())
    })
}

/**
 * Поиск
 */
const initSearch = () => {
    window.addEventListener('search-triggered', (event) => {
        fetchItems(event.detail.url || window.location.href)
    })
}

/**
 * Назад/вперёд браузера
 */
window.addEventListener('popstate', () => {
    fetchItems(window.location.href)
})

/**
 * INIT
 */
const run = () => {
    const block = document.getElementById('items')
    if (!block) return

    initLoadMore()
    initLazyLinks()
    initFilter()
    initSorting()
    initSearch()

    // fetchItems(window.location.href)
}

run()