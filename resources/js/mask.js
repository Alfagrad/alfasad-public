const element = document.querySelector('.phone-mask');

// Настройки маски
const maskOptions = {
    mask: '+{375}(00)000-00-00'
};

// Применяем маску
if (element) {
    const mask = IMask(element, maskOptions);
}
