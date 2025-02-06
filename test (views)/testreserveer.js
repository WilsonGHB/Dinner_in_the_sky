// Check of aantalPersonen bestaat (wordt dynamisch ingesteld in process.php)
if (typeof aantalPersonen !== 'undefined') {
    // Kleuren array
    const kleuren = ['#FF5733', '#33FF57', '#3357FF', '#FF33B8', '#FF8C33', '#A833FF', '#33FFF1', '#FFFF33'];

    // Selecteer de elementen
    const table = document.getElementById('circleTable');
    const legend = document.getElementById('legend');

    // Berekeningen voor het verdelen van stoelen rond de tafel
    const centerX = 150; // Midden-x (uitgaande van 300px breedte)
    const centerY = 150; // Midden-y (uitgaande van 300px hoogte)
    const radius = 120; // Cirkelstraal

    // Stoelen plaatsen
    for (let i = 0; i < aantalPersonen; i++) {
        const angle = (i / aantalPersonen) * (2 * Math.PI);
        const x = centerX + radius * Math.cos(angle) - 25;
        const y = centerY + radius * Math.sin(angle) - 25;

        // Maak een stoel
        const chair = document.createElement('div');
        chair.className = 'chair';
        chair.style.left = `${x}px`;
        chair.style.top = `${y}px`;
        chair.style.backgroundColor = kleuren[i % kleuren.length];
        chair.textContent = i + 1;
        table.appendChild(chair);

        // Voer de kleurenlegenda in
        const legendItem = document.createElement('div');
        legendItem.className = 'legend-item';

        const legendColor = document.createElement('div');
        legendColor.className = 'legend-color';
        legendColor.style.backgroundColor = kleuren[i % kleuren.length];

        const legendText = document.createElement('span');
        legendText.textContent = `Stoel ${i + 1}`;

        legendItem.appendChild(legendColor);
        legendItem.appendChild(legendText);
        legend.appendChild(legendItem);
    }
}

// Functie om stoelen in een cirkel te positioneren
function positionChairs(table) {
    const chairs = table.querySelectorAll('.chair');
    const tableRadius = table.offsetWidth / 2; // Halve breedte van de tafel
    const chairRadius = tableRadius - 30; // Verminder een beetje om binnen de rand te blijven

    chairs.forEach((chair, index) => {
        const angle = (index * 360 / chairs.length) * (Math.PI / 180); // Hoek per stoel in radialen
        const x = tableRadius + chairRadius * Math.cos(angle); // Bereken x-positie
        const y = tableRadius + chairRadius * Math.sin(angle); // Bereken y-positie

        // Stel de linker- en bovenpositie van de stoel in
        chair.style.left = `${x}px`;
        chair.style.top = `${y}px`;
    });
}

// Selecteer alle bestaande tafels en pas de stoelen aan
document.querySelectorAll('.round-table').forEach(table => {
    positionChairs(table);
});

// Wanneer een nieuwe tafel wordt geladen
function addNewTable() {
    const main = document.querySelector('main');

    // Dynamisch een nieuwe tafel maken
    const newTable = document.createElement('div');
    newTable.className = 'round-table'; // Voeg de juiste styles toe
    newTable.innerHTML = `
        <div class="chair"></div>
        <div class="chair"></div>
        <div class="chair"></div>
        <div class="chair"></div>
    `;

    // Voeg de tafel toe aan de DOM
    main.appendChild(newTable);

    // Positioneer de stoelen rondom deze nieuwe tafel
    positionChairs(newTable);
}