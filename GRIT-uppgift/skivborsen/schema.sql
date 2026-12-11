-- Fulköpings Skivbörs
-- Schemat är importerat från det gamla systemet. Det har inga främmande nycklar
-- och inga index utöver primärnycklarna.
--
-- Kör filen i phpMyAdmin (fliken SQL) eller från terminalen:
--   docker exec -i mysql-container mysql -u root -prootpassword < schema.sql

DROP DATABASE IF EXISTS skivborsen;
CREATE DATABASE skivborsen CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE skivborsen;

CREATE TABLE artists (
    artist_id   INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(200) NOT NULL,
    country     VARCHAR(100)
);

CREATE TABLE records (
    record_id    INT AUTO_INCREMENT PRIMARY KEY,
    artist_id    INT NOT NULL,
    artist_name  VARCHAR(200) NOT NULL,   -- kopierat från artists när skivan lades in
    title        VARCHAR(255) NOT NULL,
    release_year VARCHAR(10),
    genre        VARCHAR(50)
);

CREATE TABLE sellers (
    seller_id   INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL,
    email       VARCHAR(255) NOT NULL,
    city        VARCHAR(100),
    created_at  DATETIME NOT NULL
);

-- En annons är ett exemplar av en skiva som en säljare har lagt ut till försäljning.
CREATE TABLE listings (
    listing_id       INT AUTO_INCREMENT PRIMARY KEY,
    record_id        INT NOT NULL,
    seller_id        INT NOT NULL,
    seller_username  VARCHAR(50) NOT NULL,   -- kopierat från sellers när annonsen skapades
    media_condition  VARCHAR(20) NOT NULL,   -- Mint, Near Mint, Very Good Plus, Very Good, Good, Fair
    price            FLOAT NOT NULL,
    description      TEXT,
    created_at       DATETIME NOT NULL,
    is_sold          TINYINT NOT NULL DEFAULT 0
);

-- En rad per såld annons.
CREATE TABLE sales (
    sale_id      INT AUTO_INCREMENT PRIMARY KEY,
    listing_id   INT NOT NULL,
    buyer_email  VARCHAR(255) NOT NULL,
    price        FLOAT NOT NULL,
    sold_at      DATETIME NOT NULL
);
