DROP DATABASE IF EXISTS floradesk;

CREATE DATABASE floradesk;

use floradesk;

CREATE TABLE IF NOT EXISTS plants (
    id BINARY(16) PRIMARY KEY DEFAULT (UUID_TO_BIN(UUID(), 1)),
    name VARCHAR(100) NOT NULL,
    scientificName VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    exposition VARCHAR(50) NOT NULL,
    watering VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(500)
) ;
