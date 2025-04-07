<?php
// Inclusief databaseverbinding
require 'db_connect.php';

// Debugging - Toon de ontvangen gegevens
echo '<pre>';
var_dump($_POST);
echo '</pre>';

// Controleer of het formulier verzonden is via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ontvang de gegevens van het formulier
    $voornaam = $_POST['firstname'];
    $achternaam = $_POST['lastname'];
    $email = $_POST['email'];
    $land = $_POST['country'];  // Het geselecteerde land
    $adres = $_POST['address'];
    $postcode = $_POST['zip'];
    $woonplaats = $_POST['city'];
    $telefoon = $_POST['phone'];
    $events = isset($_POST['events']) ? 1 : 0; // Controleer of de events checkbox is aangevinkt
    $terms = isset($_POST['terms']) ? 1 : 0; // Controleer of de terms checkbox is aangevinkt

    // Debugging - Controleer of alle velden ingevuld zijn
    if (!empty($voornaam) && !empty($achternaam) && !empty($email) && !empty($land) && !empty($adres) && !empty($postcode) && !empty($woonplaats) && !empty($telefoon)) {

        // Maak de betaling record aan in de 'betalingen' tabel
        $sql = "INSERT INTO betalingen (voornaam, achternaam, email, land, adres, postcode, woonplaats, telefoon, events, terms, betaling_datum)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssii", $voornaam, $achternaam, $email, $land, $adres, $postcode, $woonplaats, $telefoon, $events, $terms);

        // Voer de query uit
        if ($stmt->execute()) {
            echo "✅ Betaling succesvol verwerkt!";

            // Redirect naar een bedankpagina of bevestigingspagina
            header("Location: ../Views/bedankt.php");
            exit;
        } else {
            echo "❌ Fout bij het verwerken van de betaling: " . $stmt->error;
        }

        // Sluit de prepared statement
        $stmt->close();
    } else {
        echo "⚠️ Vul alle velden in!";
    }

} else {
    echo "❌ Ongeldige aanvraag!";
}

// Sluit de databaseverbinding aan het einde
$conn->close();
?>
