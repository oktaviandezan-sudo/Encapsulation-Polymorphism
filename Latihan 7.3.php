<?php
// class manusia
class manusia {
    // menentukan property dengan protected
    protected $nama = "Ardi";
    protected $kelas = "SI 2"; // ubah var jadi protected biar lebih rapi (OOP)

    // method protected
    protected function nama() {
        return "Nama : " . $this->nama;
    }

    // method public untuk akses nama
    public function tampilkan_nama() {
        return $this->nama();
    }

    // method protected (tidak bisa diakses langsung dari luar)
    protected function tampilkan_kelas() {
        return "Kelas : " . $this->kelas;
    }

    // method public untuk menampilkan kelas lewat protected
    public function showKelas() {
        return $this->tampilkan_kelas();
    }
}

// instansiasi class manusia
$manusia = new manusia();

// memanggil method public (boleh diakses dari luar)
echo $manusia->tampilkan_nama() . "<br />";
echo $manusia->showKelas();
?>
