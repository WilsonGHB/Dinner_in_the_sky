// Wacht totdat de pagina volledig is geladen
document.addEventListener("DOMContentLoaded", () => {
    // Selecteer het telefoonnummer-invoerveld via ID
    const phoneInput = document.getElementById("phone");

    // Controleer of het invoerveld bestaat in de DOM
    if (!phoneInput) {
        console.error("Telefoonnummer veld met id='phone' niet gevonden!");
        return;
    }

    console.log("Telefoonnummer validatie actief!");

    // Stel een maximale lengte in voor het telefoonnummer
    const MAX_LENGTH = 15;

    // Voeg een eventlistener toe voor live validatie
    phoneInput.addEventListener("input", function () {
        // Verkrijg de huidige waarde van het invoerveld
        let value = this.value;

        // Sta alleen één "+" aan het begin toe
        if (value.indexOf("+") > 0) {
            value = value.replace(/\+/g, ""); // Verwijder alle "+"-tekens
            value = "+" + value; // Voeg een enkele "+" toe aan het begin
        }

        // Verwijder alle niet-toegestane tekens (zoals letters en speciale symbolen)
        value = value.replace(/[^0-9+ ]/g, "");

        // Beperk de lengte van het invoerveld tot de maximale lengte
        if (value.length > MAX_LENGTH) {
            value = value.slice(0, MAX_LENGTH); // Trim de waarde
        }

        // Werk het invoerveld bij met de opgeschoonde waarde
        this.value = value;
    });
});

// Beginwaarden van de timer (in seconden)
let countdownTime = 10 * 60; // 10 minuten
const timerElement = document.getElementById('timer'); // Timer element

// Functie om de timer bij te werken
function updateTimer() {
    const minutes = Math.floor(countdownTime / 60); // Bereken minuten
    const seconds = countdownTime % 60; // Bereken resterende seconden
    timerElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`; // Format: MM:SS

    countdownTime--; // Verminder de tijd met 1 seconde

    // Stop de timer wanneer deze nul bereikt
    if (countdownTime < 0) {
        clearInterval(timerInterval); // Stop de afteltimer
        timerElement.textContent = "00:00"; // Reset de timerweergave naar 00:00
    }
}

// Timer starten
updateTimer(); // Direct bijwerken bij het laden van de pagina
const timerInterval = setInterval(updateTimer, 1000); // Update de timer elke seconde