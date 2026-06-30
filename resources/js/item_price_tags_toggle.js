/**
 * Переключение отображения типов цен по клику на блок с ценами
 */

// const items = document.querySelector('#items, .item-page_price-block, .carts-block')
const items = document.getElementsByClassName('price-types-togglable-block');

[...items].forEach(block => block.addEventListener('click', e => {
    if (e.target.classList.contains('price-types-block') || e.target.closest('.price-types-block')) {
        [...e.target.closest('.price-types-block').getElementsByClassName('price-type')].forEach(hidden => {
            hidden.style.height = parseFloat(hidden.style.height) > 0 ? '0px' : hidden.scrollHeight + 'px';
        });
    }
}));