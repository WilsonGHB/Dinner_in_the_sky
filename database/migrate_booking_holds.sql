USE dinner_in_the_sky;

ALTER TABLE reserveringen
    ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'legacy',
    ADD COLUMN verloopt_op DATETIME NULL;

CREATE INDEX idx_reserveringen_beschikbaarheid
    ON reserveringen (datum, sessie, tafel_id, status, verloopt_op);

CREATE TABLE reservering_extra (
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
