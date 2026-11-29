-- Database untuk Sistem Manajemen Karyawan
-- Import lewat phpMyAdmin

CREATE DATABASE IF NOT EXISTS db_karyawan
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_karyawan;

DROP TABLE IF EXISTS karyawan;
DROP TABLE IF EXISTS departemen;

-- tabel departemen
CREATE TABLE departemen (
  id_departemen   INT AUTO_INCREMENT PRIMARY KEY,
  nama_departemen VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- tabel karyawan (satu departemen punya banyak karyawan)
CREATE TABLE karyawan (
  id_karyawan    INT AUTO_INCREMENT PRIMARY KEY,
  nama           VARCHAR(100) NOT NULL,
  jabatan        VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL,
  id_departemen  INT NOT NULL,
  CONSTRAINT fk_karyawan_departemen
    FOREIGN KEY (id_departemen) REFERENCES departemen (id_departemen)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO departemen (nama_departemen) VALUES
  ('Human Resource'),
  ('Teknologi Informasi'),
  ('Keuangan'),
  ('Pemasaran');

INSERT INTO karyawan (nama, jabatan, email, id_departemen) VALUES
  ('Andi',  'Staff HR',         'andi@perusahaan.com', 1),
  ('Budi',  'Programmer',       'budi@perusahaan.com', 2),
  ('Citra', 'Akuntan',          'citra@perusahaan.com', 3),
  ('Deni',  'Network Engineer', 'deni@perusahaan.com', 2),
  ('Eka',   'Marketing',        'eka@perusahaan.com', 4);
