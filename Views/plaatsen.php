<?php
// Inclusief databaseverbinding
require '../database/db_connect.php';

// Verkrijg alle tafels met hun status
$sql = "SELECT * FROM tafels";
$result = $conn->query($sql);
?>

    <!DOCTYPE html>
    <html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Plaatsenpagina</title>
        <link rel="stylesheet" href="../css/plaatsen.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-w76A5fF98yZpCdZn3tU3tvgFNqS3xJWade5yIeCrypXmabox61Jb6CUktCceh32Tw" crossorigin="anonymous">
    </head>
    <body>
    <div class="main-container">
        <!-- Linker Container -->
        <div class="left-container">
            <!-- Je kunt hier een afbeelding of extra content toevoegen -->
        </div>

        <!-- Rechter Container -->
        <div class="right-container">
            <div class="content-wrapper">
                <!-- H1 als Header -->
                <h1 class="site-header">
                    Wilson Tchura
                </h1>

                <!-- Voortgangsbalk -->
                <div class="progress-container">
                    <div class="step active">
                        <div class="circle-container">
                            <div class="circle">1</div> <!-- Cirkel apart -->
                        </div>
                        <div class="label-container">
                            <div class="label">Datum</div> <!-- Label apart -->
                        </div>
                    </div>

                    <div class="line"></div> <!-- Verbindingslijn -->

                    <div class="step active">
                        <div class="circle-container">
                            <div class="circle">2</div> <!-- Cirkel apart -->
                        </div>
                        <div class="label-container">
                            <div class="label">Plaatsen</div> <!-- Label apart -->
                        </div>
                    </div>

                    <div class="line"></div> <!-- Verbindingslijn -->

                    <div class="step">
                        <div class="circle-container">
                            <div class="circle">3</div> <!-- Cirkel apart -->
                        </div>
                        <div class="label-container">
                            <div class="label">Overzicht</div> <!-- Label apart -->
                        </div>
                    </div>

                    <div class="line"></div> <!-- Verbindingslijn -->

                    <div class="step">
                        <div class="circle-container">
                            <div class="circle">4</div> <!-- Cirkel apart -->
                        </div>
                        <div class="label-container">
                            <div class="label">Bestellen</div> <!-- Label apart -->
                        </div>
                    </div>
                </div>

                <h4 class="underline">Uw Plaatsen</h4>

                <!-- Hier wordt het tafeloverzicht getoond -->
                <div class="table-overview">
                    <?php if ($result->num_rows > 0): ?>
                        <?php $counter = 0; // Teller voor het bijhouden van kolommen ?>
                        <div class="row">
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <div class="col-md-6">
                                    <div class="table-card">
                                        <!-- Grote cirkel voor de tafel -->
                                        <div class="table-circle <?php echo $row['status'] == 'beschikbaar' ? 'available' : 'occupied'; ?>">
                                            <div class="table-info">
                                                <h5>Tafel <?php echo $row['nummer']; ?></h5>
                                                <p>Status: <?php echo ucfirst($row['status']); ?></p>
                                            </div>
                                            <!-- Kleine cirkels voor de stoelen -->
                                            <div class="seats">
                                                <?php
                                                $capacity = 4; // Verander dit naar het juiste aantal stoelen per tafel
                                                for ($i = 0; $i < $capacity; $i++) {
                                                    $seat_status = ($row['status'] == 'bezet') ? 'occupied' : 'available';
                                                    echo "<div class='seat-circle $seat_status'></div>";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <?php if ($row['status'] == 'beschikbaar'): ?>
                                            <a href="reserveren.php?tafel_id=<?php echo $row['id']; ?>" class="btn btn-success">Reserveer deze tafel</a>
                                        <?php else: ?>
                                            <button class="btn btn-danger" disabled>Bezet</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php
                                $counter++;
                                // Voeg een nieuwe rij toe na elke tweede tafel
                                if ($counter % 2 == 0) {
                                    echo '</div><div class="row">';
                                }
                                ?>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p>Er zijn momenteel geen tafels beschikbaar.</p>
                    <?php endif; ?>
                </div>

                <!-- Ga Verder Knop -->
                <div class="tf-button-container">
                    <a href="../Views/overzicht.php" class="custom-btn">Ga Verder</a>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HoA7qY7ER+yRm40D0M5BqeZl2vPpkecI2jFGtIB2S4yno3EFVl56MRuhcpL2h2jW" crossorigin="anonymous"></script>
            </div>
        </div>
    </div>
    </body>
    </html>

<?php
// Sluit de databaseverbinding
$conn->close();
?>