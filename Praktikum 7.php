<?php
// Class Induk
class Tabungan {
    private $nama;    // tetap private untuk enkapsulasi
    private $saldo;

    public function __construct($nama, $saldoAwal) {
        $this->nama = $nama;
        $this->saldo = $saldoAwal;
    }

    // getter untuk nama
    public function getNama() {
        return $this->nama;
    }

    // getter untuk saldo
    public function getSaldo() {
        return $this->saldo;
    }

    // Method setor tunai
    public function setor($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            echo $this->getNama() . " menyetor Rp" . $jumlah . "<br>";
        }
    }

    // Method tarik tunai
    public function tarik($jumlah) {
        if ($jumlah > 0 && $jumlah <= $this->saldo) {
            $this->saldo -= $jumlah;
            echo $this->getNama() . " menarik Rp" . $jumlah . "<br>";
        } else {
            echo $this->getNama() . " gagal menarik dana!<br>";
        }
    }
}

// Class Anak (Siswa)
class Siswa1 extends Tabungan {}
class Siswa2 extends Tabungan {}
class Siswa3 extends Tabungan {}

// Program utama
$siswa = [
    new Siswa1("Siswa 1", 100000),
    new Siswa2("Siswa 2", 150000),
    new Siswa3("Siswa 3", 200000)
];

// Tampilkan saldo awal (gunakan getNama())
echo "<h3>Saldo Awal:</h3>";
foreach ($siswa as $data) {
    echo $data->getNama() . ": Rp" . $data->getSaldo() . "<br>";
}

echo "<hr>";

// Transaksi
$siswa[0]->setor(50000);     // Siswa 1 setor
$siswa[1]->tarik(20000);     // Siswa 2 tarik
$siswa[2]->setor(30000);     // Siswa 3 setor
$siswa[2]->tarik(50000);     // Siswa 3 tarik

echo "<hr>";

// Tampilkan saldo akhir
echo "<h3>Saldo Akhir:</h3>";
foreach ($siswa as $data) {
    echo $data->getNama() . ": Rp" . $data->getSaldo() . "<br>";
}

// Menulis ke file
$file = fopen("data_tabungan.txt", "w");
foreach ($siswa as $data) {
    fwrite($file, $data->getNama() . " memiliki saldo Rp" . $data->getSaldo() . "\n");
}
fclose($file);

// Baca dari file
echo "<hr><h3>Data dari File:</h3>";
$file = fopen("data_tabungan.txt", "r");
while (!feof($file)) {
    $line = fgets($file);
    if ($line !== false) echo nl2br(htmlspecialchars($line));
}
fclose($file);
?>
