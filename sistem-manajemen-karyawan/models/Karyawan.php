<?php
class Karyawan {
    private $koneksi;

    public function __construct($conn) {
        $this->koneksi = $conn;
    }

    // INNER JOIN untuk menampilkan nama departemen
    public function tampil() {
        $sql = "SELECT karyawan.*, departemen.nama_departemen
                FROM karyawan
                INNER JOIN departemen ON karyawan.id_departemen = departemen.id_departemen
                ORDER BY karyawan.nama";
        return mysqli_query($this->koneksi, $sql);
    }

    // daftar departemen untuk ComboBox
    public function tampilDepartemen() {
        $sql = "SELECT * FROM departemen ORDER BY nama_departemen";
        return mysqli_query($this->koneksi, $sql);
    }

    public function tambah($nama, $jabatan, $email, $id_departemen) {
        $stmt = mysqli_prepare($this->koneksi,
            "INSERT INTO karyawan (nama, jabatan, email, id_departemen) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $jabatan, $email, $id_departemen);
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id, $nama, $jabatan, $email, $id_departemen) {
        $stmt = mysqli_prepare($this->koneksi,
            "UPDATE karyawan SET nama = ?, jabatan = ?, email = ?, id_departemen = ? WHERE id_karyawan = ?");
        mysqli_stmt_bind_param($stmt, "sssii", $nama, $jabatan, $email, $id_departemen, $id);
        return mysqli_stmt_execute($stmt);
    }

    public function hapus($id) {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM karyawan WHERE id_karyawan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }

    public function cari($id) {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM karyawan WHERE id_karyawan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
}
