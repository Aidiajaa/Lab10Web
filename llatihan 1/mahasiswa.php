<?php

class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8') . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("312410001", "Andi Pratama", "Teknik Informatika");
$mhs2 = new Mahasiswa("312410002", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312410003", "Citra Lestari", "Teknik Industri");

echo "<h3>Data Awal Mahasiswa</h3>";
echo "<strong>Mahasiswa 1:</strong><br>";
$mhs1->tampilkanData();

echo "<strong>Mahasiswa 2:</strong><br>";
$mhs2->tampilkanData();

echo "<strong>Mahasiswa 3:</strong><br>";
$mhs3->tampilkanData();

$mhs2->ubahProgramStudi("Teknik Informatika");

echo "<hr>";
echo "<h3>Data Setelah Mahasiswa 2 Pindah Program Studi</h3>";
echo "<strong>Mahasiswa 1 (Tidak Berubah):</strong><br>";
$mhs1->tampilkanData();

echo "<strong>Mahasiswa 2 (Berubah):</strong><br>";
$mhs2->tampilkanData();

echo "<strong>Mahasiswa 3 (Tidak Berubah):</strong><br>";
$mhs3->tampilkanData();
?>