const tableContainer = document.getElementById('tafelContainer');
const reservationId = Number(tableContainer.dataset.reservationId);
const reservationToken = tableContainer.dataset.reservationToken;
const overviewButton = document.getElementById('overviewButton');
let loadErrorMessage = 'De tafels konden niet worden geladen. Vernieuw de pagina of probeer het later opnieuw.';

if (!Number.isInteger(reservationId) || reservationId < 1 || !/^[a-f0-9]{64}$/i.test(reservationToken)) {
    tableContainer.textContent = 'De reserveringsgegevens ontbreken. Kies opnieuw een datum en sessie.';
} else {
    fetch(`../database/Tafels_met_stoelen.php?reservationId=${encodeURIComponent(reservationId)}&token=${encodeURIComponent(reservationToken)}`)
    .then(res => {
        return res.json().then(data => {
            if (!res.ok) {
                loadErrorMessage = data.error || loadErrorMessage;
                throw new Error(loadErrorMessage);
            }
            return data;
        });
    })
    .then(data => {
        const container = tableContainer;
        const tableIntro = document.getElementById('tableIntro');
        const reservation = data.reservation;
        container.innerHTML = '';

        const date = new Date(`${reservation.datum}T12:00:00`);
        const formattedDate = new Intl.DateTimeFormat('nl-NL', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);
        const selectedTable = data.tables.find(table => Number(table.tafel_id) === Number(reservation.tafel_id));
        if (!selectedTable) {
            throw new Error('De toegewezen tafel is niet beschikbaar in de tafelindeling.');
        }
        tableIntro.textContent = `${reservation.sessie} · ${formattedDate} · ${reservation.aantal_gasten} ${reservation.aantal_gasten === 1 ? 'gast' : 'gasten'} · tafel ${selectedTable.tafel_nummer}.`;

        data.tables.forEach(tafel => {
            const availableSeats = tafel.stoelen.filter(stoel => stoel.stoel_status === 'beschikbaar').length;
            const assignedSeats = tafel.stoelen.filter(stoel => stoel.stoel_status === 'toegewezen').length;
            const occupiedSeats = tafel.stoelen.filter(stoel => stoel.stoel_status === 'bezet').length;
            const isReservedForSession = Number(tafel.reservering_aantal_gasten) > 0;
            const isAssignedToYou = tafel.reservering_voor_jou === true;
            const tableStatus = isReservedForSession || availableSeats === 0 ? 'bezet' : 'beschikbaar';
            const isSelected = Number(tafel.tafel_id) === Number(reservation.tafel_id);
            const tableCard = document.createElement('div');
            tableCard.classList.add('table-card', tableStatus);
            if (isSelected) {
                tableCard.classList.add('selected');
            }
            tableCard.setAttribute('role', 'group');
            tableCard.setAttribute('aria-label', `Tafel ${tafel.tafel_nummer}`);

            const tableCircle = document.createElement('div');
            tableCircle.classList.add('table-circle');

            const seats = document.createElement('div');
            seats.classList.add('seats');

            tafel.stoelen.forEach(stoel => {
                const seat = document.createElement('div');
                seat.classList.add('seat-circle', stoel.stoel_status);
                seat.setAttribute('role', 'img');
                seat.setAttribute('aria-label', `Stoel ${stoel.stoel_nummer}: ${stoel.stoel_status}`);
                seats.appendChild(seat);
            });

            const info = document.createElement('div');
            info.classList.add('table-info');
            const tableNumber = document.createElement('h5');
            tableNumber.textContent = `Tafel ${tafel.tafel_nummer}`;
            const seatCount = document.createElement('p');
            if (isAssignedToYou) {
                seatCount.textContent = `${assignedSeats} van ${tafel.stoelen.length} stoelen aan jou toegewezen`;
            } else if (isReservedForSession) {
                seatCount.textContent = `${occupiedSeats} van ${tafel.stoelen.length} stoelen bezet voor deze sessie`;
            } else {
                seatCount.textContent = `${availableSeats} van ${tafel.stoelen.length} stoelen vrij`;
            }
            const status = document.createElement('span');
            status.classList.add('table-status', isSelected ? 'assigned' : tableStatus);
            status.textContent = isSelected
                ? 'Jouw tafel'
                : isReservedForSession
                    ? 'Bezet voor deze sessie'
                    : tableStatus === 'beschikbaar' ? 'Beschikbaar' : 'Volzet';
            info.append(tableNumber, seatCount, status);

            tableCircle.appendChild(seats);
            tableCircle.appendChild(info);

            tableCard.appendChild(tableCircle);
            container.appendChild(tableCard);
        });
        overviewButton.disabled = false;
        overviewButton.addEventListener('click', function () {
            window.location.href = `../Views/overzicht.php?reservationId=${encodeURIComponent(reservation.id)}&token=${encodeURIComponent(reservationToken)}`;
        });
    })
    .catch(error => {
        tableContainer.textContent = loadErrorMessage;
        console.error('Fout bij het ophalen van tafels:', error);
    });
}
