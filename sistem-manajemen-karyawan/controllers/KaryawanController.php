<?php
include_once "models/Karyawan.php";

class KaryawanController {
    private $karyawan;

    public function __construct($conn) {
        $this->karyawan = new Karyawan($conn);
    }

    public function tampil() { return $this->karyawan->tampil(); }
    public function tampilDepartemen() { return $this->karyawan->tampilDepartemen(); }
    public function tambah($nama, $jabatan, $email, $id_dept) {
        return $this->karyawan->tambah($nama, $jabatan, $email, $id_dept);
    }
    public function ubah($id, $nama, $jabatan, $email, $id_dept) {
        return $this->karyawan->ubah($id, $nama, $jabatan, $email, $id_dept);
    }
    public function hapus($id) { return $this->karyawan->hapus($id); }
    public function cari($id) { return $this->karyawan->cari($id); }
}
