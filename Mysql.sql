CREATE DATABASE db_praktikum;
USE db_praktikum;

CREATE TABLE matakuliah (
    kode_mk VARCHAR(10) PRIMARY KEY,
    nama_mk VARCHAR(100),
    sks INT,
    semester INT,
    jenis ENUM('Wajib','Pilihan'),
    dosen_pengamp VARCHAR(50)
);

INSERT INTO matakuliah VALUES
('MK01', 'Pemrograman Web', 3, 1, 'Wajib', 'Hamid'),
('MK02', 'Sistem Paradigma', 2, 1, 'Pilihan', 'Hanifa'),
('MK03', 'Struktur Data', 3, 2, 'Wajib', 'Dewi'),
('MK04', 'Siste Menegemen Basis Data', 3, 2, 'Wajib', 'Ike'),
('MK05', 'Pendidikan Pancasila', 3, 3, 'Pilihan', 'Ajen'),
('MK06', 'Desain Grafis', 2, 3, 'Pilihan', 'Murhadi'),
('MK07', 'Sistem Informasi Terintegrasi', 3, 3, 'Wajib', 'Hanifa'),
('MK08', 'Sistem Operasi', 3, 3, 'Wajib', 'Hanifa');

SELECT * FROM matakuliah;

