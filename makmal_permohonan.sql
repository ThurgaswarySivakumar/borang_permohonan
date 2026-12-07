CREATE DATABASE IF NOT EXISTS makmal_permohonan;
USE makmal_permohonan;

CREATE TABLE IF NOT EXISTS permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    no_matrik VARCHAR(50) NOT NULL,
    program VARCHAR(120) NOT NULL,
    semester INT NOT NULL,
    telefon VARCHAR(25) NOT NULL,
    makmal VARCHAR(100) NOT NULL,
    tarikh_guna DATE NOT NULL,
    masa_mula TIME NOT NULL,
    masa_tamat TIME NOT NULL,
    tujuan TEXT NOT NULL,
    tarikh_permohonan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);