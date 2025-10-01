<?php
// ===============================================
// CLASS ABSTRAK & PENURUNANNYA
// ===============================================

// Class abstrak (abstract class) adalah class yang tidak bisa dibuat objek langsung.
// Hanya bisa digunakan jika diturunkan ke class lain (extends).
// Minimal harus punya satu abstract method.

// Tujuan abstract class: 
// Agar class turunan wajib membuat (override) method-method abstrak induknya.

abstract class Hewan {
    // Method abstrak → hanya deklarasi, tanpa isi
    abstract public function Makan();
    abstract public function Bergerak();
    abstract public function Beranak();
}

// ===============================================
// Class Turunan: Burung
// ===============================================
class Burung extends Hewan {

    public function Makan() {
        return "Burung makan biji-bijian<br/>";
    }

    public function Bergerak() {
        return "Burung bergerak dengan berjalan, terbang dan melompat<br/>";
    }

    public function Beranak() {
        return "Burung beranak dengan bertelur<br/>";
    }
}

// ===============================================
// Class Turunan: Kambing
// ===============================================
class Kambing extends Hewan {

    public function Makan() {
        return "Kambing makan rumput<br/>";
    }

    public function Bergerak() {
        return "Kambing bergerak dengan berjalan dan berlari<br/>";
    }

    public function Beranak() {
        return "Kambing beranak dengan melahirkan<br/>";
    }
}

// ===============================================
// PEMBUATAN OBJEK DAN PEMANGGILAN METHOD
// ===============================================
$burung = new Burung();
$kambing = new Kambing();

// Menampilkan perilaku Burung
echo "<b>Perilaku Burung:</b><br/>";
echo $burung->Makan();
echo $burung->Bergerak();
echo $burung->Beranak();

echo "<br/>";

// Menampilkan perilaku Kambing
echo "<b>Perilaku Kambing:</b><br/>";
echo $kambing->Makan();
echo $kambing->Bergerak();
echo $kambing->Beranak();
?>
