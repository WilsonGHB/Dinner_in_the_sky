<?php
// Haal het aantal bezoekers van het formulier op
$aantal_personen = isset($_POST['aantal_personen']) ? (int)$_POST['aantal_personen'] : 0;

// Configuratie: 8 tafels en 4 stoelen per tafel
$aantal_tafels = 8;
$zitplaatsen_per_tafel = 4;

// Maak een array met alle tafels en stoelen 'vrij' (free)
$tafels = [];
for ($i = 1; $i <= $aantal_tafels; $i++) {
    $tafels[$i] = array_fill(0, $zitplaatsen_per_tafel, 'free');
}

// Verdeel bezoekers over de stoelen
$remaining_personen = $aantal_personen;
foreach ($tafels as &$stoelen) {
    foreach ($stoelen as &$stoel) {
        if ($remaining_personen > 0) {
            $stoel = 'occupied'; // Markeer stoel als bezet
            $remaining_personen--;
        }
    }
}
unset($stoelen); // Verwijder referentie
unset($stoel);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zitplaatsen Overzicht</title>
    <link rel="stylesheet" href="../testreserveer.css"> <!-- Verbind met CSS -->
</head>
<body>
<header>
    <h1>Zitplaatsen Overzicht</h1>
    <p><strong>Hieronder zie je de tafels. Stoelen kleuren rood als ze bezet zijn.</strong></p>
</header>
<main class="tafels-container">
    <?php foreach ($tafels as $tafel_nummer => $stoelen): ?>
        <div class="round-table">
            <h2>Tafel <?php echo $tafel_nummer; ?></h2>
            <?php foreach ($stoelen as $stoel_status): ?>
                <div class="chair <?php echo $stoel_status; ?>"></div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</main>
<footer>
    <p>&copy; 2023 Dinner in the Sky</p>
</footer>
</body>
</html>