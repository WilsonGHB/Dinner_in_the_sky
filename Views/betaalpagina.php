<?php
$booking = require __DIR__ . '/../config/booking.php';
$site = require __DIR__ . '/../config/site.php';
$reservationId = 0;
$reservation = null;
$reservationExtras = [];
$pageError = '';
$pageNotice = '';
$responseStatus = 200;
$reservationToken = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['token'] ?? '')
    : filter_input(INPUT_GET, 'token', FILTER_UNSAFE_RAW);
$reservationToken = is_string($reservationToken) && preg_match('/\A[a-f0-9]{64}\z/i', $reservationToken)
    ? strtolower($reservationToken)
    : '';

if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
    $pageError = 'Deze aanvraag kan niet worden verwerkt.';
    $responseStatus = 405;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservationId = filter_var($_POST['reservationId'] ?? null, FILTER_VALIDATE_INT);
    $rawExtras = $_POST['extras'] ?? [];
    $validatedExtras = [];

    if (!is_int($reservationId) || $reservationId < 1) {
        $pageError = 'De reserveringsgegevens ontbreken. Ga terug en kies opnieuw een datum en sessie.';
        $responseStatus = 422;
    } elseif ($reservationToken === '') {
        $pageError = 'De reserveringsgegevens ontbreken. Ga terug en probeer opnieuw.';
        $responseStatus = 422;
    } elseif (!is_array($rawExtras)) {
        $pageError = 'De gekozen extra’s konden niet worden gecontroleerd. Probeer het opnieuw.';
        $responseStatus = 422;
    } else {
        foreach ($rawExtras as $productCode => $rawQuantity) {
            if (!isset($booking['extras'][$productCode]) || !is_scalar($rawQuantity)) {
                $pageError = 'Een van de gekozen extra’s is ongeldig. Controleer je keuze en probeer het opnieuw.';
                $responseStatus = 422;
                break;
            }
            $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity < 0 || $quantity > $booking['extras'][$productCode]['max_quantity']) {
                $pageError = 'Het aantal van een gekozen extra is ongeldig. Controleer je keuze en probeer het opnieuw.';
                $responseStatus = 422;
                break;
            }
            $validatedExtras[$productCode] = $quantity;
        }
    }

    foreach ($booking['extras'] as $productCode => $_extra) {
        $validatedExtras[$productCode] = $validatedExtras[$productCode] ?? 0;
    }

    if ($pageError === '') {
        $conn = null;
        $transactionStarted = false;
        try {
            require __DIR__ . '/../database/db_connect.php';
            $conn->begin_transaction();
            $transactionStarted = true;

            $reservationStatement = $conn->prepare(
                "SELECT id, datum, sessie, aantal_gasten, tafel_id, status,
                        (status = 'pending' AND verloopt_op > NOW()) AS actief
                 FROM reserveringen
                 WHERE id = ? AND token_hash = ?
                 FOR UPDATE"
            );
            $reservationTokenHash = hash('sha256', $reservationToken);
            $reservationStatement->bind_param('is', $reservationId, $reservationTokenHash);
            $reservationStatement->execute();
            $reservationRow = $reservationStatement->get_result()->fetch_assoc();
            $reservationStatement->close();

            if (!$reservationRow || !(bool) $reservationRow['actief']) {
                $conn->rollback();
                $transactionStarted = false;
                $pageError = 'De tijdelijke reservering is verlopen of niet beschikbaar. Kies opnieuw een datum en sessie.';
                $responseStatus = 410;
            } elseif (!isset($booking['sessions'][$reservationRow['sessie']])) {
                $conn->rollback();
                $transactionStarted = false;
                $pageError = 'De gekozen sessie kan niet worden gecontroleerd. Neem contact op met de eigenaar.';
                $responseStatus = 422;
            } else {
                $ticketSubtotalCents = (int) round(
                    (float) $booking['sessions'][$reservationRow['sessie']]['price'] * 100
                ) * (int) $reservationRow['aantal_gasten'];
                $extrasSubtotalCents = 0;
                $serviceCostCents = 0;

                $deleteStatement = $conn->prepare('DELETE FROM reservering_extra WHERE reservering_id = ?');
                $deleteStatement->bind_param('i', $reservationId);
                $deleteStatement->execute();
                $deleteStatement->close();

                $insertStatement = $conn->prepare(
                    'INSERT INTO reservering_extra
                        (reservering_id, product_code, aantal, stukprijs, servicekosten_per_stuk)
                     VALUES (?, ?, ?, ?, ?)'
                );
                foreach ($validatedExtras as $productCode => $quantity) {
                    if ($quantity === 0) {
                        continue;
                    }
                    $extra = $booking['extras'][$productCode];
                    $price = (float) $extra['price'];
                    $serviceFee = (float) $extra['service_fee'];
                    $extrasSubtotalCents += (int) round($price * 100) * $quantity;
                    $serviceCostCents += (int) round($serviceFee * 100) * $quantity;
                    $insertStatement->bind_param(
                        'isidd',
                        $reservationId,
                        $productCode,
                        $quantity,
                        $price,
                        $serviceFee
                    );
                    $insertStatement->execute();
                }
                $insertStatement->close();

                $totalCents = $ticketSubtotalCents + $extrasSubtotalCents + $serviceCostCents;
                $totalPrice = number_format($totalCents / 100, 2, '.', '');
                $updateStatement = $conn->prepare('UPDATE reserveringen SET totaal_prijs = ? WHERE id = ?');
                $updateStatement->bind_param('si', $totalPrice, $reservationId);
                $updateStatement->execute();
                $updateStatement->close();
                $conn->commit();
                $transactionStarted = false;

                header(
                    'Location: ../Views/betaalpagina.php?reservationId=' . $reservationId . '&token=' . rawurlencode($reservationToken),
                    true,
                    303
                );
                exit;
            }
        } catch (mysqli_sql_exception $exception) {
            if ($transactionStarted && $conn instanceof mysqli) {
                $conn->rollback();
            }
            error_log('Prijsopgave opslaan mislukt: ' . $exception->getMessage());
            $pageError = 'De prijsopgave kan nu niet worden opgeslagen. Probeer het later opnieuw.';
            $responseStatus = 503;
        } finally {
            if ($conn instanceof mysqli) {
                $conn->close();
            }
        }
    }
} else {
    $reservationId = filter_input(INPUT_GET, 'reservationId', FILTER_VALIDATE_INT);
    $reservationId = is_int($reservationId) && $reservationId > 0 ? $reservationId : 0;
    if ($reservationId < 1) {
        $pageError = 'De reserveringsgegevens ontbreken. Ga terug naar de datumkeuze en stel de demo opnieuw samen.';
        $responseStatus = 400;
    } elseif ($reservationToken === '') {
        $pageError = 'De reserveringsgegevens ontbreken. Ga terug naar het overzicht en probeer opnieuw.';
        $responseStatus = 400;
    }
}

