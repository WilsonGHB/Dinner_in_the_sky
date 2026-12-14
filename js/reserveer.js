const formatLocalDate = (date) => {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const generateSessions = (startDate, endDate, sessionConfig) => {
    const sessions = {};
    let currentDate = new Date(startDate);
    const lastDate = new Date(endDate);
    while (currentDate <= lastDate) {
        const dateStr = formatLocalDate(currentDate);
        const dayOfWeek = currentDate.getDay();
        sessions[dateStr] = Object.entries(sessionConfig)
            .filter(([, details]) => details.available_days.includes(dayOfWeek))
            .map(([name]) => name);
        currentDate.setDate(currentDate.getDate() + 1);
    }
    return sessions;
};

const today = new Date();
today.setHours(0, 0, 0, 0);
const endDate = new Date(today);
const reservationConfig = JSON.parse(document.getElementById('reservation-config').textContent);
endDate.setFullYear(endDate.getFullYear() + reservationConfig.booking_horizon_years);
const calendarEndDate = new Date(endDate);
calendarEndDate.setDate(calendarEndDate.getDate() + 1);
const sessions = generateSessions(today, endDate, reservationConfig.sessions);
let selectedDateGlobal = null;
let selectedSession = null;

document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');
    const errorEl = document.getElementById('reservationError');
    const maxGuests = Number(reservationConfig.max_guests);
    const shouldRestore = new URLSearchParams(window.location.search).get('restore') === '1';
    const reservationStorageKeys = [
        'reservationDate',
        'reservationSession',
        'reservationGuestCount',
        'reservationExtras',
        'reservationTableId',
        'reservationId',
        'totaalPrijs',
        'reservationSubtotal',
        'reservationServiceCosts',
        'reservationUnitPrice'
    ];
    if (!shouldRestore) {
        reservationStorageKeys.forEach(key => sessionStorage.removeItem(key));
    }
    const storedDate = shouldRestore ? sessionStorage.getItem('reservationDate') : null;
    const storedSession = shouldRestore ? sessionStorage.getItem('reservationSession') : null;
    const storedGuestCount = shouldRestore ? Number(sessionStorage.getItem('reservationGuestCount')) : 0;
    const initialDate = storedDate && storedDate >= formatLocalDate(today) && storedDate <= formatLocalDate(endDate)
        ? storedDate
        : formatLocalDate(today);
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'nl',
        initialView: 'dayGridMonth',
        initialDate,
        height: 'auto',
        contentHeight: 'auto',
        headerToolbar: { left: 'prev', center: 'title', right: 'next' },
        events: [],
        selectable: true,
        validRange: {
            end: formatLocalDate(calendarEndDate)
        },
        selectAllow: function (selectInfo) {
            return selectInfo.start >= today && selectInfo.end <= calendarEndDate;
        },
        dayCellClassNames: function (arg) {
            return arg.date < today ? ['past-date'] : [];
        },

        select: function (info) {
            if (info.start < today) return;
            selectDate(info.startStr);
        },

        dateClick: function (info) {
            if (info.date < today) return;
            selectDate(info.dateStr);
        }
    });
    calendar.render();

    function selectDate(date) {
        errorEl.textContent = '';
        if (date !== storedDate) {
            sessionStorage.removeItem('reservationExtras');
        }
        selectedDateGlobal = date;
        selectedSession = null;
        document.querySelectorAll('.block').forEach(block => {
            block.classList.remove('active');
            block.setAttribute('aria-pressed', 'false');
            block.querySelector('.block-selection-status').textContent = 'Niet geselecteerd';
        });
        document.querySelector('.button-container').style.display = 'none';
        document.getElementById('chooseGuestsText').style.display = 'none';
        document.getElementById('gaVerderButton').style.display = 'none';
        updateSessions(date);
        highlightSelectedDay(date);
    }

    function getAvailableSessions(selectedDate) {
        return sessions[selectedDate] || [];
    }

    function updateSessions(selectedDate) {
        const sessionsContainer = document.getElementById('sessions-container');
        if (!sessionsContainer) return;

        const selectedCategory = document.getElementById('menu').value;
        const availableSessions = getAvailableSessions(selectedDate);
        const blockContainer = document.querySelector('.block-container');
        if (!blockContainer) return;

        const blocks = blockContainer.querySelectorAll('.block');
        let hasSessions = false;

        blocks.forEach(block => {
            const sessionName = block.dataset.sessionName;
            const details = reservationConfig.sessions[sessionName];
            const blockSubtitles = block.querySelectorAll('.block-subtitle');
            const isAvailable = availableSessions.includes(sessionName);
            const matchesCategory = selectedCategory === 'all'
                || details.category === selectedCategory;
            const shouldDisplay = isAvailable && matchesCategory;

            blockSubtitles[0].textContent = details.schedule_label
                || `Welkom ${details.welcome_time}`;
            if (blockSubtitles[1]) {
                blockSubtitles[1].textContent = details.takeoff_time
                    ? `Take-off ${details.takeoff_time}`
                    : '';
                blockSubtitles[1].hidden = !details.takeoff_time;
            }

            block.style.display = shouldDisplay ? 'block' : 'none';
            hasSessions = hasSessions || shouldDisplay;

            if (!shouldDisplay && block.classList.contains('active')) {
                block.classList.remove('active');
                block.setAttribute('aria-pressed', 'false');
                block.querySelector('.block-selection-status').textContent = 'Niet geselecteerd';
                selectedSession = null;
                document.querySelector('.button-container').style.display = 'none';
                document.getElementById('chooseGuestsText').style.display = 'none';
                document.getElementById('gaVerderButton').style.display = 'none';
            }

            block.onclick = function () {
                errorEl.textContent = '';
                blocks.forEach(b => {
                    b.classList.remove('active');
                    b.setAttribute('aria-pressed', 'false');
                    b.querySelector('.block-selection-status').textContent = 'Niet geselecteerd';
                });
                block.classList.add('active');
                block.setAttribute('aria-pressed', 'true');
                block.querySelector('.block-selection-status').textContent = 'Geselecteerd';
                const nextSession = sessionName;
                if (selectedDateGlobal !== storedDate || nextSession !== storedSession) {
                    sessionStorage.removeItem('reservationExtras');
                }
                selectedSession = nextSession;
                document.querySelector('.button-container').style.display = 'flex';
                document.getElementById('chooseGuestsText').style.display = 'block';
                document.getElementById('gaVerderButton').style.display = 'block';
            };
        });

        const textBlock = document.querySelector('.underline[data-text="kies-sessie"]');
        if (textBlock) {
            textBlock.style.display = hasSessions ? 'block' : 'none';
        }
        const sessionsMessage = document.getElementById('sessionsMessage');
        sessionsMessage.textContent = !hasSessions && selectedDateGlobal
            ? 'Er zijn geen sessies op deze datum binnen de gekozen filter.'
            : '';
        sessionsMessage.hidden = hasSessions || !selectedDateGlobal;
    }

    function highlightSelectedDay(selectedDate) {
        const dayNumbers = document.querySelectorAll('.fc-daygrid-day-number');
        dayNumbers.forEach(dayNumber => {
            const dateStr = dayNumber.closest('.fc-daygrid-day').getAttribute('data-date');
            if (dateStr === selectedDate) {
                dayNumber.classList.add('selected');
            } else {
                dayNumber.classList.remove('selected');
            }
        });
    }

    const menuFilter = document.getElementById('menu');
    menuFilter.addEventListener('change', function () {
        if (selectedDateGlobal) {
            updateSessions(selectedDateGlobal);
        }
    });

    const guestCountEl = document.getElementById('guestCountDisplay');
    let guestCount = Number.isInteger(storedGuestCount) && storedGuestCount >= 1 && storedGuestCount <= maxGuests
        ? storedGuestCount
        : 1;
    guestCountEl.textContent = guestCount;
    const decreaseButton = document.getElementById('decreaseBtn');
    const increaseButton = document.getElementById('increaseBtn');

    function updateGuestButtons() {
        decreaseButton.disabled = guestCount <= 1;
        increaseButton.disabled = guestCount >= maxGuests;
    }

    updateGuestButtons();

    window.changeGuestCount = function (amount) {
        guestCount = Math.min(maxGuests, Math.max(1, guestCount + amount));
        guestCountEl.textContent = guestCount;
        updateGuestButtons();
    };

    const gaVerderButton = document.getElementById('gaVerderButton');

    if (storedDate === initialDate) {
        selectedDateGlobal = storedDate;
        updateSessions(storedDate);
        highlightSelectedDay(storedDate);
        const restoredBlock = Array.from(document.querySelectorAll('.block')).find(block =>
            block.dataset.sessionName === storedSession
        );
        if (restoredBlock && getComputedStyle(restoredBlock).display !== 'none') {
            restoredBlock.classList.add('active');
            restoredBlock.setAttribute('aria-pressed', 'true');
            restoredBlock.querySelector('.block-selection-status').textContent = 'Geselecteerd';
            selectedSession = storedSession;
            document.querySelector('.button-container').style.display = 'flex';
            document.getElementById('chooseGuestsText').style.display = 'block';
            gaVerderButton.style.display = 'block';
        }
    }

    gaVerderButton.addEventListener('click', function () {
        if (!selectedDateGlobal) {
            errorEl.textContent = 'Kies eerst een datum in de kalender.';
            return;
        }
        if (!selectedSession) {
            errorEl.textContent = 'Kies eerst een sessie.';
            return;
        }

        document.getElementById('reservationDate').value = selectedDateGlobal;
        document.getElementById('session').value = selectedSession;
        document.getElementById('guestCount').value = guestCount;

        sessionStorage.setItem('reservationDate', selectedDateGlobal);
        sessionStorage.setItem('reservationSession', selectedSession);
        sessionStorage.setItem('reservationGuestCount', String(guestCount));

        document.getElementById('reservation-form').submit();
    });
});
