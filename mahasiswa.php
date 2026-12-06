<?php
// file: mahasiswa.php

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

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, "UTF-8") . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, "UTF-8") . "<br><hr>";
    }
}

$mhs1 = new Mahasiswa("312510148", "Faza Fauzan Adhima", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510149", "Rizky Pratama", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510150", "Siti Nurhaliza", "Teknik Komputer");

echo "<h3>Data Awal</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak");

echo "<h3>Setelah Mahasiswa 1 Ubah Program Studi</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();