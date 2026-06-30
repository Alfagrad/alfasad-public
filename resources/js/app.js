import axios from 'axios';
import $ from 'jquery';
window.$ = $;
window.jQuery = $;
export default $;
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
import Alpine from 'alpinejs'
import resize from '@alpinejs/resize'
if (window.Alpine === undefined) {
    Alpine.plugin(resize)
    window.Alpine = Alpine
    Alpine.start()
} else {
    window.Alpine.plugin(resize)
}
import './alpinejs'

import './alpinejs/width-visibility'

if (typeof window.loaded === 'undefined') {
    window.loaded = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    };
}


// Подключение зависимых скриптов
import './scripts/accordions';
import './scripts/dropdowns';
import './scripts/modals';

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

window.csrf = () => document.querySelector('meta[name="csrf-token"]').content

window.getTransitionTime = element => {
    const styles = window.getComputedStyle(element);

    let duration = styles.transitionDuration;
    let delay = styles.transitionDelay;

    // duration и delay могут содержать несколько значений через запятую (если анимируются несколько свойств)
    // берём только первое значение
    duration = duration.split(',')[0].trim();
    delay = delay.split(',')[0].trim();

    // Переводим duration
    let durationMs = 0;
    if (duration.includes('ms')) {
        durationMs = parseFloat(duration);
    } else if (duration.includes('s')) {
        durationMs = parseFloat(duration) * 1000;
    }

    // Переводим delay
    let delayMs = 0;
    if (delay.includes('ms')) {
        delayMs = parseFloat(delay);
    } else if (delay.includes('s')) {
        delayMs = parseFloat(delay) * 1000;
    }

    return durationMs + delayMs; // итоговая сумма
}

window.preloader = ({ position = 'absolute right-0 top-0', classes = '', margins = 'm-2' } = {}) => {
    const filter = string => string.split(' ').filter(Boolean)
    const preloader = document.createElement('div')
    preloader.classList.add('spinner', 'aspect-square', 'transition-opacity', 'm-auto', 'duration-300', 'opacity-0', ...filter(margins), ...filter(position), ...filter(classes))

    requestAnimationFrame(() => {
        window.opacityToggle(preloader)
    })

    return preloader
}

window.opacityToggle = (block, needDelete = false) => {
    return new Promise(resolve => {
        if (!block) {
            resolve()
        }
        if (block.classList.contains('opacity-0')) {
            block.classList.remove('opacity-0')
            block.classList.add('opacity-100')
            setTimeout(() => {
                resolve(block)
            }, window.getTransitionTime(block))
        } else {
            block.classList.remove('opacity-100')
            block.classList.add('opacity-0')
            if (needDelete) {
                setTimeout(() => {
                    block.remove()
                    resolve()
                }, window.getTransitionTime(block))
            }
        }
    })
}

window.createElementsFromHtml = html => {
    const template = document.createElement('template');
    template.innerHTML = html.trim(); // убираем лишние пробелы и переносы
    return Array.from(template.content.children);
    const wrapper = document.createElement('div');
    wrapper.innerHTML = html;
    return wrapper.firstElementChild;
}

window.findByKey = (arr, key, value) => {
    for (const item of arr) {
        if (item[key] === value) {
            return item
        }

        if (item.children) {
            const found = window.findByKey(item.children, key, value)
            if (found) {
                return found
            }
        }
    }
    return null
}

window.debounce = (func, delay = 300) => {
    let timeoutId
    return (...args) => {
        clearTimeout(timeoutId)
        timeoutId = setTimeout(() => {
            func.apply(this, args)
        }, delay)
    }
}

window.observeVisibility = (element, closure = null) => {
    closure ??= () => element.click()
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target); // Отключаем наблюдение
                closure() // Кликаем
            }
        });
    });
    observer.observe(element);
}

// import './vendor/awcodes/filament-tiptap-editor/resources/js/plugin.js'
