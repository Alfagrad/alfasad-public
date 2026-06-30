// Инициализация intl-tel-input для всех полей с классом phone-mask
const inputs = document.querySelectorAll(".phone-mask");

inputs.forEach(input => {
    const iti = window.intlTelInput(input, {
        initialCountry: "by", // Установить Беларусь как страну по умолчанию
        separateDialCode: true,
        onlyCountries: ['by', 'ru'], // Ограничиваем выбор только Беларусью и Россией
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/utils.js",
    });

    // Устанавливаем ограничение по символам в зависимости от выбранной страны
    function updateMaxLength() {
        const selectedCountry = iti.getSelectedCountryData();
        if (selectedCountry.iso2 === "by") {
            input.setAttribute("maxlength", "12");
        } else if (selectedCountry.iso2 === "ru") {
            input.setAttribute("maxlength", "15");
        }
    }

    // При смене страны обновляем ограничение по символам
    input.addEventListener("countrychange", updateMaxLength);

    // Применяем маску для ввода
    input.addEventListener("input", () => {
        const selectedCountry = iti.getSelectedCountryData();
        const rawNumber = input.value.replace(/\D/g, ""); // Убираем все нецифровые символы
        let formattedNumber = rawNumber;

        // Устанавливаем маску для Беларуси
        if (selectedCountry.iso2 === "by") {
            formattedNumber = rawNumber.replace(
                /(\d{2})(\d{3})(\d{2})(\d{2})/,
                "$1 $2-$3-$4"
            );
        }
        // Устанавливаем маску для России
        if (selectedCountry.iso2 === "ru") {
            formattedNumber = rawNumber.replace(
                /(\d{3})(\d{3})(\d{2})(\d{2})/,
                "($1) $2-$3-$4"
            );
        }

        // Обновляем значение поля
        input.value = formattedNumber;
    });

    // Устанавливаем начальное ограничение
    updateMaxLength();
});
