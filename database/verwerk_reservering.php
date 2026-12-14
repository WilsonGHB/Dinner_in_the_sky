<?php

function showReservationError(int $status, string $message): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    echo '<!doctype html><html lang="nl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>Reservering niet gelukt</title><link rel="stylesheet" href="../css/modern.css"></head>';
    echo '<body class="booking-error"><main class="booking-error-card"><h1>Reservering niet gelukt</h1><p>' . $safeMessage . '</p>';
    echo '<a class="custom-button" href="../Views/reserveren.php?restore=1">Terug naar datumkeuze</a></main></body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showReservationError(405, 'Open de reserveringspagina en kies een datum, sessie en aantal gasten.');
}

$booking = require __DIR__ . '/../config/booking.php';
$reservationDate = is_string($_POST['reservationDate'] ?? null) ? trim($_POST['reservationDate']) : '';
$session = is_string($_POST['session'] ?? null) ? trim($_POST['session']) : '';
$guestCount = filter_var($_POST['guestCount'] ?? null, FILTER_VALIDATE_INT);
$sessionPrices = [];
foreach ($booking['sessions'] as $name => $details) {
    $sessionPrices[$name] = (float) $details['price'];
}

$date = DateTimeImmutable::createFromFormat('!Y-m-d', $reservationDate);
$dateErrors = DateTimeImmutable::getLastErrors();
$validDate = $date !== false
    && $date->format('Y-m-d') === $reservationDate
    && ($dateErrors === false || ($dateErrors['warning_count'] === 0 && $dateErrors['error_count'] === 0));
$today = new DateTimeImmutable('today');
$bookingHorizonYears = max(1, (int) $booking['booking_horizon_years']);
$lastBookableDate = $today->modify('+' . $bookingHorizonYears . ' years');

if (!$validDate || $date < $today || $date > $lastBookableDate) {
    showReservationError(422, 'Kies een geldige datum vanaf vandaag en binnen het komende jaar.');
}

if (!isset($booking['sessions'][$session]) || $guestCount === false || $guestCount < 1 || $guestCount > $booking['max_guests']) {
    showReservationError(422, 'Kies een geldige sessie en een aantal gasten tussen 1 en ' . $booking['max_guests'] . '.');
}

$availableDays = $booking['sessions'][$session]['available_days'];
if (!in_array((int) $date->format('w'), $availableDays, true)) {
    showReservationError(422, 'Deze sessie is volgens de demo-instellingen niet beschikbaar op de gekozen dag.');
}

try {
    $reservationToken = bin2hex(random_bytes(32));
} catch (Exception $exception) {
    error_log('Reserveringstoken genereren mislukt: ' . $exception->getMessage());
    showReservationError(503, 'De reservering kan nu niet veilig worden aangemaakt. Probeer het later opnieuw.');
}
$reservationTokenHash = hash('sha256', $reservationToken);
$conn = null;
$transactionStarted = false;

try {
    require __DIR__ . '/db_connect.php';
    $conn->begin_transaction();
    $transactionStarted = true;

    $tableSql = "
        SELECT t.id
        FROM tafels t
        WHERE t.capaciteit >= ?
          AND NOT EXISTS (
              SELECT 1
              FROM reserveringen r
              WHERE r.tafel_id = t.id
                AND r.datum = ?
                AND r.sessie = ?
                AND (
                    r.status IN ('legacy', 'confirmed')
                    OR (r.status = 'pending' AND r.verloopt_op > NOW())
                )
          )
        ORDER BY t.capaciteit ASC, t.id ASC
        LIMIT 1
        FOR UPDATE
    ";
    $tableStmt = $conn->prepare($tableSql);
    $tableStmt->bind_param('iss', $guestCount, $reservationDate, $session);
    $tableStmt->execute();
    $table = $tableStmt->get_result()->fetch_assoc();
    $tableStmt->close();

    if (!$table) {
        $conn->rollback();
        $transactionStarted = false;
        showReservationError(409, 'Er zijn op dit moment geen tafels beschikbaar voor deze sessie en groepsgrootte.');
    }

    $tableId = (int) $table['id'];
    $totalPrice = $sessionPrices[$session] * $guestCount;
    $holdMinutes = max(1, (int) $booking['hold_minutes']);
    $reservationStmt = $conn->prepare(
        "INSERT INTO reserveringen
            (datum, sessie, aantal_gasten, tafel_id, totaal_prijs, status, verloopt_op, token_hash)
         VALUES (?, ?, ?, ?, ?, 'pending', DATE_ADD(NOW(), INTERVAL {$holdMinutes} MINUTE), ?)"
    );
    $reservationStmt->bind_param('ssiids', $reservationDate, $session, $guestCount, $tableId, $totalPrice, $reservationTokenHash);
    $reservationStmt->execute();
    $reservationId = (int) $conn->insert_id;
    $reservationStmt->close();

    $conn->commit();
    $transactionStarted = false;
    header(
        'Location: ../Views/plaatsen.php?reservationId=' . $reservationId . '&token=' . rawurlencode($reservationToken),
        true,
        303
    );
    exit;
} catch (mysqli_sql_exception $exception) {
    if ($transactionStarted && $conn instanceof mysqli) {
        $conn->rollback();
    }
    error_log('Reservering mislukt: ' . $exception->getMessage());
    showReservationError(
        503,
        'De reservering kan nu niet worden opgeslagen. Controleer of de database beschikbaar is en probeer het later opnieuw.'
    );
} finally {
    if ($conn instanceof mysqli) {
        $conn->close();
    }
}
