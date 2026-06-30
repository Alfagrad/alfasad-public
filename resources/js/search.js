import axios from "axios";
import createPreloader from "./imports/preloader";
import createDebounce from "./imports/debounce";
import ItemsSortedEvent from "./events/ItemsSortedEvent";

/** Создание затеменного фона */
const makeWrapper = () => {
    const wrapper = document.createElement('div')
    wrapper.classList.add('wrapper', 'inset-0', 'fixed', 'bg-black', 'transition-opacity', 'opacity-0', 'cursor-pointer')
    wrapper.style.zIndex = 9998
    wrapper.addEventListener('click', e => {
        close()
    })
    return wrapper
}

const block = document.getElementById('search')
const form = document.getElementById('search-form');
const input = document.getElementById('search-keywords')
const types = document.getElementById('search-types')
const result = document.getElementById('search-result')
const mini = document.getElementById('search-item-mini')
const preloader = createPreloader()
const searchAxios = axios.create()
const wrapper = makeWrapper()
const cleearSearchBtn = document.getElementById('search-clear')

/** Отправка формы */
form.addEventListener('submit', e => {
    if (input.value.length < 3) {
        e.preventDefault()
    }
})

/** Активация строки поиска */
input.addEventListener('click', e => {
    mini.style.display = 'block'
    if (form.querySelector('.wrapper')) {
        return;
    }

    form.style.zIndex = 9999
    setTimeout(() => {
        wrapper.style.opacity = '0.3'
    }, 100)
    block.appendChild(wrapper)

    types.style.display = 'block'
    types.style.opacity = '1'
})

/** Деактивация строки поиска */
const close = () => {
    wrapper.style.opacity = '0'
    types.style.opacity = '0'
    form.style.zIndex = ''
    setTimeout(() => {
        block.removeChild(wrapper)
        types.style.display = 'none'
        mini.style.display = 'none'
    }, window.getTransitionTime(wrapper))
}

/** Запрос аякс на поиск */
const request = () => {
    mini.innerHTML = ''

    if (input.value.length < 3) {
        return;
    }

    const newParams = params()

    /** Запрос */
    // result.appendChild(preloader)
    searchAxios.get(form.dataset.ajax + '?' + newParams).then(response => {
        result.innerHTML = response.data
        result.style.display = 'block'
        result.classList.remove('hidden')
        result.style.opacity = '1'
    }).then(() => {
        const url = `${window.location.pathname}?${newParams}`;
        window.history.pushState({}, '', url);
    }).catch(response => {
        console.log(response.response.data.errors)
        result.innerHTML = ''
        Object.entries(response.response.data.errors).forEach(([field, errors]) => {
            errors.forEach(error => {
                const errorBlock = document.createElement('div')
                errorBlock.classList.add('msg-error')
                errorBlock.innerText = error
                result.appendChild(errorBlock)
            })
        })
    })
}

/** Объединяем параметры из формы с ГЕТ параметрами */
const params = () => {
    return new URLSearchParams({
        ...Object.fromEntries(new URLSearchParams(window.location.search)),
        ...Object.fromEntries(new URLSearchParams(new FormData(form)))
    })
        .toString()
}

/** Обработчик ввода текста и отправка поискового запроса */
input.addEventListener('input', e => {
    request();
})

/** Переключение типов поиска */
types.addEventListener('click', e => {
    if (e.target.tagName === 'BUTTON') {
        e.preventDefault()
        types.querySelectorAll('button').forEach(btn => {
            btn.classList.remove('text-main');
        });
        e.target.classList.add('text-main')
        const url = new URL(window.location);
        url.searchParams.set('search_type', e.target.dataset.searchType);
        window.history.pushState({}, '', url);
        input.focus()
        form.querySelector('input[name="search_type"]').value = e.target.dataset.searchType
        request() // search request
    }
})

/** Обработчик наведения на строку товара */
const miniRequest = (link, href) => {
    link.appendChild(preloader)
    searchAxios.get(href).then(response => {
        link.removeChild(preloader)
        mini.innerHTML = response.data
        mini.style.display = 'block'
    })

}
const debounceHover = createDebounce(miniRequest)
result.addEventListener('mouseover', e => {
    const link = e.target.closest('a');
    const href = link?.dataset.hoverLink

    if (!link || !href || !result.contains(link)) {
        return
    }
    debounceHover(link, href)
})

if(cleearSearchBtn) {
    cleearSearchBtn.addEventListener('click', e => {
        input.value = ''
        result.innerHTML = ''
    })
}
