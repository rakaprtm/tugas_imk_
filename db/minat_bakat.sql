CREATE DATABASE IF NOT EXISTS minat_bakat;
USE minat_bakat;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','siswa') NOT NULL
);

CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    nis VARCHAR(20),
    kelas VARCHAR(20)
);

CREATE TABLE minat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_minat VARCHAR(100)
);

CREATE TABLE bakat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_bakat VARCHAR(100)
);

CREATE TABLE penelusuran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT,
    minat_id INT,
    bakat_id INT,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id),
    FOREIGN KEY (minat_id) REFERENCES minat(id),
    FOREIGN KEY (bakat_id) REFERENCES bakat(id)
);

INSERT INTO users (username, password, role) VALUES 
('admin', MD5('admin123'), 'admin'),
('siswa1', MD5('siswa123'), 'siswa');

INSERT INTO minat (nama_minat) VALUES ('Teknologi'), ('Seni'), ('Olahraga'), ('Bahasa');
INSERT INTO bakat (nama_bakat) VALUES ('Pemrograman'), ('Melukis'), ('Sepak Bola'), ('Public Speaking');
