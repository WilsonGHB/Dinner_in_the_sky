// Aftellende timer (bijvoorbeeld 10 minuten in seconden)
let totalTime = 10 * 60; // 10 minuten in seconden

// Selecteer de timer in de DOM
const timerElement = document.getElementById("timer");

// Start de timer
const startTimer = setInterval(() => {
    const minutes = Math.floor(totalTime / 60);
    const seconds = totalTime % 60;

    // Timer display updaten
    timerElement.textContent =
        (minutes < 10 ? "0" : "") + minutes + ":" +
        (seconds < 10 ? "0" : "") + seconds;

    totalTime--;

    // Timer stoppen als tijd is verlopen
    if (totalTime < 0) {
        clearInterval(startTimer);
        alert("De tijd is op! Keer terug naar de winkelwagen.");
        window.location.href = "/"; // Doorverwijzing naar de gewenste pagina
    }
}, 1000);