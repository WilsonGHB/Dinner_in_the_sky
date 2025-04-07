<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveringspagina - Dinner in the Sky</title>
    <link rel="stylesheet" href="../css/reserveer.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core/locales/nl.global.min.js'></script>
</head>
<body>
<div class="main-container">
    <!-- Linker Container -->
    <div class="left-container">
        <!-- Je kunt hier een afbeelding of extra content toevoegen -->
    </div>

    <!-- Rechter Container -->
    <div class="right-container">
        <div class="content-wrapper">
            <h1 class="site-header">Wilson Tchura</h1>
            <div class="progress-container">
                <div class="step active"> <!-- Eerste stap actief -->
                    <div class="circle-container">
                        <div class="circle">1</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Datum</div>
                    </div>
                </div>
                <div class="line"></div>

                <div class="step"> <!-- Tweede stap niet actief -->
                    <div class="circle-container">
                        <div class="circle">2</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Plaatsen</div>
                    </div>
                </div>
                <div class="line"></div>

                <div class="step"> <!-- Derde stap niet actief -->
                    <div class="circle-container">
                        <div class="circle">3</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Overzicht</div>
                    </div>
                </div>
                <div class="line"></div>

                <div class="step"> <!-- Vierde stap niet actief -->
                    <div class="circle-container">
                        <div class="circle">4</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Bestellen</div>
                    </div>
                </div>
            </div>

            <h4 class="underline">Kies een datum</h4>
            <div class="agenda-container">
                <div class="agenda-left">
                    <div id="calendar"></div>
                </div>
                <div class="agenda-right">
                    <div class="filter-title"><h5>Filter</h5></div>
                    <div class="session-text"><p>Sessie</p></div>
                    <label for="menu">Kies een categorie:</label>
                    <select id="menu" name="menu">
                        <option value="all">Alle Sessies</option>
                        <option value="dinner">Dinner</option>
                        <option value="lunch">Lunch</option>
                        <option value="cocktail & tapas">Cocktail & Tapas</option>
                    </select>
                </div>
            </div>
            <div id="sessions-container"></div>
            <h4 class="underline" data-text="kies-sessie" style="display: none;">Kies een sessie</h4>
            <div class="block-container">
                <div id="lunch-block" class="block" data-prijs="150" style="display: none;">
                    <div class="block-title">Lunch</div>
                    <div class="block-subtitle">Welkom 11:30</div>
                    <div class="block-subtitle">Take-off 12:30</div>
                </div>
                <div id="dinner1-block" class="block" data-prijs="180" style="display: none;">
                    <div class="block-title">Dinner 1</div>
                    <div class="block-subtitle">Welkom 18:00</div>
                    <div class="block-subtitle">Take-off 19:00</div>
                </div>
                <div id="dinner2-block" class="block" data-prijs="180" style="display: none;">
                    <div class="block-title">Dinner 2</div>
                    <div class="block-subtitle">Welkom 19:30</div>
                    <div class="block-subtitle">Take-off 20:30</div>
                </div>
                <div id="cocktail-tapas-block" class="block" data-prijs="130" style="display: none;">
                    <div class="block-title">Cocktail & Tapas</div>
                    <div class="block-subtitle">Welkom 20:00</div>
                    <div class="block-subtitle">Take-off 21:00</div>
                </div>
            </div>

            <h4 class="underline" id="chooseGuestsText" style="display: none;">Kies aantal Gasten</h4>
            <div class="button-container" style="display: none;">
                <button id="decreaseBtn" class="button-decrease" onclick="changeGuestCount(-1)">-</button>
                <div id="guestCountDisplay">1</div>
                <button id="increaseBtn" class="button-increase" onclick="changeGuestCount(1)">+</button>
            </div>
            <button id="gaVerderButton" class="custom-button" style="display: none;">Ga verder</button>
        </div>
    </div>

    <!-- Verborgen formulier voor het verzenden van reserveringsgegevens -->
    <form id="reservation-form" action="../database/verwerk_reservering.php" method="POST">
        <input type="hidden" id="reservationDate" name="reservationDate">
        <input type="hidden" id="session" name="session">
        <input type="hidden" id="guestCount" name="guestCount">
        <input type="hidden" id="totaalPrijs" name="totaalPrijs"> <!-- Dit veld moet de totaalprijs bevatten -->
    </form>
</div>

<script src="../js/reserveer.js"></script>
</body>
</html>