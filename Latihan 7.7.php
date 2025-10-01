<?php
class Employee
{
    private $first_name;
    private $last_name;
    private $age;

    // Constructor untuk mengisi nilai saat objek dibuat
    public function __construct($first_name, $last_name, $age)
    {
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->age = $age;
    }

    // Method untuk mengembalikan nama depan
    public function getFirstName()
    {
        return $this->first_name;
    }

    // Method untuk mengembalikan nama belakang
    public function getLastName()
    {
        return $this->last_name;
    }

    // Method untuk mengembalikan umur
    public function getAge()
    {
        return $this->age;
    }
}

// Membuat objek pertama
$objEmployeeOne = new Employee('Bob', 'Smith', 30);

// Menampilkan data employee pertama
echo "<b>Data Employee 1:</b><br/>";
echo "Nama Depan: " . $objEmployeeOne->getFirstName() . "<br/>";
echo "Nama Belakang: " . $objEmployeeOne->getLastName() . "<br/>";
echo "Umur: " . $objEmployeeOne->getAge() . "<br/>";

echo "<hr/>"; // garis pemisah

// Membuat objek kedua
$objEmployeeTwo = new Employee('John', 'Smith', 34);

// Menampilkan data employee kedua
echo "<b>Data Employee 2:</b><br/>";
echo "Nama Depan: " . $objEmployeeTwo->getFirstName() . "<br/>";
echo "Nama Belakang: " . $objEmployeeTwo->getLastName() . "<br/>";
echo "Umur: " . $objEmployeeTwo->getAge() . "<br/>";
?>
