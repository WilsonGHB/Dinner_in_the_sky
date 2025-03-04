<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Betalingspagina</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="testbetaalpagina.php.css">

    <!-- FontAwesome voor winkelwagen-icoon -->
    <script src="https://kit.fontawesome.com/244845d4fe.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="form-background">
    <div class="container mt-5">
        <!-- Witte transparante container -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="combined-box shadow p-4 rounded">
                    <!-- Titel in het witte vak met een lijn eronder -->
                    <div class="text-center mb-4 d-flex align-items-center position-relative">
                        <!-- Winkelwagen titel -->
                        <h1 class="form-title mb-0 me-3">
                            Betaling & Winkelwagen <i class="fa-solid fa-cart-shopping"></i>
                        </h1>

                        <!-- Timer rechts van winkelwagen -->
                        <div class="timer-box ms-3">
                            <span id="timer" class="fw-bold">10:00</span>
                            <p id="time-remaining-text" class="small-text">Tijd resterend</p>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Linkerkolom: Overzicht Betaling -->
                        <div class="col-md-6">
                            <p class="small-text mb-2">Overzicht Betalen</p>
                            <div class="price-item d-flex justify-content-between">
                                <span>2x Product 1</span>
                                <span>€50,00</span>
                            </div>
                            <div class="price-item d-flex justify-content-between">
                                <span>1x Product 2</span>
                                <span>€15,00</span>
                            </div>
                            <div class="price-item d-flex justify-content-between">
                                <span>3x Product 3</span>
                                <span>€90,00</span>
                            </div>
                            <div class="total d-flex justify-content-between mt-3 pt-3 border-top">
                                <span><strong>Totaal</strong></span>
                                <span><strong>€155,00</strong></span>
                            </div>

                            <!-- Toegevoegd: Klikbare tekst "Wijzig je bestelling" -->
                            <div class="mt-2">
                                <a href="winkelwagen.html" class="text-link">Wijzig je bestelling</a>
                            </div>
                        </div>

                        <!-- Rechterkolom: Factuurgegevens -->
                        <div class="col-md-6">
                            <form>
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">Voornaam</label>
                                    <input type="text" id="firstname" name="firstname" class="form-control" placeholder="Voer je voornaam in" required>
                                </div>

                                <div class="mb-3">
                                    <label for="lastname" class="form-label">Achternaam</label>
                                    <input type="text" id="lastname" name="lastname" class="form-control" placeholder="Voer je achternaam in" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mailadres</label>
                                    <input type="email" id="email" name="email" class="form-control" placeholder="Voer je e-mailadres in" required>
                                </div>

                                <div class="mb-3">
                                    <label for="country" class="form-label">Land</label>
                                    <select id="country" name="country" class="form-control" required>
                                        <option value="" disabled selected>--- Selecteer land ---</option>
                                        <option value="NL">Nederland</option>
                                        <option value="BE">België</option>
                                        <option value="DE">Duitsland</option>
                                        <option value="FR">Frankrijk</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Adres</label>
                                    <input type="text" id="address" name="address" class="form-control" placeholder="Voer je adres in" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="zip" class="form-label">Postcode</label>
                                        <input type="text" id="zip" name="zip" class="form-control" placeholder="1234 AB" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="city" class="form-label">Woonplaats</label>
                                        <input type="text" id="city" name="city" class="form-control" placeholder="Amsterdam" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="phone" class="form-label">Telefoonnummer</label>
                                    <input type="text" id="phone" name="phone" class="form-control" placeholder="Voer je telefoonnummer in (+31...)" required>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" id="events" class="form-check-input">
                                    <label for="events" class="form-check-label">
                                        Houd mij op de hoogte van de volgende evenementen
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" id="terms" class="form-check-input" required>
                                    <label for="terms" class="form-check-label">
                                        Ik ga akkoord met de <a href="#">Algemene Voorwaarden</a>.
                                    </label>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary w-100">Bestelling afronden</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="testbetaalpagina.js"></script>
</body>
</html>