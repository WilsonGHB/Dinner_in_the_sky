<?php

header('Content-Type: application/json; charset=utf-8');

function respondWithJsonError(int $status, string $message): void
{
    http_response_code($status);
    echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$reservationId = filter_input(INPUT_GET, 'reservationId', FILTER_VALIDATE_INT);
if (!is_int($reservationId) || $reservationId < 1) {
    respondWithJsonError(400, 'De reserveringsgegevens ontbreken.');
}
$reservationToken = filter_input(INPUT_GET, 'token', FILTER_UNSAFE_RAW);
if (!is_string($reservationToken) || !preg_match('/\A[a-f0-9]{64}\z/i', $reservationToken)) {
    respondWithJsonError(400, 'De reserveringsgegevens ontbreken.');
}
$reservationTokenHash = hash('sha256', strtolower($reservationToken));

$conn = null;
try {
    require __DIR__ . '/db_connect.php';
    $reservationStatement = $conn->prepare(
        "SELECT id, DATE_FORMAT(datum, '%Y-%m-%d') AS datum, sessie,
                aantal_gasten, tafel_id, status,
                DATE_FORMAT(verloopt_op, '%Y-%m-%dT%H:%i:%s') AS verloopt_op,
                (status IN ('legacy', 'confirmed')
                    OR (status = 'pending' AND verloopt_op > NOW())) AS actief
         FROM reserveringen
         WHERE id = ? AND token_hash = ?"
    );
    $reservationStatement->bind_param('is', $reservationId, $reservationTokenHash);
    $reservationStatement->execute();
    $reservation = $reservationStatement->get_result()->fetch_assoc();
    $reservationStatement->close();

    if (!$reservation) {
        respondWithJsonError(404, 'Deze reservering is niet gevonden.');
    }
    if (!(bool) $reservation['actief']) {
        respondWithJsonError(410, 'De tijdelijke reservering is verlopen. Kies opnieuw een datum en sessie.');
    }

    $date = $reservation['datum'];
    $session = $reservation['sessie'];
    $selectedTableId = (int) $reservation['tafel_id'];
    $reservationStatement = $conn->prepare(
        "SELECT tafel_id, SUM(aantal_gasten) AS aantal_gasten
         FROM reserveringen
         WHERE datum = ?
           AND sessie = ?
           AND (
               status IN ('legacy', 'confirmed')
               OR (status = 'pending' AND verloopt_op > NOW())
           )
         GROUP BY tafel_id"
    );
    $reservationStatement->bind_param('ss', $date, $session);
    $reservationStatement->execute();
    $reservationResult = $reservationStatement->get_result();
    $reservedSeatsByTable = [];

    while ($reservedRow = $reservationResult->fetch_assoc()) {
        $reservedSeatsByTable[(int) $reservedRow['tafel_id']] = (int) $reservedRow['aantal_gasten'];
    }
    $reservationStatement->close();

    $tableResult = $conn->query(
        'SELECT t.id AS tafel_id, t.nummer AS tafel_nummer, t.status AS tafel_status,
                s.id AS stoel_id, s.stoel_nummer, s.status AS stoel_status
         FROM tafels t
         LEFT JOIN stoelen s ON s.tafel_id = t.id
         ORDER BY t.id, s.stoel_nummer'
    );

    $tablesById = [];
    while ($row = $tableResult->fetch_assoc()) {
        $tableId = (int) $row['tafel_id'];
        if (!isset($tablesById[$tableId])) {
            $tablesById[$tableId] = [
                'tafel_id' => $tableId,
                'tafel_nummer' => (int) $row['tafel_nummer'],
                'tafel_status' => $row['tafel_status'],
                'reservering_aantal_gasten' => $reservedSeatsByTable[$tableId] ?? 0,
                'reservering_voor_jou' => $selectedTableId === $tableId,
                'stoelen' => [],
            ];
        }

        if ($row['stoel_id'] !== null) {
            $tablesById[$tableId]['stoelen'][] = [
                'stoel_id' => (int) $row['stoel_id'],
                'stoel_nummer' => (int) $row['stoel_nummer'],
                'stoel_status' => $row['stoel_status'],
                'stoel_voor_jou' => false,
            ];
        }
    }

    foreach ($tablesById as $tableId => &$table) {
        $reservedSeatCount = min($table['reservering_aantal_gasten'], count($table['stoelen']));
        for ($index = 0; $index < $reservedSeatCount; $index++) {
            $isAssignedToYou = $table['reservering_voor_jou'];
            $table['stoelen'][$index]['stoel_status'] = $isAssignedToYou ? 'toegewezen' : 'bezet';
            $table['stoelen'][$index]['stoel_voor_jou'] = $isAssignedToYou;
        }
    }
    unset($table);

    $response = [
        'reservation' => [
            'id' => (int) $reservation['id'],
            'datum' => $date,
            'sessie' => $session,
            'aantal_gasten' => (int) $reservation['aantal_gasten'],
            'tafel_id' => $selectedTableId,
            'verloopt_op' => $reservation['verloopt_op'],
        ],
        'tables' => array_values($tablesById),
    ];

    $conn->close();
    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
} catch (mysqli_sql_exception $exception) {
    error_log('Tafeloverzicht laden mislukt: ' . $exception->getMessage());
    if ($conn instanceof mysqli) {
        $conn->close();
    }
    respondWithJsonError(503, 'De stoelbeschikbaarheid is tijdelijk niet beschikbaar.');
}
