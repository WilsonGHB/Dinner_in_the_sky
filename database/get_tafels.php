<?php
// Inclusief de databaseverbinding
require 'db_connect.php';

// Verkrijg alle tafels en hun status
$sql = "SELECT id, tafel_nummer, status FROM tafels";
$result = $conn->query($sql);

$tafels = array();

if ($result->num_rows > 0) {
    // Loop door de resultaten en voeg ze toe aan een array
    while ($row = $result->fetch_assoc()) {
        $tafels[] = $row; // Voeg de tafelgegevens toe aan de array
    }
}

// Zet de array om naar JSON en stuur het naar de frontend (JavaScript)
echo json_encode($tafels);

// Sluit de databaseverbinding
$conn->close();
?>
