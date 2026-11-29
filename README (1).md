# Sistem Manajemen Karyawan

Aplikasi web sederhana untuk mengelola data karyawan dan departemen, dibuat dengan PHP dan MySQL. Ini hasil praktikum Pemrograman Sisi Back-End (Modul 14) di UTDI.

Data bisa ditambah, dilihat, diubah, dan dihapus (CRUD). Satu departemen bisa punya banyak karyawan, jadi dua tabelnya dihubungkan dengan relasi one-to-many dan ditampilkan memakai `INNER JOIN`. Kodenya dipisah menjadi model, controller, dan view, dan memakai konsep OOP.

## Fitur

- CRUD data departemen
- CRUD data karyawan, departemen dipilih lewat ComboBox
- Daftar karyawan menampilkan nama departemen (hasil JOIN), bukan ID
- Konfirmasi sebelum hapus data
- Menu Home, Data Departemen, dan Data Karyawan

## Struktur folder

```
index.php            halaman utama dan routing
config/koneksi.php   koneksi database
models/              class Departemen dan Karyawan
controllers/         DepartemenController dan KaryawanController
views/               tampilan departemen dan karyawan
assets/style.css     CSS
database/            file SQL
docs/screenshots/    gambar untuk README
```

## Database

Dua tabel: `departemen` (induk) dan `karyawan` (anak). Kolom `id_departemen` di tabel `karyawan` adalah foreign key ke tabel `departemen`.

Query untuk menampilkan karyawan beserta departemennya:

```sql
SELECT karyawan.*, departemen.nama_departemen
FROM karyawan
INNER JOIN departemen ON karyawan.id_departemen = departemen.id_departemen
ORDER BY karyawan.nama;
```

## Cara menjalankan

1. Nyalakan Apache dan MySQL di XAMPP.
2. Taruh folder proyek ini di `htdocs`.
3. Buka phpMyAdmin, lalu import file `database/db_karyawan.sql`.
4. Buka `http://localhost/sistem-manajemen-karyawan` di browser.

Pengaturan database ada di `config/koneksi.php` (default XAMPP: user `root`, tanpa password).

## Tampilan

Data Karyawan:

![Data Karyawan](docs/screenshots/data-karyawan.png)

Tambah data:

![Tambah Karyawan](docs/screenshots/tambah-karyawan.png)

Edit data:

![Edit Karyawan](docs/screenshots/edit-karyawan.png)

Konfirmasi hapus:

![Konfirmasi Hapus](docs/screenshots/hapus-konfirmasi.png)

Tampilan akhir:

![Tampilan Akhir](docs/screenshots/tampilan-akhir.png)

## Alat

PHP, MySQL, XAMPP, HTML, CSS

## Penulis

Navelia Ramadhan (245410073)
S1 Informatika, Universitas Teknologi Digital Indonesia
