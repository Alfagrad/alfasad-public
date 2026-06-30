import axios from 'axios';
import Alerts from './plugins/Alerts.js';

let lastUrl = window.location.href

/**
 * Основная загрузка (категории, поиск, сортировка)
 */
const fetchItems = async (url) => {
    const block = document.getElementById('items')
    let previous = ''
    if (!block) return

    const preloader = block?.querySelector('[data-loading]')

    try {
        lastUrl = url

        block.innerHTML = ''

        if (preloader) {
            preloader.classList.remove('hidden')
            block.innerHTML = preloader.outerHTML
        }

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

    fetchItems(window.location.href)
}


/**
 * nomenclature types filter
 */

window.addEventListener('DOMContentLoaded', () => {
    const nomenclatureTypes = document.querySelectorAll('[data-nomenclature-type]');
    const mainProductTypes = document.querySelectorAll('[data-main-product-type]');
    const mainProductModels = document.querySelectorAll('[data-main-product-model]');
    
    if (nomenclatureTypes.length > 0) {
        for (const item of nomenclatureTypes) {
            item.addEventListener('click', () => {
                if(item.classList.contains('active')) {
                    item.classList.remove("active");
                    const url = new URL(window.location.href);
                    url.searchParams.delete('filters[nomenclaturetypeuuid]');
                    url.searchParams.delete('filters[mainproducttype]');
                    url.searchParams.delete('filters[mainproductmodel]');
                    fetchItems(url.toString());

                    return;
                }               

                for (const el of nomenclatureTypes) {
                    el.classList.remove("active");
                }
                
                item.classList.add("active");
                const nomenclatureTypeValue = item.dataset.nomenclatureType;
                const url = new URL(window.location.href);
                url.searchParams.delete('filters[mainproducttype]');
                url.searchParams.delete('filters[mainproductmodel]');
                url.searchParams.set('filters[nomenclaturetypeuuid]', nomenclatureTypeValue);
                fetchItems(url.toString());
            })
        }
    }

    for (const item of mainProductTypes) {
        item.addEventListener('click', () => {
            if(!item.classList.contains('active')) {
                const url = new URL(window.location.href);
                url.searchParams.delete('filters[mainproducttype]');
                url.searchParams.delete('filters[mainproductmodel]');
                fetchItems(url.toString());

                return;
            }

            for (const el of mainProductModels) {
                el.classList.remove("active");
            }

            const url = new URL(window.location.href);
            url.searchParams.delete('filters[mainproductmodel]');
            url.searchParams.set('filters[mainproducttype]', item.dataset.mainProductType);
            fetchItems(url.toString());
        })
    }

    for (const item of mainProductModels) {
        item.addEventListener('click', () => {
            if(item.classList.contains('active')) {
                item.classList.remove("active");
                const url = new URL(window.location.href);
                url.searchParams.delete('filters[mainproductmodel]');
                fetchItems(url.toString());
    
                return;
            }
    
            for (const el of mainProductModels) {
                el.classList.remove("active");
            }
            
            item.classList.add("active");
            const url = new URL(window.location.href);
            url.searchParams.set('filters[mainproductmodel]', item.dataset.mainProductModel);
            fetchItems(url.toString());
        })
    }
})
run()