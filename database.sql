CREATE DATABASE db_fotografi;
USE db_fotografi;

CREATE TABLE pendaftaran_fotografi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    password VARCHAR(255),
    jenis_sesi VARCHAR(50),
    tambahan TEXT,
    paket VARCHAR(50),
    catatan TEXT
);