<?php
include_once "models/Departemen.php";

class DepartemenController {
    private $departemen;

    public function __construct($conn) {
        $this->departemen = new Departemen($conn);
    }

    public function tampil() { return $this->departemen->tampil(); }
    public function tambah($nama) { return $this->departemen->tambah($nama); }
    public function ubah($id, $nama) { return $this->departemen->ubah($id, $nama); }
    public function hapus($id) { return $this->departemen->hapus($id); }
    public function cari($id) { return $this->departemen->cari($id); }
}
