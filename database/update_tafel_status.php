<?php
// Inclusief de databaseverbinding
require 'db_connect.php';

// Ontvang de tafel-ID via POST
$data = json_decode(file_get_contents('php://input'), true);
$tableId = $data['tableId']; // Verkrijg de tafel-ID

// Update de status van de tafel naar "bezet"
$sql = "UPDATE tafels SET status = 'bezet' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $tableId);
$stmt->execute();

// Sluit de verbinding
$stmt->close();
$conn->close();
?>
