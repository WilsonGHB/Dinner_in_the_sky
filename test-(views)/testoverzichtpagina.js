document.addEventListener('DOMContentLoaded', function () {
    const buttonContainers = document.querySelectorAll('.button-container');

    // Verkrijg de bestelknop via de klasse
    const bestelButton = document.querySelector('.summary-button');

    // Haal de prijs op uit sessionStorage
    const totaalPrijs = sessionStorage.getItem("totaalPrijs");
    const subtotaalElement = document.getElementById("subtotaal");
    const totaalPrijsElement = document.getElementById("totaalPrijs");

    // Controleer of de prijs beschikbaar is in sessionStorage
    if (totaalPrijs && totaalPrijsElement && subtotaalElement) {
        // Update de prijs in de weergave-elementen
        totaalPrijsElement.textContent = `€ ${parseFloat(totaalPrijs).toFixed(2)}`;
        subtotaalElement.textContent = `€ ${parseFloat(totaalPrijs).toFixed(2)}`; // Als het subtotaal hetzelfde is als het totaal
    }

    // Voeg een klikgebeurtenis toe aan de bestelknop
    bestelButton.addEventListener('click', function () {
        // Redirect naar de opgegeven URL (verander de URL naar je eigen pad)
        window.location.href = '../Views/betaalpagina.php';
    });

    // Logica voor gastenaantal aanpassen
    buttonContainers.forEach(container => {
        const decreaseBtn = container.querySelector('.button-decrease');
        const increaseBtn = container.querySelector('.button-increase');
        const guestCountDisplay = container.querySelector('.guest-count');

        let guestCount = parseInt(guestCountDisplay.textContent, 10);

        decreaseBtn.addEventListener('click', function () {
            guestCount = Math.max(1, guestCount - 1);
            guestCountDisplay.textContent = guestCount;
        });

        increaseBtn.addEventListener('click', function () {
            guestCount = Math.min(8, guestCount + 1);
            guestCountDisplay.textContent = guestCount;
        });
    });
});
