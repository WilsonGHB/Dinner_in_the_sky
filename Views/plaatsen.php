<?php
$reservationId = filter_input(INPUT_GET, 'reservationId', FILTER_VALIDATE_INT);
$reservationId = is_int($reservationId) && $reservationId > 0 ? $reservationId : 0;
$reservationToken = filter_input(INPUT_GET, 'token', FILTER_UNSAFE_RAW);
$reservationToken = is_string($reservationToken) && preg_match('/\A[a-f0-9]{64}\z/i', $reservationToken)
    ? strtolower($reservationToken)
    : '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plaatsenpagina</title>
    <link rel="stylesheet" href="../css/plaatsen.css">
    <link rel="stylesheet" href="../css/modern.css">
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
            <!-- H1 als Header -->
            <h1 class="site-header">Dinner in the Sky</h1>
            <div class="step-navigation">
                <a href="../Views/reserveren.php?restore=1" class="back-button">‹ Terug naar datum</a>
            </div>

            <nav class="progress-container" aria-label="Reserveringsstappen">
                <div class="step active">
                    <div class="circle-container">
                        <div class="circle">1</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Datum</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <div class="step active" aria-current="step">
                    <div class="circle-container">
                        <div class="circle">2</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Plaatsen</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <div class="step">
                    <div class="circle-container">
                        <div class="circle">3</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Prijsopgave</div> <!-- Label apart -->
                    </div>
                </div>

                <div class="line"></div> <!-- Verbindingslijn -->

                <div class="step">
                    <div class="circle-container">
                        <div class="circle">4</div> <!-- Cirkel apart -->
                    </div>
                    <div class="label-container">
                        <div class="label">Status</div> <!-- Label apart -->
                    </div>
                </div>
            </nav>

            <h2 class="underline">Jouw plaatsen</h2>
            <p class="page-intro" id="tableIntro">De tafelindeling wordt geladen op basis van je reservering.</p>
            <div class="table-legend" aria-label="Legenda stoelstatus">
                <span class="assigned-legend"><i class="legend-dot assigned"></i> Jouw toegewezen stoelen</span>
                <span><i class="legend-dot available"></i> Vrije stoel</span>
                <span><i class="legend-dot occupied"></i> Bezet</span>
            </div>

            <!-- Hier wordt het tafeloverzicht getoond -->
            <div
                class="table-overview"
                id="tafelContainer"
                data-reservation-id="<?= $reservationId ?>"
                data-reservation-token="<?= htmlspecialchars($reservationToken, ENT_QUOTES, 'UTF-8') ?>"
                aria-live="polite"></div>

            <div class="tf-button-container">
                <button id="overviewButton" class="custom-btn" type="button" disabled>Ga verder</button>
            </div>

            <script src="../js/plaatsen.js"></script>
        </div>
    </div>
</div>
</body>
</html>
