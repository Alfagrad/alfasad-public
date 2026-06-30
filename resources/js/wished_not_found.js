import axios from 'axios';

// Второй экземпляр без interceptors
const axiosFormInstance = axios.create();

// Функция для проверки времени действия ключа
function isPopupDismissedExpired() {
    const dismissedTimestamp = localStorage.getItem('popupDismissed');
    if (!dismissedTimestamp) return false;

    const now = new Date().getTime();
    const dismissedTime = parseInt(dismissedTimestamp, 10);

    // Проверяем, прошло ли 24 часа (24 * 60 * 60 * 1000 миллисекунд)
    return now - dismissedTime >= 24 * 60 * 60 * 1000;
}

// Удаляем ключ, если срок истек
if (isPopupDismissedExpired()) {
    localStorage.removeItem('popupDismissed');
}

// Отправка формы
document.getElementById('wished-popup').addEventListener('submit', function (e) {
    e.preventDefault();

    const formData = new FormData(this);
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');

    errorMessage.style.display = 'none';
    successMessage.textContent = 'Отправляем...';
    successMessage.style.display = 'block';
    axiosFormInstance.post('/wished-not-found-submit', formData)
        .then(function (response) {
            successMessage.textContent = 'Форма успешно отправлена!';
            document.getElementById('wished-popup').reset();
            setTimeout(() => {
                successMessage.style.display = 'none';
                anime({
                    targets: '#wished-popup',
                    opacity: [1, 0],
                    translateY: [0, 20],
                    easing: 'easeInQuad',
                    duration: 500,
                    complete: function () {
                        document.getElementById('wished-popup').style.display = 'none';
                        localStorage.setItem('popupDismissed', new Date().getTime().toString());
                    }
                });
            }, 3000);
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
        targets: '#wished-popup',
        opacity: [1, 0],
        translateY: [0, 20],
        easing: 'easeInQuad',
        duration: 500,
        complete: function () {
            document.getElementById('wished-popup').style.display = 'none';
            // Записать в localStorage, чтобы форма не показывалась снова, с временной меткой
            localStorage.setItem('popupDismissed', new Date().getTime().toString());
        }
    });
});

// Показ попапа, если его еще не скрывали
if (typeof(Storage) !== "undefined" && (!localStorage.getItem('popupDismissed') || isPopupDismissedExpired())) {
    setTimeout(function () {
        anime({
            targets: '#wished-popup',
            opacity: [0, 1],
            translateY: [20, 0],
            easing: 'easeOutQuad',
            duration: 500,
            begin: function () {
                document.getElementById('wished-popup').style.display = 'block'; // Показываем элемент перед началом анимации
            }
        });
    }, 10000);
}
