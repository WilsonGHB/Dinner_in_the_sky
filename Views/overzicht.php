<?php
$booking = require __DIR__ . '/../config/booking.php';
$reservationId = filter_input(INPUT_GET, 'reservationId', FILTER_VALIDATE_INT);
$reservationId = is_int($reservationId) && $reservationId > 0 ? $reservationId : 0;
$reservationToken = filter_input(INPUT_GET, 'token', FILTER_UNSAFE_RAW);
$reservationToken = is_string($reservationToken) && preg_match('/\A[a-f0-9]{64}\z/i', $reservationToken)
    ? strtolower($reservationToken)
    : '';
$currency = static fn(float $amount): string => '€ ' . number_format($amount, 2, ',', '.');
$reservationContext = null;
$reservationError = $reservationId
    ? 'De reserveringsgegevens konden niet worden geladen.'
    : 'De reserveringsgegevens ontbreken. Ga terug en kies een datum en sessie.';

if ($reservationId > 0 && $reservationToken !== '') {
    $conn = null;
    try {
        require __DIR__ . '/../database/db_connect.php';
        $reservationStatement = $conn->prepare(
            "SELECT r.id, DATE_FORMAT(r.datum, '%Y-%m-%d') AS datum, r.sessie,
                    r.aantal_gasten, r.tafel_id, t.nummer AS tafel_nummer,
                    r.status, (r.status = 'pending' AND r.verloopt_op > NOW()) AS actief
             FROM reserveringen r
             LEFT JOIN tafels t ON t.id = r.tafel_id
             WHERE r.id = ? AND r.token_hash = ?"
        );
        $reservationTokenHash = hash('sha256', $reservationToken);
        $reservationStatement->bind_param('is', $reservationId, $reservationTokenHash);
        $reservationStatement->execute();
        $row = $reservationStatement->get_result()->fetch_assoc();
        $reservationStatement->close();

        if ($row && (bool) $row['actief'] && isset($booking['sessions'][$row['sessie']])) {
            $reservationContext = [
                'id' => (int) $row['id'],
                'date' => $row['datum'],
                'session' => $row['sessie'],
                'guestCount' => (int) $row['aantal_gasten'],
                'tableNumber' => (int) $row['tafel_nummer'],
                'unitPrice' => (float) $booking['sessions'][$row['sessie']]['price'],
                'token' => $reservationToken,
            ];
            $reservationError = '';
        } else {
            $reservationError = 'Deze tijdelijke reservering is verlopen of niet beschikbaar. Kies opnieuw een datum en sessie.';
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Reserveringsoverzicht laden mislukt: ' . $exception->getMessage());
    } finally {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
}

$bookingConfig = [
    'sessions' => $booking['sessions'],
    'extras' => $booking['extras'],
    'max_guests' => $booking['max_guests'],
    'reservation' => $reservationContext,
];
$initialTicketSubtotal = $reservationContext
    ? $reservationContext['unitPrice'] * $reservationContext['guestCount']
    : 0;
$initialTicketLabel = $reservationContext
    ? 'Tickets (' . $reservationContext['guestCount'] . ' × ' . $currency($reservationContext['unitPrice']) . ')'
    : 'Tickets';
$initialReservationLabel = $reservationContext
    ? $reservationContext['guestCount'] . ' × ticket'
    : 'Je reservering';
$initialReservationDate = $reservationContext
    ? $reservationContext['session'] . ' · ' . date('d-m-Y', strtotime($reservationContext['date'])) . ' · Tafel ' . $reservationContext['tableNumber']
    : 'Kies eerst een datum en sessie.';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht - Dinner in the Sky</title>
    <link rel="stylesheet" href="../css/overzicht.css">
    <link rel="stylesheet" href="../css/modern.css">
</head>
<body>
<div class="main-container">
    <div class="left-container" aria-hidden="true"></div>
    <main class="right-container">
        <div class="content-wrapper">
            <h1 class="site-header">Dinner in the Sky</h1>
            <div class="step-navigation">
                <a class="back-button" href="<?= $reservationContext ? '../Views/plaatsen.php?reservationId=' . $reservationId . '&amp;token=' . rawurlencode($reservationToken) : '../Views/reserveren.php?restore=1' ?>"><?= $reservationContext ? '‹ Terug naar plaatsen' : '‹ Terug naar datumkeuze' ?></a>
            </div>
            <nav class="progress-container" aria-label="Reserveringsstappen">
                <div class="step active">
                    <div class="circle-container"><div class="circle">1</div></div>
                    <div class="label-container"><div class="label">Datum</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step active">
                    <div class="circle-container"><div class="circle">2</div></div>
                    <div class="label-container"><div class="label">Plaatsen</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step active" aria-current="step">
                    <div class="circle-container"><div class="circle">3</div></div>
                    <div class="label-container"><div class="label">Prijsopgave</div></div>
                </div>
                <div class="line" aria-hidden="true"></div>
                <div class="step">
                    <div class="circle-container"><div class="circle">4</div></div>
                    <div class="label-container"><div class="label">Status</div></div>
                </div>
            </nav>

            <h2 class="underline">Controleer je reservering</h2>
            <section class="overview-section">
                <p>Controleer je reservering en voeg eventueel extra's toe. De server controleert de gekozen aantallen en bewaart de prijsopgave voordat de volgende stap wordt getoond.</p>
                <p id="overviewError" class="form-message" role="status" aria-live="polite"><?= htmlspecialchars($reservationError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
            </section>

            <section class="extras-section" aria-labelledby="extras-heading">
                <h2 id="extras-heading" class="vouchers-title">Extra's</h2>
                <ul class="vouchers-list">
                    <?php foreach ($booking['extras'] as $code => $extra): ?>
                        <li class="vouchers-list-item"
                            data-product-id="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= htmlspecialchars((string) $extra['price'], ENT_QUOTES, 'UTF-8') ?>"
                            data-service-fee="<?= htmlspecialchars((string) $extra['service_fee'], ENT_QUOTES, 'UTF-8') ?>"
                            data-max-quantity="<?= (int) $extra['max_quantity'] ?>">
                            <img
                                alt="<?= htmlspecialchars($extra['image_alt'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                src="<?= htmlspecialchars($extra['image'], ENT_QUOTES, 'UTF-8') ?>"
                                width="200"
                                height="200"
                                class="voucher-image"
                                loading="lazy">
                            <div class="voucher-info">
                                <h3><?= htmlspecialchars($extra['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h3>
                                <p><?= htmlspecialchars($extra['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                                <div class="voucher-price">
                                    <?= htmlspecialchars($currency((float) $extra['price']), ENT_QUOTES, 'UTF-8') ?>
                                    <small>+ <?= htmlspecialchars($currency((float) $extra['service_fee']), ENT_QUOTES, 'UTF-8') ?> servicekosten per stuk</small>
                                </div>
                                <div class="voucher-actions">
                                    <div class="button-container" role="group" aria-label="Aantal <?= htmlspecialchars($extra['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                        <button type="button" class="button-decrease" aria-label="Minder <?= htmlspecialchars($extra['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">−</button>
                                        <output class="guest-count" aria-live="polite">1</output>
                                        <button type="button" class="button-increase" aria-label="Meer <?= htmlspecialchars($extra['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">+</button>
                                    </div>
                                    <button type="button" class="add-button" aria-pressed="false">Toevoegen</button>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p id="extraFeedback" class="form-message" role="status" aria-live="polite"></p>
            </section>

            <section class="summary-box" aria-labelledby="summary-heading" aria-live="polite">
                <h2 id="summary-heading">Prijsopgave</h2>
                <div class="summary-info">
                    <p class="summary-ticket"><strong><?= htmlspecialchars($initialReservationLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong></p>
                    <p class="summary-date"><?= htmlspecialchars($initialReservationDate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
                </div>
                <hr>
                <ul class="summary-list">
                    <li><span id="ticketLabel"><?= htmlspecialchars($initialTicketLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span><span id="ticketSubtotal"><?= htmlspecialchars($currency($initialTicketSubtotal), ENT_QUOTES, 'UTF-8') ?></span></li>
                    <li><span>Extra's</span><span id="extrasSubtotal">€ 0,00</span></li>
                    <li class="summary-subtotal"><strong>Subtotaal</strong><span id="subtotaal"><?= htmlspecialchars($currency($initialTicketSubtotal), ENT_QUOTES, 'UTF-8') ?></span></li>
                    <li><span>Servicekosten</span><span id="servicekosten">€ 0,00</span></li>
                    <li class="summary-total"><span><strong>Totaal</strong></span><span id="totaalPrijs"><strong><?= htmlspecialchars($currency($initialTicketSubtotal), ENT_QUOTES, 'UTF-8') ?></strong></span></li>
                </ul>
                <p class="payment-disclaimer" id="status-action-note">Tijdelijke prijsopgave; bij deze stap wordt niets betaald.</p>
                <button class="summary-button" type="button" aria-describedby="status-action-note"<?= $reservationContext ? '' : ' disabled' ?>>Bekijk reserveringsstatus</button>
            </section>
        </div>
    </main>
</div>

<form id="checkout-form" action="../Views/betaalpagina.php" method="POST" hidden>
    <input type="hidden" name="reservationId" value="<?= $reservationId ?>">
    <input type="hidden" name="token" value="<?= htmlspecialchars($reservationToken, ENT_QUOTES, 'UTF-8') ?>">
    <?php foreach ($booking['extras'] as $code => $_extra): ?>
        <input type="hidden" name="extras[<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>]" value="0">
    <?php endforeach; ?>
</form>
<script id="booking-config" type="application/json"><?= json_encode($bookingConfig, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="../js/overzicht.js"></script>
</body>
</html>
