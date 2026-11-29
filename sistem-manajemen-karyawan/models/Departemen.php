<?php
class Departemen {
    private $koneksi;

    public function __construct($conn) {
        $this->koneksi = $conn;
    }

    public function tampil() {
        $sql = "SELECT * FROM departemen ORDER BY nama_departemen";
        return mysqli_query($this->koneksi, $sql);
    }

    public function tambah($nama_departemen) {
        $stmt = mysqli_prepare($this->koneksi, "INSERT INTO departemen (nama_departemen) VALUES (?)");
        mysqli_stmt_bind_param($stmt, "s", $nama_departemen);
        return mysqli_stmt_execute($stmt);
    }

    public function ubah($id_departemen, $nama_departemen) {
        $stmt = mysqli_prepare($this->koneksi, "UPDATE departemen SET nama_departemen = ? WHERE id_departemen = ?");
        mysqli_stmt_bind_param($stmt, "si", $nama_departemen, $id_departemen);
        return mysqli_stmt_execute($stmt);
    }

    public function hapus($id_departemen) {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM departemen WHERE id_departemen = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_departemen);
        return mysqli_stmt_execute($stmt);
    }

    public function cari($id_departemen) {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM departemen WHERE id_departemen = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_departemen);
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
}
