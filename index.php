<?php
$site = require __DIR__ . '/config/site.php';
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$email = trim((string) ($site['contact_email'] ?? ''));
$phone = trim((string) ($site['contact_phone'] ?? ''));
$address = trim((string) ($site['contact_address'] ?? ''));
$termsUrl = trim((string) ($site['terms_url'] ?? ''));
$termsParts = $termsUrl !== '' ? parse_url($termsUrl) : false;
$hasTermsUrl = filter_var($termsUrl, FILTER_VALIDATE_URL)
    && is_array($termsParts)
    && in_array(strtolower($termsParts['scheme'] ?? ''), ['http', 'https'], true);
$hasContactDetails = filter_var($email, FILTER_VALIDATE_EMAIL) || $phone !== '' || $address !== '';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinner in the Sky</title>
    <meta name="description" content="Bekijk datums en sessies en stel je reservering voor Dinner in the Sky samen.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/modern.css">
</head>
<body>
<a class="skip-link" href="#main-content">Ga naar de inhoud</a>
<header class="header">
    <a href="#main-content" class="logo">Dinner in the Sky</a>
    <nav class="header-right" aria-label="Hoofdnavigatie">
        <a class="active" href="Views/reserveren.php">Bekijk datums en sessies <span aria-hidden="true">→</span></a>
    </nav>
</header>

<main id="main-content">
    <section class="hero" aria-labelledby="hero-title">
        <img
            src="afbeeldignen/homepage-dinnerinthesky-tafel2.jpg"
            alt="Gasten aan een Dinner in the Sky-platform onder een blauwe hemel."
            class="hero-img">
        <div class="hero-content">
            <h1 id="hero-title" class="hero-title">Dinner in the Sky</h1>
            <p class="hero-description">Kies een datum, sessie en groepsgrootte. Bekijk daarna de tafeltoewijzing en de bijbehorende prijsopgave.</p>
            <a href="Views/reserveren.php" class="hero-link-button">Stel je reservering samen <span aria-hidden="true">→</span></a>
        </div>
    </section>

    <section class="content-container" aria-labelledby="booking-heading">
        <div class="text-container">
            <h2 id="booking-heading" class="text-title">Kies je moment</h2>
            <p class="text-description">Selecteer in de reserveringsstappen een datum en sessie. De beschikbaarheid van een tafel wordt gecontroleerd voordat je verdergaat.</p>
            <p class="availability-note">De kalender toont vaste voorbeeldsessies en haalt sessiebeschikbaarheid niet live uit de database. De server controleert wel of een tafel vrij is.</p>
        </div>
        <div class="image-container">
            <img
                src="afbeeldignen/homepage-mensen-aantafel.png"
                alt="Gasten zitten samen aan een ronde Dinner in the Sky-tafel."
                loading="lazy">
        </div>
    </section>

    <section class="content-container reverse-order" aria-labelledby="overview-heading">
        <div class="image-container">
            <img
                src="afbeeldignen/homepage-dinnerinthesky-tafel.jpg"
                alt="Dinner in the Sky-platform met gasten boven een stad."
                loading="lazy">
        </div>
        <div class="text-container">
            <h2 id="overview-heading" class="text-title">Bekijk je keuze</h2>
            <p class="text-description">Controleer de gekozen datum, sessie, gasten en toegewezen plaatsen. Extra's en servicekosten staan apart in de prijsopgave.</p>
        </div>
    </section>
</main>

<footer class="footer" id="contact">
    <a href="#main-content" class="logo">Dinner in the Sky</a>
    <div class="footer-right">
        <section class="footer-section" aria-labelledby="contact-heading">
            <h2 id="contact-heading">Contactinformatie</h2>
            <?php if (filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
                <p>E-mail: <a href="mailto:<?= $escape($email) ?>"><?= $escape($email) ?></a></p>
            <?php endif; ?>
            <?php if ($phone !== ''): ?>
                <p>Telefoon: <?= $escape($phone) ?></p>
            <?php endif; ?>
            <?php if ($address !== ''): ?>
                <p>Adres: <?= $escape($address) ?></p>
            <?php endif; ?>
            <?php if (!$hasContactDetails): ?>
                <p>Contactgegevens zijn niet opgegeven.</p>
            <?php endif; ?>
        </section>
        <section class="footer-section" aria-labelledby="terms-heading">
            <h2 id="terms-heading">Algemene voorwaarden</h2>
            <?php if ($hasTermsUrl): ?>
                <p><a href="<?= $escape($termsUrl) ?>" rel="noopener noreferrer">Lees de algemene voorwaarden</a></p>
            <?php else: ?>
                <p>Er zijn geen algemene voorwaarden opgegeven.</p>
            <?php endif; ?>
        </section>
    </div>
</footer>
</body>
</html>
