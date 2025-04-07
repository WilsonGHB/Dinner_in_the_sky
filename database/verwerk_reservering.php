<?php
// Inclusief databaseverbinding
require('db_connect.php');

// Debugging - Toon de ontvangen gegevens
echo '<pre>';
var_dump($_POST);
echo '</pre>';

// Controleer of het formulier verzonden is via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ontvang de gegevens van het formulier
    $reservationDate = $_POST['reservationDate'];
    $session = $_POST['session'];
    $guestCount = $_POST['guestCount'];

    // Debugging - Controleer of alle velden ingevuld zijn
    if (!empty($reservationDate) && !empty($session) && !empty($guestCount)) {

        // Stap 1: Verkrijg de beschikbare tafels
        $sql = "SELECT id FROM tafels WHERE status = 'beschikbaar' LIMIT 1"; // Pak de eerste beschikbare tafel
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Tafel gevonden
            $row = $result->fetch_assoc();
            $tableId = $row['id']; // Verkrijg de tafel-ID

            // Stap 2: Update de tafel status naar 'bezet'
            $updateSql = "UPDATE tafels SET status = 'bezet' WHERE id = ?";
            $stmt = $conn->prepare($updateSql);
            $stmt->bind_param("i", $tableId);
            $stmt->execute();

            // Stap 3: Reservering opslaan en koppelen aan de tafel
            $sql = "INSERT INTO reserveringen (datum, sessie, aantal_gasten, tafel_id) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssii", $reservationDate, $session, $guestCount, $tableId);

            // Voer de query uit
            if ($stmt->execute()) {
                echo "✅ Reservering succesvol opgeslagen!";

                // Redirect naar de tafel overzicht pagina
                header("Location: ../Views/plaatsen.php?tableId=" . $tableId);
                exit;
            } else {
                echo "❌ Fout bij opslaan: " . $stmt->error;
            }

            // Sluit de prepared statement
            $stmt->close();
        } else {
            echo "❌ Er zijn geen beschikbare tafels!";
        }

    } else {
        echo "⚠️ Vul alle velden in!";
    }
} else {
    echo "❌ Ongeldige aanvraag!";
}

// Sluit de databaseverbinding aan het einde
$conn->close();
?>