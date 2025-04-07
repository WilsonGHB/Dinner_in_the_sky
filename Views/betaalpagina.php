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
    <link rel="stylesheet" href="../css/betaling.css">
    <script src="https://kit.fontawesome.com/244845d4fe.js" crossorigin="anonymous"></script>
</head>
<body>
<div class="form-background">
    <div class="container mt-5">
        <!-- Witte transparante container -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="combined-box shadow p-4 rounded">
                    <!-- Titel in het witte vak met de timer-box rechts -->
                    <div class="text-center mb-4 d-flex justify-content-between align-items-center">
                        <h1 class="form-title">Betaling & Winkelwagen <i class="fa-solid fa-cart-shopping"></i></h1>
                        <div class="timer-box">
                            <span id="timer" class="fw-bold">10:00</span>
                            <p id="time-remaining-text" class="mb-0">Tijd resterend</p>
                        </div>
                    </div>

                    <hr class="form-divider">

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
                                <span><strong> € 155,00</strong></span>
                            </div>
                        </div>

                        <!-- Rechterkolom: Factuurgegevens -->
                        <div class="col-md-6">
                            <!-- Formulier met klantgegevens én reserveringsgegevens -->
                            <form method="POST" action="../database/verwerk_betaling.php">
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

                                <!-- Landen Select -->
                                <div class="mb-3">
                                    <label for="country" class="form-label">Land</label>
                                    <select id="country" name="country" class="form-control" required>
                                        <option value="" disabled selected>--- Selecteer land ---</option>
                                        <option value="AF">Afghanistan</option>
                                        <option value="ZA">Zuid-Afrika</option>
                                        <option value="AL">Albanië</option>
                                        <option value="DZ">Algerije</option>
                                        <option value="DE">Duitsland</option>
                                        <option value="AD">Andorra</option>
                                        <option value="AO">Angola</option>
                                        <option value="AI">Anguilla</option>
                                        <option value="AQ">Antarctica</option>
                                        <option value="AG">Antigua en Barbuda</option>
                                        <option value="AR">Argentinië</option>
                                        <option value="AM">Armenië</option>
                                        <option value="AW">Aruba</option>
                                        <option value="AU">Australië</option>
                                        <option value="AT">Oostenrijk</option>
                                        <option value="AZ">Azerbeidzjan</option>
                                        <option value="BS">Bahama's</option>
                                        <option value="BH">Bahrein</option>
                                        <option value="BD">Bangladesh</option>
                                        <option value="BB">Barbados</option>
                                        <option value="BE">België</option>
                                        <option value="BZ">Belize</option>
                                        <option value="BJ">Benin</option>
                                        <option value="BM">Bermuda</option>
                                        <option value="BT">Bhutan</option>
                                        <option value="BO">Bolivië</option>
                                        <option value="BA">Bosnië en Herzegovina</option>
                                        <option value="BW">Botswana</option>
                                        <option value="BR">Brazilië</option>
                                        <option value="VG">Britse Maagdeneilanden</option>
                                        <option value="BG">Bulgarije</option>
                                        <option value="BF">Burkina Faso</option>
                                        <option value="BI">Burundi</option>
                                        <option value="KH">Cambodja</option>
                                        <option value="CM">Kameroen</option>
                                        <option value="CA">Canada</option>
                                        <option value="CV">Kaapverdië</option>
                                        <option value="CF">Centraal-Afrikaanse Republiek</option>
                                        <option value="CL">Chili</option>
                                        <option value="CN">China</option>
                                        <option value="CO">Colombia</option>
                                        <option value="KM">Comoren</option>
                                        <option value="CG">Congo-Brazzaville</option>
                                        <option value="CD">Congo-Kinshasa</option>
                                        <option value="CR">Costa Rica</option>
                                        <option value="HR">Kroatië</option>
                                        <option value="CU">Cuba</option>
                                        <option value="CY">Cyprus</option>
                                        <option value="CZ">Tsjechië</option>
                                        <option value="DK">Denemarken</option>
                                        <option value="DJ">Djibouti</option>
                                        <option value="DM">Dominica</option>
                                        <option value="DO">Dominicaanse Republiek</option>
                                        <option value="EC">Ecuador</option>
                                        <option value="EG">Egypte</option>
                                        <option value="SV">El Salvador</option>
                                        <option value="GQ">Equatoriaal-Guinea</option>
                                        <option value="ER">Eritrea</option>
                                        <option value="EE">Estland</option>
                                        <option value="SZ">Eswatini</option>
                                        <option value="ET">Ethiopië</option>
                                        <option value="FJ">Fiji</option>
                                        <option value="FI">Finland</option>
                                        <option value="FR">Frankrijk</option>
                                        <option value="GA">Gabon</option>
                                        <option value="GM">Gambia</option>
                                        <option value="GE">Georgië</option>
                                        <option value="GH">Ghana</option>
                                        <option value="GD">Grenada</option>
                                        <option value="GR">Griekenland</option>
                                        <option value="GL">Groenland</option>
                                        <option value="GT">Guatemala</option>
                                        <option value="GN">Guinee</option>
                                        <option value="GW">Guinee-Bissau</option>
                                        <option value="GY">Guyana</option>
                                        <option value="HT">Haïti</option>
                                        <option value="HN">Honduras</option>
                                        <option value="HU">Hongarije</option>
                                        <option value="IS">IJsland</option>
                                        <option value="IN">India</option>
                                        <option value="ID">Indonesië</option>
                                        <option value="IQ">Irak</option>
                                        <option value="IE">Ierland</option>
                                        <option value="IR">Iran</option>
                                        <option value="IL">Israël</option>
                                        <option value="IT">Italië</option>
                                        <option value="JP">Japan</option>
                                        <option value="YE">Jemen</option>
                                        <option value="JO">Jordanië</option>
                                        <option value="KE">Kenia</option>
                                        <option value="KG">Kirgizië</option>
                                        <option value="KI">Kiribati</option>
                                        <option value="KW">Koeweit</option>
                                        <option value="LV">Letland</option>
                                        <option value="LB">Libanon</option>
                                        <option value="LR">Liberia</option>
                                        <option value="LY">Libië</option>
                                        <option value="LI">Liechtenstein</option>
                                        <option value="LT">Litouwen</option>
                                        <option value="LU">Luxemburg</option>
                                        <option value="MG">Madagaskar</option>
                                        <option value="MY">Maleisië</option>
                                        <option value="MV">Maldiven</option>
                                        <option value="MT">Malta</option>
                                        <option value="MA">Marokko</option>
                                        <option value="MX">Mexico</option>
                                        <option value="MD">Moldavië</option>
                                        <option value="MC">Monaco</option>
                                        <option value="MN">Mongolië</option>
                                        <option value="ME">Montenegro</option>
                                        <option value="MZ">Mozambique</option>
                                        <option value="NA">Namibië</option>
                                        <option value="NP">Nepal</option>
                                        <option value="NL">Nederland</option>
                                        <option value="NZ">Nieuw-Zeeland</option>
                                        <option value="NI">Nicaragua</option>
                                        <option value="NE">Niger</option>
                                        <option value="NG">Nigeria</option>
                                        <option value="NO">Noorwegen</option>
                                        <option value="OM">Oman</option>
                                        <option value="PK">Pakistan</option>
                                        <option value="PA">Panama</option>
                                        <option value="PG">Papoea-Nieuw-Guinea</option>
                                        <option value="PY">Paraguay</option>
                                        <option value="PE">Peru</option>
                                        <option value="PL">Polen</option>
                                        <option value="PT">Portugal</option>
                                        <option value="QA">Qatar</option>
                                        <option value="RO">Roemenië</option>
                                        <option value="RU">Rusland</option>
                                        <option value="RW">Rwanda</option>
                                        <option value="SA">Saoedi-Arabië</option>
                                        <option value="SN">Senegal</option>
                                        <option value="RS">Servië</option>
                                        <option value="SG">Singapore</option>
                                        <option value="SK">Slowakije</option>
                                        <option value="SI">Slovenië</option>
                                        <option value="SB">Solomonseilanden</option>
                                        <option value="SO">Somalië</option>
                                        <option value="ZA">Zuid-Afrika</option>
                                        <option value="ES">Spanje</option>
                                        <option value="LK">Sri Lanka</option>
                                        <option value="SD">Soedan</option>
                                        <option value="SR">Suriname</option>
                                        <option value="SE">Zweden</option>
                                        <option value="CH">Zwitserland</option>
                                        <option value="SY">Syrië</option>
                                        <option value="TJ">Tadzjikistan</option>
                                        <option value="TZ">Tanzania</option>
                                        <option value="TH">Thailand</option>
                                        <option value="TL">Timor-Leste</option>
                                        <option value="TG">Togo</option>
                                        <option value="TO">Tonga</option>
                                        <option value="TT">Trinidad en Tobago</option>
                                        <option value="TN">Tunesië</option>
                                        <option value="TR">Turkije</option>
                                        <option value="TM">Turkmenistan</option>
                                        <option value="UG">Oeganda</option>
                                        <option value="UA">Oekraïne</option>
                                        <option value="AE">Verenigde Arabische Emiraten</option>
                                        <option value="GB">Verenigd Koninkrijk</option>
                                        <option value="US">Verenigde Staten</option>
                                        <option value="UY">Uruguay</option>
                                        <option value="UZ">Oezbekistan</option>
                                        <option value="VU">Vanuatu</option>
                                        <option value="VA">Vaticaanstad</option>
                                        <option value="VE">Venezuela</option>
                                        <option value="VN">Vietnam</option>
                                        <option value="ZM">Zambia</option>
                                        <option value="ZW">Zimbabwe</option>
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
                                    <input type="checkbox" id="events" name="events" class="form-check-input">
                                    <label for="events" class="form-check-label">
                                        Houd mij op de hoogte van de volgende evenementen
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<!-- Externe JavaScript -->
<script src="../js/phone-validation.js"></script>
</body>
</html>
