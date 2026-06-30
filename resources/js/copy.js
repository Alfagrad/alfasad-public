/** Элемент для отображения статуса */
const msg = document.createElement('span');
msg.style.transition = 'opacity 0.3s ease'
msg.style.opacity = '0'
msg.style.lineHeight = 'inherit'

const show = (block) => {
    block.appendChild(msg)

    /**
     * Появление
     * Без задержки не работает transition
     */
    setTimeout(() => {
        msg.style.opacity = '1';
    }, 10);

    /** Пропадание */
    setTimeout(() => {
        msg.style.opacity = '0';
        setTimeout(() => block.removeChild(msg), 300);
    }, 3000)
}

[...document.getElementsByClassName('copy')].forEach(copy => copy.addEventListener('click', e => {
    navigator.clipboard.writeText(e.target.dataset.copy)
        .then(() => {
            /** Статус */
            msg.innerText = 'Скопировано'
            msg.classList.remove('msg-error')
            msg.classList.add('msg-success')
            show(e.target.parentElement)
        })
        .catch(err => {
            /** Статус */
            msg.innerText = 'Ошибка'
            msg.classList.remove('msg-success')
            msg.classList.add('msg-error')
            show(e.target.parentElement)
        });
}))