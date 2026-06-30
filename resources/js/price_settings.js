import { keyBy } from "lodash"
import axios from 'axios'
import Preloader from "./plugins/Preloader"
import Messages from "./plugins/Messages"
import PartnerSegmentSelectedEvent from "./events/PartnerSegmentSelectedEvent"

const preloader = new Preloader()
const messages = new Messages()

/** Axios и перехватчики */
const request = axios.create();
request.interceptors.request.use(config => {
    preloader.show(groups['is_active'])
    return config
});
request.interceptors.response.use(response => {
    preloader.hide(groups['is_active'])
    return response
})

/** Блок всех настроек */
const block = document.getElementById('price-settings')

/** Группы инпутов с ключами name */
const groups = keyBy(block.getElementsByClassName('form-group'), o => o.getElementsByTagName('input')[0]?.name)

/**
 * Обработчик события изменения инпута
 */
block.addEventListener('change', e => {
    const input = e.target

    /** Показываем/скрываем соглашения */
    if (input.name === 'is_active') {
        toggleAgreements(input.value)
    }

    /** Если выбрано использовать соглашение, но не выбрано соглашение - отваливаемся*/
    if (value(groups['is_active']) == 1 && !value(groups['agreement'])) {
        return
    }

    /** Запрос */
    request.post('/profile/price-settings', {
        _token: csrf(),
        agreement_uuid: value(groups['agreement']),
        include_logistics_stage: value(groups['include_logistics_stage']),
        is_active: value(groups['is_active']),
    }).then(response => {
        messages.success(response.data.message, input.closest('.form-group'))
    }).catch(error => {
        preloader.hide(groups['is_active'])
        messages.error(Object.values(error.response.data.errors)[0][0], block)
    })
})

/**
 * Включает/выключает соглашения
 * @param {boolean}
 */
const toggleAgreements = show => {
    if (show == 1) {
        groups['agreement'].style.display = 'block'
        groups['agreement'].style.height = groups['agreement'].scrollHeight + 'px'
        setTimeout(() => {
            groups['agreement'].style.height = 'auto'
        }, 100);
    } else {
        groups['agreement'].style.height = groups['agreement'].scrollHeight + 'px'
        setTimeout(() => {
            groups['agreement'].style.height = '0px'
        }, 10);

        setTimeout(() => {
            groups['agreement'].style.display = 'none'
        }, 100);
    }
}

/** Значения радиокнопки */
const value = block => block.querySelector('input:checked')?.value

/** Обновление списка соглашений при изменении сегмента */
window.addEventListener(PartnerSegmentSelectedEvent.name, e => {
    axios.get('/refresh/view/components.agreements')
        .then(response => {
            /** Преобразуем ответ в DOM дерево */
            const parser = new DOMParser()
            const labels = parser.parseFromString(response.data, 'text/html').querySelectorAll('label')

            const agreements = [...document.getElementsByClassName('agreements')]

            /** Удаляем существующие соглашение */
            agreements.forEach(block => block.querySelectorAll('label').forEach(label => label.remove()))

            /** Добавляем новые соглашения */
            agreements.forEach(block => labels.forEach(label => block.appendChild(label)))
        })
})
