// Functie om sessies dynamisch te genereren
const generateSessions = (startDate, endDate) => {
    const sessions = {
        lunch: {},
        dinner: {},
        tapas: {},
        cocktail: {}
    };

    const currentDate = new Date(startDate);
    const lastDate = new Date(endDate);

    // Loop door elke dag in het bereik
    while (currentDate <= lastDate) {
        const dateStr = currentDate.toISOString().split('T')[0]; // Formatteer als "YYYY-MM-DD"
        const dayOfWeek = currentDate.getDay(); // Dag van de week: 0 = zondag, 6 = zaterdag

        // Voeg lunch- en diner-sessies toe (iedere dag)
        sessions.lunch[dateStr] = ['12:00', '13:30'];
        sessions.dinner[dateStr] = ['18:00', '19:30'];

        // Voeg tapas- en cocktail-sessies toe alleen in het weekend (zaterdag en zondag)
        if (dayOfWeek === 0 || dayOfWeek === 6) {
            sessions.tapas[dateStr] = ['15:00', '16:00'];
            sessions.cocktail[dateStr] = ['20:00'];
        }

        // Ga naar de volgende dag
        currentDate.setDate(currentDate.getDate() + 1);
    }

    return sessions;
};


const sessions = generateSessions(new Date(), new Date('2025-09-24')); // Genereer sessies tot september 2025


document.addEventListener('DOMContentLoaded', function () {
    // Selecteer de kalender-container in je HTML
    var calendarEl = document.getElementById('calendar');

    // Initialiseer de kalender via FullCalendar
    var calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'nl',
        initialView: 'dayGridMonth', // Kies een standaardweergave (maandweergave)
        headerToolbar: { // Stel navigatiebalk in
            left: 'prev', // Knoppen links
            center: 'title', // Titel in het midden
            right: 'next' // Knoppen rechts
        },
        events: [ // Voeg testevenementen toe (je kunt dynamische data gebruiken via een API)
            {
                title: 'Evenement 1', // Titel van het evenement
                start: '2023-11-05' // Begindatum
            },
            {
                title: 'Meerdaags Evenement',
                start: '2023-11-10', // Begindatum
                end: '2023-11-12' // Einddatum
            },
            {
                title: 'Gehele dag evenement',
                start: '2023-11-15',
                allDay: true // Markeer als "hele dag"-evenement
            }
        ],
        editable: true, // Laat gebruikers gebeurtenissen verplaatsen of aanpassen
        selectable: true, // Voeg mogelijkheid toe om dagen te selecteren
        dayMaxEvents: true, // Toon een indicator als er teveel evenementen zijn op één dag
        select: function (info) {
            // Haal de geselecteerde datum op
            var selectedDate = info.startStr; // Dit is de gekozen datum

            // Update de sessies op basis van de geselecteerde datum
            updateSessions(selectedDate);
        }
    });

    // Render de kalender
    calendar.render();

    // Functie om sessies bij te werken op basis van de geselecteerde datum
    function updateSessions(selectedDate) {
        // De container voor de dynamische sessies
        const sessionsContainer = document.getElementById('sessions-container');

        // Voor deze datum, krijg de lunch- en diner-sessies
        const availableSessions = {
            lunch: sessions.lunch[selectedDate] || [],
            dinner: sessions.dinner[selectedDate] || [],
            tapas: sessions.tapas[selectedDate] || [],
            cocktail: sessions.cocktail[selectedDate] || []
        };

        // Loop door de blokken en vul ze met de juiste informatie
        const blockContainer = document.querySelector('.block-container');
        const blocks = blockContainer.querySelectorAll('.block');

        blocks.forEach((block, index) => {
            const blockTitle = block.querySelector('.block-title');
            const blockSubtitles = block.querySelectorAll('.block-subtitle');

            switch (index) {
                case 0:
                    blockTitle.textContent = 'Lunch';
                    blockSubtitles[0].textContent = `Welkom ${availableSessions.lunch[0]}`;
                    blockSubtitles[1].textContent = `Take-off ${availableSessions.lunch[1]}`;
                    break;
                case 1:
                    blockTitle.textContent = 'Dinner';
                    blockSubtitles[0].textContent = `Welkom ${availableSessions.dinner[0]}`;
                    blockSubtitles[1].textContent = `Take-off ${availableSessions.dinner[1]}`;
                    break;
                case 2:
                    blockTitle.textContent = 'Cocktail & Tapas';
                    blockSubtitles[0].textContent = `Welkom ${availableSessions.cocktail[0]}`;
                    blockSubtitles[1].textContent = `Take-off ${availableSessions.tapas[0]}`;
                    break;
            }
        });
    }
});