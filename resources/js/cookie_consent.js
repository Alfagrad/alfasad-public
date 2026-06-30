import axios from 'axios'
import CookieConsentSelected from './events/CookieConsentSelected'

const modal = document.getElementById('cookie_consent_modal');
const cookieAxios = axios.create();

[...document.getElementsByClassName('cookie_consent')].forEach(consent => {
    consent.addEventListener('submit', e => {
        request(e)
        if (modal) {
            hide(modal)
        }
    })
})

const profile = document.getElementById('cookie_consent_profile')
if (profile) {
    profile.addEventListener('submit', e => {
        const response = request(e)
        message(profile, response)
    })
}

const request = e => {
    e.preventDefault()
    const form = e.target.closest('form')
    return new Promise(resolve => {
        form.appendChild(window.preloader())
        resolve()
    }).then(() => {
        return cookieAxios.post(form.action, new FormData(form))
    }).then(() => {
        window.dispatchEvent(new CookieConsentSelected)
    })
}

const hide = block => {
    block.style.bottom = '-100%'
    block.style.opacity = '0'
}

const message = (block, response) => {
    response.then(() => {
        return cookieAxios.get('/cookie/refresh')
    }).then(data => {
        block.style.opacity = 0
        setTimeout(() => {
            block.innerHTML = data.data
            block.style.opacity = 1
        }, window.getTransitionTime(block))

    })
}

window.addEventListener(CookieConsentSelected.name, e => {
    [...document.getElementsByClassName('cookie-consent-declined-stub')].forEach(stub => {
        const path = stub.dataset.cookie_consent_path
        cookieAxios.get('/cookie/stub/' + path)
            .then(response => stub.parentElement.innerHTML = response.data)
            .catch(error => console.error(error))
    })
})