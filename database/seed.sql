CREATE DATABASE IF NOT EXISTS dinner_in_the_sky
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dinner_in_the_sky;

CREATE TABLE IF NOT EXISTS tafels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nummer INT NOT NULL UNIQUE,
    max_gasten INT NOT NULL DEFAULT 4,
    status VARCHAR(20) NOT NULL DEFAULT 'beschikbaar',
    locatie VARCHAR(100) DEFAULT NULL,
    capaciteit INT NOT NULL DEFAULT 4,
    datum DATE DEFAULT NULL,
    sessie VARCHAR(50) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS stoelen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tafel_id INT NOT NULL,
    stoel_nummer INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'beschikbaar',
    UNIQUE KEY stoel_per_tafel (tafel_id, stoel_nummer),
    CONSTRAINT fk_stoelen_tafel
        FOREIGN KEY (tafel_id) REFERENCES tafels(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reserveringen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    datum DATE NOT NULL,
    sessie VARCHAR(50) NOT NULL,
    aantal_gasten INT NOT NULL,
    tafel_id INT DEFAULT NULL,
    totaal_prijs DECIMAL(10, 2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'legacy',
    verloopt_op DATETIME DEFAULT NULL,
    token_hash CHAR(64) DEFAULT NULL,
    aangemaakt_op TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_reserveringen_beschikbaarheid (datum, sessie, tafel_id, status, verloopt_op),
    UNIQUE KEY unique_reservering_token_hash (token_hash),
    CONSTRAINT fk_reserveringen_tafel
        FOREIGN KEY (tafel_id) REFERENCES tafels(id)
);

CREATE TABLE IF NOT EXISTS reservering_extra (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservering_id INT NOT NULL,
    product_code VARCHAR(40) NOT NULL,
    aantal INT NOT NULL,
    stukprijs DECIMAL(10, 2) NOT NULL,
    servicekosten_per_stuk DECIMAL(10, 2) NOT NULL DEFAULT 0,
    UNIQUE KEY extra_per_reservering (reservering_id, product_code),
    CONSTRAINT fk_reservering_extra_reservering
        FOREIGN KEY (reservering_id) REFERENCES reserveringen(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS betalingen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voornaam VARCHAR(100),
    achternaam VARCHAR(100),
    email VARCHAR(255),
    land VARCHAR(100),
    adres VARCHAR(255),
    postcode VARCHAR(20),
    woonplaats VARCHAR(100),
    telefoon VARCHAR(50),
    events VARCHAR(255),
    terms VARCHAR(10),
    betaling_datum TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Voeg standaardtafels toe als er nog geen tafels zijn.
INSERT INTO tafels (nummer, max_gasten, status, capaciteit)
SELECT numbers.nummer, 4, 'beschikbaar', 4
FROM (
    SELECT 1 AS nummer UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
    UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8
) AS numbers
WHERE NOT EXISTS (SELECT 1 FROM tafels);

-- Voeg vier stoelen toe aan tafels die nog geen stoelen hebben.
INSERT INTO stoelen (tafel_id, stoel_nummer, status)
SELECT t.id, chair.nummer, 'beschikbaar'
FROM tafels t
JOIN (
    SELECT 1 AS nummer UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
) AS chair
WHERE NOT EXISTS (
    SELECT 1 FROM stoelen s WHERE s.tafel_id = t.id
);
