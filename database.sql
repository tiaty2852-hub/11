CREATE DATABASE IF NOT EXISTS db_pembelajaran;
USE db_pembelajaran;

CREATE TABLE IF NOT EXISTS materi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS kuis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(255) NOT NULL,
    opsi_b VARCHAR(255) NOT NULL,
    opsi_c VARCHAR(255) NOT NULL,
    opsi_d VARCHAR(255) NOT NULL,
    jawaban_benar CHAR(1) NOT NULL
);

INSERT INTO materi (judul, konten) VALUES 
('Mengenal Konsep Aljabar Dasar', 'Aljabar merupakan salah satu cabang matematika yang menggunakan simbol atau huruf untuk merepresentasikan angka dalam suatu persamaan.');

INSERT INTO kuis (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar) VALUES
('Jika diketahui persamaan aljabar 2x + 5 = 11, berapakah nilai dari x?', '2', '3', '4', '5', 'B');