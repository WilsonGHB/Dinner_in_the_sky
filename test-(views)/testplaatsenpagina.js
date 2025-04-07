document.addEventListener('DOMContentLoaded', function () {
    const numberOfGuests = parseInt(sessionStorage.getItem('numberOfGuests'), 10) || 0;
    const selectedSession = sessionStorage.getItem('selectedSession');

    document.getElementById('tf-numberOfGuests').textContent = numberOfGuests;
    document.getElementById('tf-selectedSession').textContent = selectedSession !== 'all' ? selectedSession : 'Geselecteerde Categorie: all';

    const seatingChartContainer = document.getElementById('tf-seating-chart');
    const guestAssignmentsContainer = document.getElementById('tf-guest-assignments');

    // Haal de tafels op via de PHP get_tafels.php
    fetch('get_tafels.php') // Dit is het PHP-bestand dat de tafels ophaalt
        .then(response => response.json())
        .then(tafels => {
            let guestCount = numberOfGuests;

            // Loop door de tafels en genereer het overzicht
            tafels.forEach(table => {
                const tableDiv = document.createElement('div');
                tableDiv.classList.add('tf-table');
                tableDiv.dataset.tableId = table.id; // Tafel id toevoegen aan het element
                seatingChartContainer.appendChild(tableDiv);

                const tableNumberDiv = document.createElement('div');
                tableNumberDiv.classList.add('tf-table-number');
                tableNumberDiv.textContent = `Tafel ${table.tafel_nummer}`;
                tableDiv.appendChild(tableNumberDiv);

                const seatContainer = document.createElement('div');
                seatContainer.classList.add('tf-seat-container');
                tableDiv.appendChild(seatContainer);

                // Controleer de status van de tafel
                let seatsAvailable = 4; // Stel in op het aantal stoelen per tafel
                for (let i = 1; i <= seatsAvailable; i++) {
                    const seatDiv = document.createElement('div');
                    seatDiv.classList.add('tf-seat');

                    // Als de tafel bezet is, voeg de klasse 'reserved' toe aan de stoel
                    if (table.status === 'bezet') {
                        seatDiv.classList.add('reserved');
                    }

                    seatContainer.appendChild(seatDiv);
                }

                // Voeg een eventlistener toe om de tafel te reserveren bij klik
                tableDiv.addEventListener('click', function () {
                    const tableId = table.id; // Tafel-ID uit de database
                    // Stuur een POST-verzoek naar de PHP voor het updaten van de tafelstatus
                    fetch('update_tafel_status.php', {
                        method: 'POST',
                        body: JSON.stringify({ tableId: tableId }),
                        headers: {
                            'Content-Type': 'application/json'
                        }
                    }).then(response => {
                        // Na succesvolle reservering, navigeer naar de betaalpagina
                        window.location.href = 'test-(views)/testbetaalpagina.php';
                    });
                });
            });

        }).catch(error => {
        console.error('Fout bij het ophalen van tafels:', error);
    });

    const gaVerderButton = document.getElementById('tf-gaVerderButton');
    gaVerderButton.addEventListener('click', function () {
        const menu = document.getElementById('menu').value;
        sessionStorage.setItem('numberOfGuests', numberOfGuests);
        sessionStorage.setItem('selectedSession', menu);
        window.location.href = 'test-(views)/testbetaalpagina.php';
    });
});
