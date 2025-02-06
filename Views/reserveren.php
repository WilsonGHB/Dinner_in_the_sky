<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveringspagina - Dinner in the Sky</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.css" rel="stylesheet" />

    <!-- CSS -->
    <link rel="stylesheet" href="../css/reserveer.css">
    <!-- Bootstrap (optioneel) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <!-- Aan het begin van de body of in de .right-container -->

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
                    <div id="calendar"></div>

                    <div class="react-calendar__navigation">
                        <!-- Vorige knop -->
                        <button aria-label="Vorige maand" class="react-calendar__navigation__arrow react-calendar__navigation__prev-button">
                            <div class="prev-month-button">
                                <img alt="Vorige" src="/path-to-left-arrow.svg" width="12" height="12">
                                <span>April</span>
                            </div>
                        </button>

                        <!-- Huidige maand label -->
                        <button aria-label="Huidige maand" class="react-calendar__navigation__label">
                            <span class="react-calendar__navigation__label__labelText">Mei 2025</span>
                        </button>

                        <!-- Volgende knop -->
                        <button aria-label="Volgende maand" class="react-calendar__navigation__arrow react-calendar__navigation__next-button">
                            <div class="next-month-button">
                                <span>Juni</span>
                                <img alt="Volgende" src="/path-to-right-arrow.svg" width="12" height="12">
                            </div>
                        </button>
                    </div>

                    </div>
                    <div class="calendar">
                        <p>Hier komt de kalender.</p>
                    </div>
                </div>

                <!-- Rechterkant -->
                <div class="agenda-right">
                    <!-- Filtertitel -->
                    <div class="filter-title">
                        <h5>Filter</h5>
                    </div>
                    <!-- Eventuele andere rechter content -->

                </div>
            </div>

            <div class="image-grid">
                <!-- Afbeeldingen met wrappers en inner-divs -->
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script> <!-- Vereist voor FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.2.0/dist/fullcalendar.min.js"></script>
<script src="../js/reserveer.js"></script>
</body>
</html>