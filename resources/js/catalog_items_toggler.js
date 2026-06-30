function findNextLinesBlock(element) {
    let el = element.parentElement;

    while (el = el.nextElementSibling) {
        if (el.classList.contains('js-lines-block')) {
            return el;
        }
    }
    return null;
}

function toggleCategory(element) {
    const el = findNextLinesBlock(element);

    if (el) {
        const isHidden = window.getComputedStyle(el).display === 'none';
        el.style.display = isHidden ? '' : 'none';
    }

    element.classList.toggle('toggled');
    element.textContent = element.classList.contains('toggled') ? '+' : '-';
}

document.addEventListener('click', function (e) {
    const toggler = e.target.closest('.js-catalog-toggler');

    if (!toggler) return;

    e.stopPropagation();
    toggleCategory(toggler);
});
