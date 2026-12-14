<?php

http_response_code($_SERVER['REQUEST_METHOD'] === 'POST' ? 503 : 405);
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online betalen niet beschikbaar</title>
    <link rel="stylesheet" href="../css/modern.css">
</head>
<body class="booking-error">
<main class="booking-error-card">
    <h1>Online betalen is niet beschikbaar</h1>
    <p>Er is geen betaalprovider gekoppeld. Er is geen betaling verwerkt en er is geen reservering bevestigd.</p>
    <a class="custom-button" href="../Views/reserveren.php">Terug naar datumkeuze</a>
</main>
</body>
</html>
