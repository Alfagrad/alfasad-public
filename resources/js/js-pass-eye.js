document.addEventListener('DOMContentLoaded', () => {
    const eyeIcon = document.querySelector('.js-pass-eye');
    const passwordInput = document.querySelector('#password-input');

    if (eyeIcon && passwordInput) {
        eyeIcon.addEventListener('click', () => {
            const inputType = passwordInput.getAttribute('type');
            if (inputType === 'password') {
                passwordInput.setAttribute('type', 'text');
                eyeIcon.setAttribute('title', 'Скрыть символы');
            } else {
                passwordInput.setAttribute('type', 'password');
                eyeIcon.setAttribute('title', 'Показать символы');
            }
        });
    }
});
