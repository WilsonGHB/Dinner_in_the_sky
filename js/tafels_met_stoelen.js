fetch('tafels_met_stoelen.php')
    .then(res => res.json())
    .then(tafels => {
        console.log(tafels);  // Log de ontvangen tafels data om te controleren
        const container = document.getElementById('tafelContainer');
        container.innerHTML = '';  // Leeg de container voordat we nieuwe inhoud toevoegen

        tafels.forEach(tafel => {
            const tableCard = document.createElement('div');
            tableCard.classList.add('table-card', tafel.tafel_status);

            const tableCircle = document.createElement('div');
            tableCircle.classList.add('table-circle', tafel.tafel_status);

            // Stoelen genereren
            const seats = document.createElement('div');
            seats.classList.add('seats');

            tafel.stoelen.forEach(stoel => {
                const seat = document.createElement('div');
                seat.classList.add('seat-circle', stoel.stoel_status);
                seats.appendChild(seat);
            });

            const info = document.createElement('div');
            info.classList.add('table-info');
            info.innerHTML = `
                <h5>Tafel ${tafel.tafel_nummer}</h5>
                <p>${tafel.stoelen.length} stoelen</p>
            `;

            tableCircle.appendChild(seats);
            tableCircle.appendChild(info);

            tableCard.appendChild(tableCircle);
            container.appendChild(tableCard);
        });
    })
    .catch(error => console.error('Fout bij het ophalen van de tafels:', error));
