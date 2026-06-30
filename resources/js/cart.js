/** Очищаем LocalStorage в случае успешного заказа */
document.addEventListener('DOMContentLoaded', () => {
    if (window.orderData?.success) {
        localStorage.removeItem('cart_form');
    }
});

/** Строка товара */
const getItem = (event) => event.target.closest('.cart-item')

/** Коллбэки получения значений */
const getText = block => block.innerText
const getValue = block => block.value

/** Коллбэк подсчета суммы */
const sum = (selector, getter) => parseFloat([...document.querySelectorAll(selector)].map(block => parseFloat(getter(block))).reduce((start, add) => start + add, 0).toFixed(2))

/** Коллбэк рассчета нового значения с округлением */
const calculate = (val, count) => parseFloat(parseFloat(parseFloat(val) * count).toFixed(2))

/** Коллбэк обновления данных */
const update = (item, selector, data) => [...item.querySelectorAll(selector)].forEach(block => block.innerText = data)

const refresh = () => {
    /** Количество товаров */
    setTimeout(() => {
        update(document, '.js-items-sum', sum('.count', getValue))
    }, 100)

    /** Количество позиций */
    update(document, '.js-positions-sum', document.querySelectorAll('.cart-item').length)

    /** Общий вес */
    update(document, '.js-weight-sum', sum('.js-weight', getText))

    /** Сумма корзины */
    update(document, '.js-sum', sum('.js-calculated-sum-price', getText))

    /** Экономия суммарная */
    update(document, '.js-benefit-sum', sum('.js-benefit', getText))
}

/** Изменение количества */
window.addEventListener('count-updated', event => {
    /** Строка товара */
    const item = getItem(event)

    /** Количество */
    const count = parseInt(event.detail[0].count)

    /** Сумма строки */
    update(item, '.js-calculated-sum-price', calculate(item.querySelector('.js-calculated-price').innerText, count))

    /** Вес строки */
    update(item, '.js-weight', calculate(item.querySelector('.js-weight').dataset.weight, count))

    /** Экономия строки */
    // update(item, '.js-benefit', calculate(item.querySelector('.benefit').dataset.benefitRub, count))

    refresh()

});

/** Удаление товара */
window.addEventListener('cart-updated', event => {
    /** Строка товара */
    const item = getItem(event)

    new Promise(resolve => {
        /** Удаление товара */
        item.querySelectorAll(':scope > div').forEach(block => {
            block.style.transition = 'opacity .3s'
            block.style.opacity = '0'
        })
        setTimeout(() => {
            item.remove()
            resolve()
        }, 300)
    }).then(() => {
        refresh()
    })

});

document.querySelector('.cart-actions')?.addEventListener('mouseenter', (e) => {
    e.target.querySelector('.arrowed').classList.add('rotated')
    const sub = e.target.querySelector('.h-0')
    sub.style.transition = 'height .3s'
    sub.style.height = `${sub.scrollHeight}px`
})

document.querySelector('.cart-actions')?.addEventListener('mouseleave', (e) => {
    e.target.querySelector('.arrowed').classList.remove('rotated')
    const sub = e.target.querySelector('.h-0')
    sub.style.height = '0px'
})

document.querySelector('.cart-actions')?.addEventListener('click', (e) => {
    if (e.target.type !== 'submit') {
        return
    }
    const form = e.target.closest('form')
    const items = [...document.getElementsByClassName('cart-bulk')].map(input => input.checked ? input.value : null).filter(i => i)
    items.forEach(uuid => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = `items[]`;
        input.value = uuid;
        form.appendChild(input);
    });

    // e.preventDefault()
})



document.querySelectorAll('#addresses input').forEach(input => input.addEventListener('change', (e) => {
    setDeliveryAddress(e.target)
    // e.target.closest('form').querySelector('input[name="address_text"]').value = e.target.value
}))

/** Сохранение введенных данных при перезагрузке страницы */
document.querySelectorAll('#order-form .rememberable').forEach(el => {
    el.addEventListener('input', () => {
        const formData = new FormData(document.getElementById('order-form'));
        localStorage.setItem('cart_form', JSON.stringify(Object.fromEntries(formData)));
    });
});

/** Восстановление введенных данных при загрузке */
document.addEventListener('DOMContentLoaded', () => {
    const cartForm = localStorage.getItem('cart_form');
    if (cartForm) {
        const data = JSON.parse(cartForm);
        Object.entries(data).forEach(([name, value]) => {
            const el = document.querySelectorAll(`[name="${name}"]`);
            if (el && el.length > 0 && el[0].classList.contains('rememberable')) {
                if (el[0].type == 'checkbox') {
                    el[0].checked = true;
                }
                else if (el[0].type == 'radio') {
                    el.forEach(el => {
                        if (el.value == value) {
                            el.checked = true;
                            setDeliveryAddress(el)
                        }
                    })
                }
                else {
                    el[0].value = value
                }
            }
        });
    }
});

document.querySelectorAll('input[name="agreement_uuid"]').forEach(el => {
    el.addEventListener('input', () => {
        document.dispatchEvent(new CustomEvent('cart-updating'))
    })
})

/** Блокировка корзины при обработке запроса */
document.addEventListener('cart-updating', e => {
    const btn = document.getElementById('order-store')
    btn.classList.remove('hover')
    btn.classList.add('disabled')
    btn.disabled = true
});

const setDeliveryAddress = block => block.closest('form').querySelector('input[name="address_text"]').value = block.value

