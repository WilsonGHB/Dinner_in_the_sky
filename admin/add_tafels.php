<?php
// Toon PHP-fouten voor debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Inclusief databaseverbinding
require '../database/db_connect.php';

// Controleer of het formulier is ingediend
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verkrijg het tafelnummer van het formulier
    $tafel_nummer = $_POST['tafel_nummer'];

    // Controleer of het tafelnummer al bestaat
    $sql_check = "SELECT nummer FROM tafels WHERE nummer = ?";
    if ($stmt_check = $conn->prepare($sql_check)) {
        $stmt_check->bind_param("i", $tafel_nummer);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            echo "Het tafelnummer bestaat al, kies een ander nummer.";
        } else {
            // Voorbereiden van de SQL query voor het toevoegen van een nieuwe tafel
            $sql = "INSERT INTO tafels (nummer, max_gasten, status, capaciteit, datum, sessie) 
                    VALUES (?, 4, 'beschikbaar', 4, '2025-04-30', 'Lunch')";

            // Voorbereiden van de query
            if ($stmt = $conn->prepare($sql)) {
                // Bind de parameters voor de query
                $stmt->bind_param("i", $tafel_nummer);

                // Voer de query uit en controleer of het succesvol is
                if ($stmt->execute()) {
                    echo "Tafel is succesvol toegevoegd!";
                } else {
                    echo "Er is een fout opgetreden: " . $stmt->error;
                }

                // Sluit de prepared statement
                $stmt->close();
            } else {
                echo "Fout bij het voorbereiden van de query: " . $conn->error;
            }
        }

        // Sluit de prepared statement
        $stmt_check->close();
    } else {
        echo "Fout bij het voorbereiden van de query: " . $conn->error;
    }
}

// Sluit de databaseverbinding
$conn->close();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voeg Tafel Toe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Voeg een Nieuwe Tafel Toe</h1>

    <form action="add_tafels.php" method="POST">
        <div class="mb-3">
            <label for="tafel_nummer" class="form-label">Tafel Nummer</label>
            <input type="number" class="form-control" id="tafel_nummer" name="tafel_nummer" required>
        </div>

        <button type="submit" class="btn btn-primary">Tafel Toevoegen</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>