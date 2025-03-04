document.addEventListener('DOMContentLoaded', function () {
    const numberOfGuests = parseInt(sessionStorage.getItem('numberOfGuests'), 10) || 0;
    const selectedSession = sessionStorage.getItem('selectedSession');

    document.getElementById('numberOfGuests').textContent = numberOfGuests;
    document.getElementById('selectedSession').textContent = selectedSession !== 'all' ? selectedSession : 'Geselecteerde Categorie: all';

    const seatingChartContainer = document.getElementById('seating-chart');
    const guestAssignmentsContainer = document.getElementById('guest-assignments');

    const tables = 8;
    const seatsPerTable = 4;
    let guestCount = numberOfGuests;

    for (let i = 1; i <= tables; i++) {
        const tableDiv = document.createElement('div');
        tableDiv.classList.add('table');
        seatingChartContainer.appendChild(tableDiv);

        const tableNumberDiv = document.createElement('div');
        tableNumberDiv.classList.add('table-number');
        tableNumberDiv.textContent = `Tafel ${i}`;
        tableDiv.appendChild(tableNumberDiv);

        const seatContainer = document.createElement('div');
        seatContainer.classList.add('seat-container');
        tableDiv.appendChild(seatContainer);

        for (let j = 1; j <= seatsPerTable; j++) {
            const seatDiv = document.createElement('div');
            seatDiv.classList.add('seat');
            if (guestCount > 0) {
                guestCount--;
                seatDiv.classList.add('reserved');

                const guestAssignmentDiv = document.createElement('div');
                guestAssignmentDiv.classList.add('guest-assignment');
                guestAssignmentDiv.textContent = `Gast ${numberOfGuests - guestCount} - Tafel ${i}`;
                guestAssignmentsContainer.appendChild(guestAssignmentDiv);
            }
            seatContainer.appendChild(seatDiv);
        }
    }

    const gaVerderButton = document.getElementById('gaVerderButton');
    gaVerderButton.addEventListener('click', function () {
        const menu = document.getElementById('menu').value;
        sessionStorage.setItem('numberOfGuests', numberOfGuests);
        sessionStorage.setItem('selectedSession', menu);
        window.location.href = 'test-(views)/testbetaalpagina.php';  // Ensure this path is correct
    });
});