<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plaatsenpagina</title>
    <link rel="stylesheet" href="plaatsen.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-w76A5fF98yZpCdZn3tU3tvgFNqS3xJWade5yIeCrypXmabox61Jb6CUktCceh32Tw" crossorigin="anonymous">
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
                <div class="step active">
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

            <h4 class="underline">Uw plaatsen</h4>

            <!-- Tafeloverzicht Sectie -->
            <div class="tf-tafel-overzicht-sectie">
                <h2>Plaatsen Overzicht</h2>
                <div>
                    <p><span id="tf-selectedSession"></span></p>
                    <p>Aantal Gasten: <span id="tf-numberOfGuests"></span></p>
                </div>
                <div id="tf-seating-chart"></div>
                <div id="tf-guest-assignments" class="tf-guest-grid"></div>
                <div class="tf-button-container">
                    <button id="tf-gaVerderButton">Ga Verder</button>
                </div>
            </div>
            <!-- Einde Tafeloverzicht Sectie -->

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HoA7qY7ER+yRm40D0M5BqeZl2vPpkecI2jFGtIB2S4yno3EFVl56MRuhcpL2h2jW" crossorigin="anonymous"></script>
<script src="testplaatsenpagina.js"></script> <!-- Voeg het tafeloverzicht.js script toe -->
</body>
</html>