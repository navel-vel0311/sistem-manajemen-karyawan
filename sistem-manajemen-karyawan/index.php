<?php
include "config/koneksi.php";
include "controllers/DepartemenController.php";
include "controllers/KaryawanController.php";

$connDepartemen = new DepartemenController($conn);
$connKaryawan = new KaryawanController($conn);

// aksi POST (simpan dan update)
if (isset($_POST['simpanDepartemen'])) {
    $connDepartemen->tambah($_POST['nama_departemen']);
    header("Location:index.php?menu=departemen");
    exit();
}
if (isset($_POST['updateDepartemen'])) {
    $connDepartemen->ubah($_POST['id_departemen'], $_POST['nama_departemen']);
    header("Location:index.php?menu=departemen");
    exit();
}
if (isset($_POST['simpanKaryawan'])) {
    $connKaryawan->tambah($_POST['nama'], $_POST['jabatan'], $_POST['email'], $_POST['id_departemen']);
    header("Location:index.php?menu=karyawan");
    exit();
}
if (isset($_POST['updateKaryawan'])) {
    $connKaryawan->ubah($_POST['id_karyawan'], $_POST['nama'], $_POST['jabatan'], $_POST['email'], $_POST['id_departemen']);
    header("Location:index.php?menu=karyawan");
    exit();
}

// aksi GET (hapus dan tampilkan form)
if (isset($_GET['hapusDepartemen'])) {
    try {
        $connDepartemen->hapus($_GET['hapusDepartemen']);
        header("Location:index.php?menu=departemen");
    } catch (mysqli_sql_exception $e) {
        // gagal kalau departemen masih punya karyawan
        header("Location:index.php?menu=departemen&pesan=" .
            urlencode("Departemen tidak bisa dihapus karena masih memiliki karyawan."));
    }
    exit();
}
if (isset($_GET['hapusKaryawan'])) {
    $connKaryawan->hapus($_GET['hapusKaryawan']);
    header("Location:index.php?menu=karyawan");
    exit();
}
if (isset($_GET['tambahDepartemen'])) {
    include "views/departemen/tambah.php";
    exit();
}
if (isset($_GET['tambahKaryawan'])) {
    $departemen = $connKaryawan->tampilDepartemen();
    include "views/karyawan/tambah.php";
    exit();
}
if (isset($_GET['editDepartemen'])) {
    $hasil = $connDepartemen->cari($_GET['editDepartemen']);
    $row = mysqli_fetch_assoc($hasil);
    include "views/departemen/edit.php";
    exit();
}
if (isset($_GET['editKaryawan'])) {
    $hasil = $connKaryawan->cari($_GET['editKaryawan']);
    $row = mysqli_fetch_assoc($hasil);
    $departemen = $connKaryawan->tampilDepartemen();
    include "views/karyawan/edit.php";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sistem Manajemen Karyawan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div style="background:#0B5394; padding:15px; margin-bottom:20px;">
        <h2 style="color:white; margin:0; display:inline-block; margin-right:30px;">Sistem Manajemen Karyawan</h2>
        <a href="index.php" style="color:white; margin-right:15px; font-weight:bold; text-decoration:none;">Home</a>
        <a href="index.php?menu=departemen" style="color:white; margin-right:15px; font-weight:bold; text-decoration:none;">Data Departemen</a>
        <a href="index.php?menu=karyawan" style="color:white; font-weight:bold; text-decoration:none;">Data Karyawan</a>
    </div>

    <div class="container">
        <?php
        // pilih halaman berdasarkan ?menu=
        $menu = isset($_GET['menu']) ? $_GET['menu'] : '';

        if ($menu == 'departemen') {
            $data = $connDepartemen->tampil();
            include "views/departemen/index.php";
        } elseif ($menu == 'karyawan') {
            $data = $connKaryawan->tampil();
            include "views/karyawan/index.php";
        } else {
            echo "<h2>Selamat Datang</h2>";
            echo "<p>Modul Praktikum 14 - CRUD Berbasis OOP &amp; Struktur Modular Menggunakan Relasi One-to-Many.</p>";
            echo "<p>Silakan pilih menu di atas untuk mulai mengelola data.</p>";
        }
        ?>
    </div>
</body>
</html>
