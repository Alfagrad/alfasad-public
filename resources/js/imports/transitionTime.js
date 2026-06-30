export default function transitionTime(element) {
    const styles = window.getComputedStyle(element);

    let duration = styles.transitionDuration;
    let delay = styles.transitionDelay;

    // duration и delay могут содержать несколько значений через запятую (если анимируются несколько свойств)
    // берём только первое значение
    duration = duration.split(',')[0].trim();
    delay = delay.split(',')[0].trim();

    // Переводим duration
    let durationMs = 0;
    if (duration.includes('ms')) {
        durationMs = parseFloat(duration);
    } else if (duration.includes('s')) {
        durationMs = parseFloat(duration) * 1000;
    }

    // Переводим delay
    let delayMs = 0;
    if (delay.includes('ms')) {
        delayMs = parseFloat(delay);
    } else if (delay.includes('s')) {
        delayMs = parseFloat(delay) * 1000;
    }

    return durationMs + delayMs; // итоговая сумма
}