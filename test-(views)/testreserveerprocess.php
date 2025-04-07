<?php
// Inclusief databaseverbinding
require 'db_connect.php';

echo '<pre>';
var_dump($_POST);
echo '</pre>';

// Controleer of het formulier verzonden is via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ontvang de gegevens van het formulier
    $reservationDate = $_POST['reservationDate'] ?? null;
    $session = $_POST['session'] ?? null;
    $guestCount = $_POST['guestCount'] ?? null;

    // Controleer of alle velden ingevuld zijn
    if (!empty($reservationDate) && !empty($session) && !empty($guestCount)) {

        // Bereid de SQL-query voor om de reservering op te slaan
        $sql = "INSERT INTO reserveringen (datum, sessie, aantal_gasten) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die("❌ Fout bij het voorbereiden van de query: " . $conn->error);
        }

        // Bind de parameters aan de query
        $stmt->bind_param("ssi", $reservationDate, $session, $guestCount);

        // Voer de query uit
        if ($stmt->execute()) {
            echo "✅ Reservering succesvol opgeslagen!";
            // Optioneel: doorsturen naar volgende pagina
            header("Location: tafeloverzicht.php");
            exit;
        } else {
            echo "❌ Fout bij opslaan: " . $stmt->error;
        }

        // Sluit de prepared statement
        $stmt->close();
    } else {
        echo "⚠️ Vul alle velden in!";
    }
} else {
    echo "❌ Ongeldige aanvraag!";
}

// Sluit de databaseverbinding
$conn->close();

