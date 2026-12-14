<?php
// Inclusief de databaseverbinding
require 'db_connect.php';

// SQL-query om de tafels en hun stoelen op te halen
$sql = "
    SELECT
        t.id AS tafel_id,             -- Tafel ID
        t.nummer AS tafel_nummer,     -- Tafel nummer
        t.max_gasten,                 -- Max aantal gasten per tafel
        t.locatie,                    -- Locatie van de tafel
        t.status AS tafel_status,     -- Tafelstatus
        t.sessie,                     -- Sessie van de tafel (bijvoorbeeld lunch, diner)
        t.capaciteit,                 -- Capaciteit van de tafel (aantal stoelen)
        t.datum,                      -- Datum van de sessie
        s.id AS stoel_id,             -- Stoel ID
        s.stoel_nummer,               -- Stoel nummer
        s.status AS stoel_status      -- Stoelenstatus
    FROM tafels t
    LEFT JOIN stoelen s ON s.tafel_id = t.id
    ORDER BY t.nummer, s.stoel_nummer;
";

// Voer de SQL-query uit
$result = $conn->query($sql);

// Maak een lege array voor de tafels
$tafels = [];

if ($result->num_rows > 0) {
    // Loop door de resultaten
    while ($row = $result->fetch_assoc()) {
        $tafel_id = $row['tafel_id'];

        // Als de tafel nog niet in de array staat, voeg hem toe
        if (!isset($tafels[$tafel_id])) {
            $tafels[$tafel_id] = [
                'tafel_id' => $row['tafel_id'],
                'tafel_nummer' => $row['tafel_nummer'],
                'max_gasten' => $row['max_gasten'],
                'locatie' => $row['locatie'],
                'tafel_status' => $row['tafel_status'],
                'sessie' => $row['sessie'],
                'capaciteit' => $row['capaciteit'],
                'datum' => $row['datum'],
                'stoelen' => []  // Begin een lege lijst voor stoelen
            ];
        }

        // Voeg stoel toe aan de tafel als er een stoel_id bestaat
        if ($row['stoel_id']) {
            $tafels[$tafel_id]['stoelen'][] = [
                'stoel_id' => $row['stoel_id'],
                'stoel_nummer' => $row['stoel_nummer'],
                'stoel_status' => $row['stoel_status']
            ];
        }
    }
}

// Zet de array om naar JSON-formaat en stuur deze terug naar de frontend (JavaScript)
echo json_encode(array_values($tafels));

// Sluit de databaseverbinding
$conn->close();
?>
