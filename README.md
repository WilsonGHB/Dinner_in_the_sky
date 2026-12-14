# Dinner in the Sky

PHP-prototype voor een reserveringsflow. De site demonstreert datum- en sessiekeuze, een tijdelijke tafeltoewijzing en een prijsopgave. Er wordt geen echte betaling verwerkt of definitieve reservering bevestigd.

## Vereisten

- PHP 8.1 of hoger met de MySQLi-extensie
- MariaDB of MySQL lokaal op poort `3307`
- Een lokale webserver

## Starten

Start MariaDB en open een PowerShell-venster in deze projectmap:

```powershell
php -S 127.0.0.1:8080
```

Open daarna:

- Homepage: `http://127.0.0.1:8080/index.php`
- Reserveren: `http://127.0.0.1:8080/Views/reserveren.php`

`database/verwerk_reservering.php` is geen pagina om rechtstreeks te openen. Het endpoint verwerkt alleen het POST-formulier vanaf de reserveringspagina.

De databaseverbinding gebruikt standaard `127.0.0.1:3307` met de lokale XAMPP/MariaDB-rootgebruiker. Overschrijf dit voor een andere omgeving met `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD` en `DB_NAME`.

## Database installeren

1. Start MySQL/MariaDB op poort `3307`.
2. Importeer `database/seed.sql` in de database `dinner_in_the_sky` met phpMyAdmin of MySQL CLI:

```powershell
mysql --host=127.0.0.1 --port=3307 -u root < .\database\seed.sql
```

Het seed-bestand maakt de database en tabellen aan en voegt acht tafels met elk vier stoelen toe. Bij een bestaande database vult het alleen ontbrekende stoelen aan; bestaande reserveringen worden niet verwijderd of overschreven.

Voor een bestaande database waarop het bijgewerkte seed-bestand niet opnieuw is toegepast, voer je eenmalig `database/migrate_booking_holds.sql` en daarna `database/migrate_reservation_tokens.sql` uit.

## Reserveringsflow

De kalender toont vaste voorbeeldsessies vanaf vandaag tot een jaar vooruit; sessies worden niet live uit de database geladen. `config/booking.php` is de centrale bron voor prijzen, tijden, toegestane weekdagen, groepslimieten en de reserveringshorizon.

De server controleert de sessiekeuze en kijkt bij het reserveren in de database of er een tafel vrij is. De tafeltoewijzing is tijdelijk en verloopt na tien minuten. Extra's en de prijsopgave worden server-side gecontroleerd en aan de tijdelijke reservering gekoppeld.

De tijden voor Cocktail & Tapas moeten nog worden bevestigd. Bevestig ook of de bestaande weekendregel klopt en of dit één gecombineerd bezoek is voordat je de waarden in `config/booking.php` aanpast.

Betalen en definitief reserveren zijn geen onderdeel van dit schoolproject. De statuspagina toont alleen een tijdelijke prijsopgave; het betaalendpoint voert geen betaling uit.

## Bedrijfsgegevens

Voeg alleen bevestigde contactgegevens en een bestaande juridische bestemming toe aan `config/site.php`. Laat de velden leeg zolang die informatie niet is bevestigd.
