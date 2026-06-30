import axios from "axios"

let btn = document.getElementById('load-more')
const preloader = window.preloader({ position: '', classes: 'h-20 mt-2' })

/** Добавление обработка ленивой кнопки */
const addListener = () => {
    btn = document.getElementById('load-more')
    if (!btn) return;

    // Удаляем старый обработчик, если есть (предотвращаем дублирование)
    btn.removeEventListener('click', handleClick)
    
    // Добавляем новый обработчик
    btn.addEventListener('click', handleClick)

    /** Наблюдатель появления кнопки (IntersectionObserver) */
    setupIntersectionObserver(btn)
}

/** Обработчик клика */
const handleClick = (e) => {
    e.preventDefault()
    request(e.currentTarget.href)
}

/** Настройка IntersectionObserver для автоматической загрузки при скролле */
const setupIntersectionObserver = (element) => {
    // Удаляем старый observer, если есть
    if (window._loadMoreObserver) {
        window._loadMoreObserver.disconnect()
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target) // Отключаем наблюдение
                element.click() // Автоматически кликаем при появлении
            }
        })
    })
    
    // Сохраняем observer для возможной очистки
    window._loadMoreObserver = observer
    observer.observe(element)
}

document.addEventListener('contentUpdated', () => {
    addListener()
})

/** Наблюдатель за изменениями в DOM (как в рабочем примере) */
const mutationObserver = new MutationObserver((mutations) => {
    mutations.forEach((mutation) => {
        if (mutation.type === 'childList') {
            // Проверяем, появилась ли новая кнопка
            const newBtn = document.getElementById('load-more')
            if (newBtn && (!btn || newBtn !== btn)) {
                addListener()
            }
        }
    })
})

mutationObserver.observe(document.body, {
    childList: true,
    subtree: true
})

addListener();

/** Запрос */
const request = (href) => {
    const lazyAxios = axios.create()
    const block = btn.closest('div')
    new Promise(resolve => {
        /** Прелоадер */
        block.appendChild(preloader)
        btn.remove()
        resolve()
    }).then(() => {
        /** Запрос */
        return lazyAxios.get(href)
    }).then(response => {
        /** Добавление ответа */
        block.removeChild(preloader)
        block.insertAdjacentHTML('beforeend', response.data)
        addListener()
    }).catch((response) => {
        console.error(response)
    })
}
