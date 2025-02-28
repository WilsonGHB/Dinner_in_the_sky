// Functie om sessies dynamisch te genereren
const generateSessions = (startDate, endDate) => {
    const sessions = {
        lunch: {},
        dinner1: {},
        dinner2: {},
        tapas: {},
        cocktail: {}
    };

    let currentDate = new Date(startDate);
    const lastDate = new Date(endDate);

    while (currentDate <= lastDate) {
        const dateStr = currentDate.toISOString().split('T')[0];
        const dayOfWeek = currentDate.getDay();

        sessions.lunch[dateStr] = ['12:00', '13:30'];
        sessions.dinner1[dateStr] = ['18:00', '19:30'];
        sessions.dinner2[dateStr] = ['19:30', '21:00'];

        if (dayOfWeek === 0 || dayOfWeek === 6) {
            sessions.tapas[dateStr] = ['15:00', '16:00'];
            sessions.cocktail[dateStr] = ['20:00'];
        }

        currentDate.setDate(currentDate.getDate() + 1);
    }

    return sessions;
};

const sessions = generateSessions(new Date(), new Date('2025-09-24'));

document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'nl',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev',
            center: 'title',
            right: 'next'
        },
        events: [
            { title: 'Evenement 1', start: '2023-11-05' },
            { title: 'Meerdaags Evenement', start: '2023-11-10', end: '2023-11-12' },
            { title: 'Gehele dag evenement', start: '2023-11-15', allDay: true }
        ],
        editable: true,
        selectable: true,
        dayMaxEvents: true,
        select: function (info) {
            updateSessions(info.startStr);
        }
    });

    calendar.render();

    function getAvailableSessions(selectedDate) {
        return {
            lunch: sessions.lunch[selectedDate] || [],
            dinner1: sessions.dinner1[selectedDate] || [],
            dinner2: sessions.dinner2[selectedDate] || [],
            tapas: sessions.tapas[selectedDate] || [],
            cocktail: sessions.cocktail[selectedDate] || []
        };
    }

    const sessionTypes = [
        { key: 'lunch', title: 'Lunch' },
        { key: 'dinner1', title: 'Dinner 1' },
        { key: 'dinner2', title: 'Dinner 2' },
        { key: 'cocktail & tapas', title: 'Cocktail & Tapas' }
    ];

    function updateSessions(selectedDate) {
        const sessionsContainer = document.getElementById('sessions-container');
        if (!sessionsContainer) {
            console.error("Error: 'sessions-container' niet gevonden.");
            return;
        }

        const selectedCategory = document.getElementById('menu').value;
        const availableSessions = getAvailableSessions(selectedDate);

        const blockContainer = document.querySelector('.block-container');
        if (!blockContainer) {
            console.error("Error: 'block-container' niet gevonden.");
            return;
        }

        const blocks = blockContainer.querySelectorAll('.block');

        let hasSessions = false;

        blocks.forEach((block, index) => {
            if (index >= sessionTypes.length) return;

            const { key, title } = sessionTypes[index];
            const blockTitle = block.querySelector('.block-title');
            const blockSubtitles = block.querySelectorAll('.block-subtitle');

            blockTitle.textContent = title;

            const sessionTimes = availableSessions[key] || [];

            let shouldDisplay = true;

            if (selectedCategory !== 'all' && selectedCategory !== key) {
                if (selectedCategory === 'dinner' && (key === 'dinner1' || key === 'dinner2')) {
                    shouldDisplay = true;
                } else {
                    shouldDisplay = false;
                }
            }

            if (key === 'cocktail & tapas') {
                if (availableSessions.cocktail.length > 0 || availableSessions.tapas.length > 0) {
                    blockSubtitles[0].textContent = `Welkom ${availableSessions.cocktail[0] || ''}`;
                    blockSubtitles[1].textContent = `Take-off ${availableSessions.tapas[0] || ''}`;
                    shouldDisplay = selectedCategory === 'all' || selectedCategory === 'cocktail & tapas';
                } else {
                    shouldDisplay = false;
                }
            } else {
                if (sessionTimes.length > 0) {
                    blockSubtitles[0].textContent = `Welkom ${sessionTimes[0]}`;
                    blockSubtitles[1].textContent = sessionTimes[1] ? `Take-off ${sessionTimes[1]}` : "";
                    hasSessions = true;
                } else {
                    shouldDisplay = false;
                }
            }

            block.style.display = shouldDisplay ? 'block' : 'none';

            // Maak de blokken klikbaar
            block.addEventListener('click', function () {
                // Verwijder actieve klasse van alle blokken
                blocks.forEach(b => b.classList.remove('active'));

                // Voeg actieve klasse toe aan het geklikte blok
                block.classList.add('active');

                // Toon de button-container en de tekst "Kies aantal Gasten"
                document.querySelector('.button-container').style.display = 'flex';
                document.getElementById('chooseGuestsText').style.display = 'block';

                // Toon de 'ga verder' knop
                document.getElementById('gaVerderButton').style.display = 'block';
            });
        });

        // Toon de tekst als er sessies zijn
        const textBlock = document.querySelector('.underline[data-text="kies-sessie"]');
        if (textBlock) {
            textBlock.style.display = hasSessions ? 'block' : 'none';
        }
    }

    // Event listener voor de filter
    const menuFilter = document.getElementById('menu');
    menuFilter.addEventListener('change', function () {
        const selectedDate = calendar.getDate().toISOString().split('T')[0]; // Huidige geselecteerde datum
        updateSessions(selectedDate);
    });

    // Toevoegen van de functionaliteit voor de knoppen om het aantal gasten te wijzigen
    const guestCountEl = document.getElementById('guestCountDisplay');
    let guestCount = parseInt(guestCountEl.textContent, 10);

    window.changeGuestCount = function (amount) {
        guestCount = Math.min(8, Math.max(1, guestCount + amount)); // Zorg ervoor dat het aantal gasten minimaal 1 en maximaal 8 is
        guestCountEl.textContent = guestCount;
    };
});

