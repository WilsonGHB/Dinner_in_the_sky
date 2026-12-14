USE dinner_in_the_sky;

ALTER TABLE reserveringen
    ADD COLUMN token_hash CHAR(64) NULL DEFAULT NULL,
    ADD UNIQUE KEY unique_reservering_token_hash (token_hash);
