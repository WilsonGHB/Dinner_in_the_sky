<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveringspagina - Dinner in the Sky</title>
    <link rel="stylesheet" href="../css/overzicht.css">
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
                <!-- Stap 1 - Actief -->
                <div class="step active">
                    <div class="circle-container">
                        <div class="circle">1</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Datum</div>
                    </div>
                </div>
                <div class="line"></div>

                <!-- Stap 2 - Actief -->
                <div class="step active">
                    <div class="circle-container">
                        <div class="circle">2</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Plaatsen</div>
                    </div>
                </div>
                <div class="line"></div>

                <!-- Stap 3 - Actief -->
                <div class="step active">
                    <div class="circle-container">
                        <div class="circle">3</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Overzicht</div>
                    </div>
                </div>
                <div class="line"></div>

                <!-- Stap 4 - Niet actief -->
                <div class="step">
                    <div class="circle-container">
                        <div class="circle">4</div>
                    </div>
                    <div class="label-container">
                        <div class="label">Bestellen</div>
                    </div>
                </div>
            </div>


            <h4 class="underline">Overzicht</h4>

            <div class="overview-section">
                <ul>
                    <li><span class="check-icon"></span><strong>Beschrijving 1:</strong> Dit is de eerste beschrijving van wat je gaat krijgen.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 2:</strong> Dit is de tweede beschrijving van wat je krijgt.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 3:</strong> Dit is de derde beschrijving van wat je krijgt.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 4:</strong> Dit is de vierde beschrijving van wat je krijgt.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 5:</strong> Dit is de vijfde beschrijving van wat je krijgt.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 6:</strong> Dit is de zesde beschrijving van wat je krijgt.</li>
                    <li><span class="check-icon"></span><strong>Beschrijving 7:</strong> Dit is de zevende beschrijving van wat je krijgt.</li>
                </ul>
            </div>

            <div class="sc-4a13dd27-0 ddsnlD">
                <h5 class="vouchers-title">Verbeter uw belevenis</h5>
                <ul class="vouchers-list">
                    <li class="vouchers-list-item">
                        <img alt="Celebrate in the Sky" src="../afbeeldignen/champagne_1.webp" width="200" height="200" class="voucher-image">
                        <div class="voucher-info">
                            <h6>Celebrate in the Sky</h6>
                            <p>Celebrate a special occasion on Dinner in the Sky: Champagne Laurent-Perrier Rosé, sparklers & animation during your lunch or dinner experience.</p>
                            <div class="voucher-price">€175,00 <small>+ €5,33 servicekost</small></div>
                            <div class="voucher-actions">
                                <!-- Aangepaste sectie voor het aantal gasten -->
                                <div class="button-container" data-id="1">
                                    <button class="button-decrease">-</button>
                                    <div class="guest-count">1</div>
                                    <button class="button-increase">+</button>
                                </div>
                                <button class="add-button">Toevoegen</button>                            </div>
                        </div>
                    </li>
                    <li class="vouchers-list-item">
                        <img alt="Champagne in the Sky" src="../afbeeldignen/champagne.2e.webp?" width="200" height="200" class="voucher-image" loading="lazy">
                        <div class="voucher-info">
                            <h6>Champagne in the Sky</h6>
                            <p>Extra bottle of Champagne at your disposal during your lunch/dinner experience</p>
                            <div class="voucher-price">€95,00 <small>+ €3,39 servicekost</small></div>
                            <div class="voucher-actions">
                                <!-- Aangepaste sectie voor het aantal gasten -->
                                <div class="button-container" data-id="2">
                                    <button class="button-decrease">-</button>
                                    <div class="guest-count">1</div>
                                    <button class="button-increase">+</button>
                                </div>
                                <button class="add-button">Toevoegen</button>                            </div>
                        </div>
                    </li>
                </ul>
                <div class="summary-box">
                    <h2>Dinner in the Sky</h2>

                    <div class="summary-info">
                        <p class="summary-ticket"><strong>2 x Regular</strong></p>
                        <p class="summary-date">Dinner 2 - 23 mei 2025 om 21:30</p>
                    </div>

                    <hr />

                    <!-- Subtotaal en Totaal secties moeten id's bevatten zodat we ze kunnen bijwerken -->
                    <ul class="summary-list">
                        <li><span>Subtotaal</span><span id="subtotaal">€ 0,00</span></li>
                        <li class="summary-total"><span><strong>Totaal</strong></span><span id="totaalPrijs"><strong>€ 0,00</strong></span></li>
                    </ul>


                    <button class="summary-button">
                        <span class="arrow">&rsaquo;</span> Bestel
                    </button>

                </div>

            </div>
        </div>
    </div>
</div>
<script src="../js/overzicht.js"></script>
</body>
</html>