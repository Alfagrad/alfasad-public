document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.flash-class[data-id]').forEach(flashWindow => {
        let id = flashWindow.dataset.id;
        let isTimer = flashWindow.dataset.isTimer === "1";
        let timeLeft = isTimer ? parseInt(flashWindow.dataset.timeLeft, 10) : null;
        let countdownEl = document.getElementById('countdown-' + id);

        if (localStorage.getItem("flash-window-" + id) === "hidden") {
            flashWindow.remove();
            return;
        }

        if (isTimer && (isNaN(timeLeft) || timeLeft <= 0)) {
            closeFlashWindow(id);
            return;
        }

        setTimeout(() => {
            flashWindow.classList.remove("hidden", "opacity-0");
            flashWindow.classList.add("opacity-100");
        }, 100); // небольшая задержка, чтобы не мигало

        if (isTimer && countdownEl) {
            function updateTimer() {
                if (timeLeft <= 0) {
                    closeFlashWindow(id);
                    return;
                }

                let hours = Math.floor(timeLeft / 3600);
                let minutes = Math.floor((timeLeft % 3600) / 60);
                let seconds = timeLeft % 60;

                countdownEl.innerText = hours > 0
                    ? `Осталось: ${hours}ч ${minutes}м ${seconds}с`
                    : `Осталось: ${minutes}м ${seconds}с`;

                timeLeft--;
                setTimeout(updateTimer, 1000);
            }

            updateTimer();
        }
    });
});

function closeFlashWindow(id) {
    let windowEl = document.getElementById('flash-window-' + id);

    if (windowEl) {
        windowEl.style.transition = "transform 0.3s ease-out, opacity 0.3s ease-out";
        windowEl.style.transform = "translateX(100%)";
        windowEl.style.opacity = "0";

        setTimeout(() => windowEl.remove(), 300);

        localStorage.setItem("flash-window-" + id, "hidden");

        setTimeout(() => {
            localStorage.removeItem("flash-window-" + id);
        }, 24 * 60 * 60 * 1000);
    }
}

    window.closeFlashWindow = closeFlashWindow;

