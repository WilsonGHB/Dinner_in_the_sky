<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinner in the Sky - Reserveer Tafels</title>
    <link rel="stylesheet" href="testreserveer.css"> <!-- CSS voor styling -->
</head>
<body>
<header>
    <h1>Dinner in the Sky</h1>
    <p><strong>Voer het aantal bezoekers in om hun zitplaatsen te zien!</strong></p>
</header>
<main>
    <form action="testreserveerprocess.php" method="POST"> <!-- Verwijzing naar de zitplaatsenpagina -->
        <label for="aantal_personen">Aantal bezoekers:</label>
        <input type="number" id="aantal_personen" name="aantal_personen" min="1" max="32" required>
        <button type="submit">Plaatsen weergeven</button>
    </form>

    <div class="round-table">
        <div class="chair" id="chair-1"></div>
        <div class="chair" id="chair-2"></div>
        <div class="chair" id="chair-3"></div>
        <div class="chair" id="chair-4"></div>
    </div>
</main>
<footer>
    <p>&copy; 2023 Dinner in the Sky</p>
</footer>
</body>
</html>