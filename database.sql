CREATE DATABASE IF NOT EXISTS labweb;
USE labweb;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(100) NOT NULL UNIQUE,
    username   VARCHAR(20)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE laboratorium (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE peminjaman (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    lab_id     INT NOT NULL,
    tanggal    DATE NOT NULL,
    jam        TIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (lab_id)  REFERENCES laboratorium(id),
    UNIQUE KEY no_bentrok (lab_id, tanggal, jam)
);

INSERT INTO laboratorium (nama) VALUES
('Laboratorium Basis Data'),
('Laboratorium Mobile'),
('Laboratorium PPSI'),
('Laboratorium Jaringan'),
('Laboratorium Multimedia');
