<?php
// ================================
// Class Induk : Komputer
// ================================
class Komputer {

    // Property dengan hak akses berbeda
    private $jenis_processor = "Intel Core i7-4790 3.6Ghz";
    protected $jenis_RAM = "DDR4";
    public $jenis_VGA = "PCI Express";

    // Method public dapat diakses dari mana saja
    public function tampilkan_processor() {
        return $this->jenis_processor;
    }

    public function tampilkan_jenisprocessor() {
        return $this->jenis_processor;
    }

    // Method private hanya bisa diakses dari dalam class ini
    private function tampilkan_ram() {
        return $this->jenis_RAM;
    }

    // Method protected bisa diakses oleh class turunan
    protected function tampilkan_vga() {
        return $this->jenis_VGA;
    }

    // Method public tambahan (bisa akses langsung dari luar)
    public function tampilkan_vga2() {
        return $this->jenis_VGA;
    }
}

// ================================
// Class Anak : Laptop (turunan dari Komputer)
// ================================
class Laptop extends Komputer {

    // Mengakses property private melalui method turunan
    public function display_processor() {
        // Tidak bisa langsung akses private, gunakan method public dari induk
        return $this->tampilkan_processor();
    }

    public function display_processor2() {
        return $this->tampilkan_jenisprocessor();
    }

    // Mengakses protected RAM (bisa karena class turunan)
    public function display_ram() {
        return $this->jenis_RAM;
    }

    // Mengakses private RAM melalui method induk (private → hanya dari induk)
    public function display_ram2() {
        // Tidak bisa langsung akses tampilkan_ram() karena private
        // Jadi baris ini dikomentari agar tidak error
        // return $this->tampilkan_ram();
        return "RAM tidak bisa diakses karena bersifat private";
    }

    // Mengakses protected method dari induk
    public function display_vga() {
        return $this->tampilkan_vga();
    }

    // Private method hanya untuk class ini saja
    private function display_processorkomputer() {
        // Tidak bisa akses langsung karena private di induk
        return "Processor (private) tidak bisa diakses dari class turunan";
    }

    // Buat method publik untuk memanggil method private di class ini
    public function tampilkan_processorKomputer() {
        return $this->display_processorkomputer();
    }
}

// ================================
// Membuat objek dari class Komputer dan Laptop
// ================================
$komputer = new Komputer();
$laptop = new Laptop();

// ================================
// Pemanggilan Method
// ================================
echo "Line 61 : " . $komputer->tampilkan_processor() . "<br/>";
echo "Line 62 : " . $laptop->display_processor() . "<br/>";
echo "Line 63 : " . $laptop->display_processor2() . "<br/>";
echo "Line 64 : " . $laptop->tampilkan_jenisprocessor() . "<br/>";
echo "Line 65 : " . $laptop->display_ram() . "<br/>";
echo "Line 66 : " . $laptop->display_vga() . "<br/>";
echo "Line 67 : " . $laptop->tampilkan_processorKomputer() . "<br/>";
?>
