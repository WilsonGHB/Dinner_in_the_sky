document.addEventListener('DOMContentLoaded', function () {
    const timer = document.getElementById('timer');
    const holdStatus = document.getElementById('holdStatus');
    if (!timer) {
        return;
    }

    let remainingSeconds = Number(timer.dataset.secondsRemaining);
    if (!Number.isInteger(remainingSeconds) || remainingSeconds < 0) {
        timer.textContent = 'Niet beschikbaar';
        return;
    }
    if (!holdStatus) {
        return;
    }

    let timerInterval;
    function renderTimer() {
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        timer.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        if (remainingSeconds === 0) {
            holdStatus.textContent = 'De tijdelijke tafeltoewijzing is verlopen. Ga terug en kies opnieuw een datum en sessie.';
            window.clearInterval(timerInterval);
            return;
        }
        remainingSeconds -= 1;
    }

    renderTimer();
    timerInterval = window.setInterval(renderTimer, 1000);
});
