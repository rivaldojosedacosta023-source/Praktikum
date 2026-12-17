CREATE DATABASE db_praktikum;
USE db_praktikum;

CREATE TABLE mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(10) NOT NULL UNIQUE,
    nama VARCHAR(50) NOT NULL,
    jurusan VARCHAR(30) NOT NULL,
    angkatan INT NOT NULL
);

ALTER TABLE mahasiswa 
ADD email VARCHAR(50) NULL,
ADD tanggal_lahir DATE NULL;

ALTER TABLE mahasiswa ADD aksi VARCHAR(20) NULL;

SELECT * FROM mahasiswa;
SHOW TABLES;

DELETE FROM mahasiswa WHERE nim = '252520017';


