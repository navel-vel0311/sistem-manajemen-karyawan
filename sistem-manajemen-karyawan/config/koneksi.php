<?php
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "db_karyawan");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
