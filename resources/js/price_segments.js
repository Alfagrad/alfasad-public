import axios from 'axios'
import PartnerSegmentSelectedEvent from './events/PartnerSegmentSelectedEvent'
import Messages from './plugins/Messages'

const request = axios.create()

const messages = new Messages()

/** Блок с формой */
const block = document.getElementById('price-segments')

/** Форма */
const form = block.querySelector('form')

/** Элемент для отображения статуса */
const status = document.createElement('div')

form.addEventListener('change', e => {
    request.post('/profile/segment', { uuid: e.target.value })
        .then(response => {
            messages.success(response.data.message, block)

            /** Поджигаем событие */
            window.dispatchEvent(new PartnerSegmentSelectedEvent(e.target.value, e.target.closest('label').innerText))
        })
        .catch(error => {
            messages.error(error.response.data.message, block)
            form.appendChild(status)
        })
})