if ($reservationId > 0 && $pageError === '') {
    $conn = null;
    try {
        require __DIR__ . '/../database/db_connect.php';
        $reservationStatement = $conn->prepare(
            "SELECT r.id, DATE_FORMAT(r.datum, '%Y-%m-%d') AS datum, r.sessie,
                    r.aantal_gasten, r.tafel_id, t.nummer AS tafel_nummer,
                    r.status, r.verloopt_op,
                    TIMESTAMPDIFF(SECOND, NOW(), r.verloopt_op) AS seconden_resterend
             FROM reserveringen r
             LEFT JOIN tafels t ON t.id = r.tafel_id
             WHERE r.id = ? AND r.token_hash = ?"
        );
        $reservationTokenHash = hash('sha256', $reservationToken);
        $reservationStatement->bind_param('is', $reservationId, $reservationTokenHash);
        $reservationStatement->execute();
        $row = $reservationStatement->get_result()->fetch_assoc();
        $reservationStatement->close();

        if (!$row || $row['status'] !== 'pending' || (int) $row['seconden_resterend'] <= 0) {
            $pageError = 'De tijdelijke reservering is verlopen of niet beschikbaar. Er is geen betaling uitgevoerd.';
            $responseStatus = 410;
        } elseif (!isset($booking['sessions'][$row['sessie']])) {
            $pageError = 'De gekozen sessie kan niet worden gecontroleerd. Neem contact op met de eigenaar.';
            $responseStatus = 422;
        } else {
            $reservation = [
                'id' => (int) $row['id'],
                'date' => $row['datum'],
                'session' => $row['sessie'],
                'guestCount' => (int) $row['aantal_gasten'],
                'tableNumber' => (int) $row['tafel_nummer'],
                'expiresAt' => $row['verloopt_op'],
                'secondsRemaining' => (int) $row['seconden_resterend'],
                'unitPrice' => (float) $booking['sessions'][$row['sessie']]['price'],
            ];

            $extraStatement = $conn->prepare(
                'SELECT product_code, aantal FROM reservering_extra WHERE reservering_id = ?'
            );
            $extraStatement->bind_param('i', $reservationId);
            $extraStatement->execute();
            $extraResult = $extraStatement->get_result();
            while ($extraRow = $extraResult->fetch_assoc()) {
                $productCode = $extraRow['product_code'];
                $quantity = (int) $extraRow['aantal'];
                if (!isset($booking['extras'][$productCode])
                    || $quantity < 1
                    || $quantity > $booking['extras'][$productCode]['max_quantity']) {
                    error_log('Ongeldige extra-regel gevonden voor reservering ' . $reservationId . '.');
                    $pageError = 'De prijsopgave kon niet worden gecontroleerd. Ga terug naar het overzicht.';
                    $responseStatus = 422;
                    break;
                }
                $reservationExtras[$productCode] = $quantity;
            }
            $extraStatement->close();

            if ($pageError === '') {
                $pageNotice = 'Dit is een schoolprojectdemo. Er wordt geen betaling uitgevoerd en je reservering is niet definitief bevestigd.';
            }
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Prijsopgave laden mislukt: ' . $exception->getMessage());
        $pageError = 'De reserveringsgegevens zijn tijdelijk niet beschikbaar. Probeer het later opnieuw.';
        $responseStatus = 503;
    } finally {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
}

$ticketSubtotalCents = 0;
$extrasSubtotalCents = 0;
$serviceCostCents = 0;
$priceLines = [];
if ($reservation) {
    $ticketSubtotalCents = (int) round($reservation['unitPrice'] * 100) * $reservation['guestCount'];
    $priceLines[] = [
        'label' => $reservation['guestCount'] . ' × ' . $reservation['session'] . ' ticket',
        'amount' => $ticketSubtotalCents,
    ];
    foreach ($reservationExtras as $productCode => $quantity) {
        $extra = $booking['extras'][$productCode];
        $lineTotal = (int) round((float) $extra['price'] * 100) * $quantity;
        $extrasSubtotalCents += $lineTotal;
        $serviceCostCents += (int) round((float) $extra['service_fee'] * 100) * $quantity;
        $priceLines[] = [
            'label' => $quantity . ' × ' . $extra['name'],
            'amount' => $lineTotal,
        ];
    }
}
$subtotalCents = $ticketSubtotalCents + $extrasSubtotalCents;
$totalCents = $subtotalCents + $serviceCostCents;
$formatCents = static fn(int $amount): string => '€ ' . number_format($amount / 100, 2, ',', '.');
$termsUrl = trim((string) ($site['terms_url'] ?? ''));
$termsParts = $termsUrl !== '' ? parse_url($termsUrl) : false;
$hasTermsUrl = filter_var($termsUrl, FILTER_VALIDATE_URL)
    && is_array($termsParts)
    && in_array(strtolower($termsParts['scheme'] ?? ''), ['http', 'https'], true);
$backHref = $reservation && $reservationId && $reservationToken !== ''
    ? '../Views/overzicht.php?reservationId=' . $reservationId . '&amp;token=' . rawurlencode($reservationToken)
    : '../Views/reserveren.php?restore=1';
$backText = $reservation ? '‹ Terug naar overzicht' : '‹ Terug naar datumkeuze';

if ($pageError !== '') {
    http_response_code($responseStatus);
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserveringsstatus - Dinner in the Sky</title>
    <link rel="stylesheet" href="../css/betaling.css">
    <link rel="stylesheet" href="../css/modern.css">
</head>
<body class="payment-page">
<main class="payment-card">
    <a class="back-button payment-back" href="<?= $backHref ?>"><?= $backText ?></a>
    <h1>Reserverings<wbr>status</h1>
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
        <div class="step active">
            <div class="circle-container"><div class="circle">3</div></div>
            <div class="label-container"><div class="label">Prijsopgave</div></div>
        </div>
        <div class="line" aria-hidden="true"></div>
        <div class="step active" aria-current="step">
            <div class="circle-container"><div class="circle">4</div></div>
            <div class="label-container"><div class="label">Status</div></div>
        </div>
    </nav>
    <p class="prototype-note" role="note"><strong>Schoolprojectdemo.</strong> Dit is een tijdelijke prijsopgave. Er wordt geen betaling uitgevoerd en de reservering is niet definitief.</p>

    <?php if ($pageError !== ''): ?>
        <div class="payment-notice payment-notice-error" role="alert">
            <h2>Reservering niet beschikbaar</h2>
            <p><?= htmlspecialchars($pageError, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        </div>
    <?php elseif ($reservation): ?>
        <section class="reservation-details" aria-labelledby="reservation-details-heading">
            <h2 id="reservation-details-heading">Jouw reservering</h2>
            <dl>
                <div><dt>Datum</dt><dd><?= htmlspecialchars(date('d-m-Y', strtotime($reservation['date'])), ENT_QUOTES, 'UTF-8') ?></dd></div>
                <div><dt>Sessie</dt><dd><?= htmlspecialchars($reservation['session'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></dd></div>
                <div><dt>Aantal gasten</dt><dd><?= $reservation['guestCount'] ?></dd></div>
                <div><dt>Tijdelijk toegewezen tafel</dt><dd><?= $reservation['tableNumber'] ?></dd></div>
            </dl>
        </section>

        <section class="payment-summary" aria-labelledby="price-heading">
            <h2 id="price-heading">Prijsopgave</h2>
            <?php foreach ($priceLines as $line): ?>
                <div class="price-item">
                    <span><?= htmlspecialchars($line['label'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                    <span><?= htmlspecialchars($formatCents($line['amount']), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endforeach; ?>
            <div class="price-item"><span>Subtotaal</span><span><?= htmlspecialchars($formatCents($subtotalCents), ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="price-item"><span>Servicekosten</span><span><?= htmlspecialchars($formatCents($serviceCostCents), ENT_QUOTES, 'UTF-8') ?></span></div>
            <div class="price-item payment-total"><strong>Totaal</strong><strong><?= htmlspecialchars($formatCents($totalCents), ENT_QUOTES, 'UTF-8') ?></strong></div>
        </section>

        <div class="payment-notice" role="status">
            <h2>Geen betaling in deze demo</h2>
            <p><?= htmlspecialchars($pageNotice, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
            <p>De tafeltoewijzing is tijdelijk en verloopt over <strong id="timer" data-seconds-remaining="<?= $reservation['secondsRemaining'] ?>">--:--</strong>. Daarna komt de tafel weer vrij.</p>
            <p id="holdStatus" aria-live="polite"></p>
            <p>Deze prijsopgave wordt niet afgerekend. Er worden geen betaalgegevens gevraagd.</p>
        </div>
        <?php if ($hasTermsUrl): ?>
            <p class="terms-note"><a href="<?= htmlspecialchars($termsUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" rel="noopener noreferrer">Algemene voorwaarden</a></p>
        <?php else: ?>
            <p class="terms-note">Juridische voorwaarden zijn niet opgenomen in deze schooldemo.</p>
        <?php endif; ?>
    <?php endif; ?>

    <a class="payment-home-link" href="../index.php">Terug naar de homepage</a>
</main>
<script src="../js/betaal.js"></script>
</body>
</html>
