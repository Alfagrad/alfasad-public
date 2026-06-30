import axios from 'axios';

// Второй экземпляр без interceptors
const axiosFormInstance = axios.create();

// Показать попап
document.getElementById('get-best-selling-btn').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('get-best-selling__popup').style.display = 'block';
    anime({
        targets: '#get-best-selling__popup',
        opacity: [0, 1],
        translateY: [20, 0],
        easing: 'easeInQuad',
        duration: 500
    });
});

// Закрыть попап по клику вне него
document.getElementById('get-best-selling__popup').addEventListener('click', function (e) {
    if (e.target.classList.contains('get-best-selling__popup')) {
        e.preventDefault();
        anime({
            targets: '#get-best-selling__popup',
            opacity: [1, 0],
            translateY: [0, 20],
            easing: 'easeInQuad',
            duration: 500,
            complete: function () {
                document.getElementById('get-best-selling__popup').style.display = 'none';
            }
        });
    }
});

// Отправка формы
document.getElementById('get-best-selling-form').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');

    errorMessage.style.display = 'none';
    successMessage.textContent = 'Отправляем...';
    successMessage.style.display = 'block';
    axiosFormInstance.post('/get-best-selling', formData)
        .then(function (response) {
            successMessage.textContent = 'Форма успешно отправлена!';
            document.getElementById('get-best-selling-form').reset();
            setTimeout(() => {
                successMessage.style.display = 'none';
                anime({
                    targets: '#get-best-selling__popup',
                    opacity: [1, 0],
                    translateY: [0, 20],
                    easing: 'easeInQuad',
                    duration: 500,
                    complete: function () {
                        document.getElementById('get-best-selling__popup').style.display = 'none';
                    }
                });
            }, 2000);
        })
        .catch(function (error) {
            successMessage.style.display = 'none';
            errorMessage.textContent = 'Ошибка отправки формы. Попробуйте еще раз.';
            errorMessage.style.display = 'block';
        });
});

// Закрытие попапа вручную
document.getElementById('close-popup').addEventListener('click', function () {
    event.stopPropagation();
    anime({
        targets: '#get-best-selling__popup',
        opacity: [1, 0],
        translateY: [0, 20],
        easing: 'easeInQuad',
        duration: 500,
        complete: function () {
            document.getElementById('get-best-selling__popup').style.display = 'none';
        }
    });
});
