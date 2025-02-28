<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveringspagina - Dinner in the Sky</title>
    <!-- CSS -->
    <link rel="stylesheet" href="testreserveer.css">
    <!-- Bootstrap (optioneel) -->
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
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- H1 als Header -->
            <h1 class="site-header">
                Wilson Tchura
            </h1>

            <!-- Voortgangsbalk -->
            <div class="progress-container">
                <!-- Stap 1 -->
                <div class="step active">
                    <div class="circle-container">
                        <div class="circle">1</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Datum</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <!-- Stap 2 -->
                <div class="step">
                    <div class="circle-container">
                        <div class="circle">2</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Plaatsen</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <!-- Stap 3 -->
                <div class="step">
                    <div class="circle-container">
                        <div class="circle">3</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Overzicht</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <!-- Stap 4 -->
                <div class="step">
                    <div class="circle-container">
                        <div class="circle">4</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Bestellen</div> <!-- Label apart -->
                    </div>
                </div>
            </div>

            <h4 class="underline">Kies een datum</h4>

            <div class="agenda-container">
                <!-- Linkerkant (agenda) -->
                <div class="agenda-left">

                    <div id="calendar"></div> <!-- Hier komt de kalender -->
                </div>
                <div class="agenda-right">
                    <!-- Filtertitel -->
                    <div class="filter-title">
                        <h5>Filter</h5>
                    </div>
                    <!-- Tekstblok "Sessie" -->
                    <div class="session-text">
                        <p>Sessie</p>
                    </div>

                    <!-- Uitklapmenu -->
                    <label for="menu">Kies een categorie:</label>
                    <select id="menu" name="menu">
                        <option value="all">Alle Sessies</option> <!-- Nieuwe optie voor alle sessies -->
                        <option value="dinner">Dinner</option>
                        <option value="lunch">Lunch</option>
                        <option value="cocktail & tapas">Cocktail & Tapas</option>
                    </select>

            </div>


                </div>
            <div id="sessions-container">
                <!-- Dynamisch geladen blokken komen hier -->
            </div>

            <h4 class="underline" data-text="kies-sessie" style="display: none;">Kies een sessie</h4>

            <div class="block-container">
                <div id="lunch-block" class="block" style="display: none;">
                    <div class="block-title">Lunch</div>
                    <div class="block-subtitle">Welkom 11:30</div>
                    <div class="block-subtitle">Take-off 12:30</div>
                </div>
                <div id="dinner1-block" class="block" style="display: none;">
                    <div class="block-title">Dinner 1</div>
                    <div class="block-subtitle">Welkom 18:00</div>
                    <div class="block-subtitle">Take-off 19:00</div>
                </div>
                <div id="dinner2-block" class="block" style="display: none;">
                    <div class="block-title">Dinner 2</div>
                    <div class="block-subtitle">Welkom 19:30</div>
                    <div class="block-subtitle">Take-off 20:30</div>
                </div>
                <div id="cocktail-tapas-block" class="block" style="display: none;">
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

            <a href="index.php" id="gaVerderButton" class="custom-button" style="display: none;">Ga verder</a>




            <div class="sc-81e23321-0-hqbGXP">
                        <div class="image-grid">
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=1" alt="Afbeelding 1">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=2" alt="Afbeelding 2">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=3" alt="Afbeelding 3">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=4" alt="Afbeelding 4">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=5" alt="Afbeelding 5">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=6" alt="Afbeelding 6">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=7" alt="Afbeelding 7">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=8" alt="Afbeelding 8">
                    </div>
                </div>
                <div class="wrapper-div">
                    <div class="inner-div">
                        <img src="https://picsum.photos/200/300?random=9" alt="Afbeelding 9">
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
              <script src="testreserveer.js"></script>

</body>
</html>