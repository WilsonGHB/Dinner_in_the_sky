<?php
$booking = require __DIR__ . '/../config/booking.php';
$formatPrice = static fn(float $price): string => '€ ' . number_format($price, 2, ',', '.') . ' per ticket';
$reservationConfig = [
    'sessions' => $booking['sessions'],
    'max_guests' => $booking['max_guests'],
    'booking_horizon_years' => $booking['booking_horizon_years'],
];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveer - Dinner in the Sky</title>
    <link rel="stylesheet" href="../css/reserveer.css">
    <link rel="stylesheet" href="../css/modern.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core/locales/nl.global.min.js"></script>
</head>
<body>
<div class="main-container">
    <div class="left-container" aria-hidden="true"></div>
    <main class="right-container">
        <div class="content-wrapper">
            <h1 class="site-header">Dinner in the Sky</h1>
            <nav class="progress-container" aria-label="Reserveringsstappen">
                <div class="step active" aria-current="step">
                    <div class="circle-container"><div class="circle">1</div></div>
                    <div class="label-container"><div class="label">Datum</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step">
                    <div class="circle-container"><div class="circle">2</div></div>
                    <div class="label-container"><div class="label">Plaatsen</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step">
                    <div class="circle-container"><div class="circle">3</div></div>
                    <div class="label-container"><div class="label">Prijsopgave</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step">
                    <div class="circle-container"><div class="circle">4</div></div>
                    <div class="label-container"><div class="label">Status</div></div>
                </div>
            </nav>

            <h2 class="underline">Kies een datum</h2>
            <p class="page-intro">De kalender toont vaste voorbeeldsessies; de beschikbare sessies worden niet live uit de database geladen. De server controleert bij verdergaan of een tafel vrij is.</p>
            <div class="agenda-container">
                <div class="agenda-left">
                    <div id="calendar" aria-label="Reserveringskalender"></div>
                </div>
                <div class="agenda-right">
                    <div class="filter-title"><h3>Filter</h3></div>
                    <div class="session-text"><p>Sessie</p></div>
                    <label for="menu">Kies een sessietype:</label>
                    <select id="menu" name="menu">
                        <option value="all">Alle sessies</option>
                        <option value="dinner">Dinner</option>
                        <option value="lunch">Lunch</option>
                        <option value="cocktail">Cocktail &amp; Tapas</option>
                    </select>
                </div>
            </div>

            <div id="sessions-container"></div>
            <h2 class="underline" data-text="kies-sessie" style="display: none;">Kies een sessie</h2>
            <div class="block-container" role="group" aria-label="Beschikbare sessies">
                <button id="lunch-block" class="block" type="button" aria-pressed="false" data-session-name="Lunch" data-prijs="<?= htmlspecialchars((string) $booking['sessions']['Lunch']['price'], ENT_QUOTES, 'UTF-8') ?>" style="display: none;">
                    <span class="block-title">Lunch</span>
                    <span class="block-subtitle">Welkom <?= htmlspecialchars($booking['sessions']['Lunch']['welcome_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-subtitle">Take-off <?= htmlspecialchars($booking['sessions']['Lunch']['takeoff_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-price"><?= htmlspecialchars($formatPrice((float) $booking['sessions']['Lunch']['price']), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-selection-status">Niet geselecteerd</span>
                </button>
                <button id="dinner1-block" class="block" type="button" aria-pressed="false" data-session-name="Dinner 1" data-prijs="<?= htmlspecialchars((string) $booking['sessions']['Dinner 1']['price'], ENT_QUOTES, 'UTF-8') ?>" style="display: none;">
                    <span class="block-title">Dinner 1</span>
                    <span class="block-subtitle">Welkom <?= htmlspecialchars($booking['sessions']['Dinner 1']['welcome_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-subtitle">Take-off <?= htmlspecialchars($booking['sessions']['Dinner 1']['takeoff_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-price"><?= htmlspecialchars($formatPrice((float) $booking['sessions']['Dinner 1']['price']), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-selection-status">Niet geselecteerd</span>
                </button>
                <button id="dinner2-block" class="block" type="button" aria-pressed="false" data-session-name="Dinner 2" data-prijs="<?= htmlspecialchars((string) $booking['sessions']['Dinner 2']['price'], ENT_QUOTES, 'UTF-8') ?>" style="display: none;">
                    <span class="block-title">Dinner 2</span>
                    <span class="block-subtitle">Welkom <?= htmlspecialchars($booking['sessions']['Dinner 2']['welcome_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-subtitle">Take-off <?= htmlspecialchars($booking['sessions']['Dinner 2']['takeoff_time'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-price"><?= htmlspecialchars($formatPrice((float) $booking['sessions']['Dinner 2']['price']), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-selection-status">Niet geselecteerd</span>
                </button>
                <button id="cocktail-tapas-block" class="block" type="button" aria-pressed="false" data-session-name="Cocktail &amp; Tapas" data-prijs="<?= htmlspecialchars((string) $booking['sessions']['Cocktail & Tapas']['price'], ENT_QUOTES, 'UTF-8') ?>" style="display: none;">
                    <span class="block-title">Cocktail &amp; Tapas</span>
                    <span class="block-subtitle"><?= htmlspecialchars($booking['sessions']['Cocktail & Tapas']['schedule_label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-price"><?= htmlspecialchars($formatPrice((float) $booking['sessions']['Cocktail & Tapas']['price']), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="block-selection-status">Niet geselecteerd</span>
                </button>
            </div>
            <p id="sessionsMessage" class="form-message" role="status" aria-live="polite" hidden></p>

            <h2 class="underline" id="chooseGuestsText" style="display: none;">Kies het aantal gasten</h2>
            <div class="button-container" style="display: none;">
                <button id="decreaseBtn" class="button-decrease" type="button" aria-label="Een gast minder" onclick="changeGuestCount(-1)">−</button>
                <output id="guestCountDisplay" aria-live="polite">1</output>
                <button id="increaseBtn" class="button-increase" type="button" aria-label="Een gast meer" onclick="changeGuestCount(1)">+</button>
            </div>
            <button id="gaVerderButton" class="custom-button" type="button" style="display: none;">Ga verder</button>
            <p id="reservationError" class="form-message" role="status" aria-live="polite"></p>
        </div>
    </main>

    <form id="reservation-form" action="../database/verwerk_reservering.php" method="POST">
        <input type="hidden" id="reservationDate" name="reservationDate">
        <input type="hidden" id="session" name="session">
        <input type="hidden" id="guestCount" name="guestCount">
    </form>
</div>
<script id="reservation-config" type="application/json"><?= json_encode($reservationConfig, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="../js/reserveer.js"></script>
</body>
</html>
