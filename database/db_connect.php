<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dinner_in_the_sky";

// Maak verbinding met de database
$conn = new mysqli($servername, $username, $password, $dbname);

// Controleer de verbinding
if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}
// echo "Verbinding succesvol"; // Deze mag je ook weghalen of tijdelijk gebruiken
