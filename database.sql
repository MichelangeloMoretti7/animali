CREATE DATABASE IF NOT EXISTS cardealer_db;
USE cardealer_db;

CREATE TABLE IF NOT EXISTS veicoli (
    id INT PRIMARY KEY AUTO_INCREMENT,
    modello VARCHAR(60) NOT NULL,
    marca VARCHAR(50) NOT NULL,
    anno INT NOT NULL CHECK (anno >= 1900),
    stato VARCHAR(25) NOT NULL DEFAULT 'disponibile'
);

INSERT INTO veicoli (modello, marca, anno, stato) VALUES
    ('Fiesta', 'Ford', 2018, 'disponibile'),
    ('Golf', 'Volkswagen', 2020, 'disponibile'),
    ('Model 3', 'Tesla', 2022, 'venduta');