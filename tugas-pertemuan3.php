<?php
/* ==================================================
LATIHAN OOP – CLASS MAHASISWA, PRODUK, & BUKU
Output: Browser (HTML) & Terminal (CLI)
================================================== */

// Output helper
$br = (php_sapi_name() === 'cli') ? PHP_EOL : "<br>";
$hr = (php_sapi_name() === 'cli')
    ? str_repeat("=", 50) . PHP_EOL
    : "<hr>";

// HTML header
echo "<!DOCTYPE html>
<html>
<head>
    <title>Latihan OOP PHP</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h1, h2 { color: #6a1b9a; }
        h1 { text-align: center; }
        .box { background: #fff; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,.1); }
        pre { background: #272822; color: #f8f8f2; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<h1>Tugas 2 Latihan OOP Pada PHP!</h1>";

/* ==================================================
1. Class Mahasiswa
================================================== */
echo "<div class='box'><h2>1. Class Mahasiswa</h2>";

// Class Mahasiswa
class Mahasiswa
{
    public $nama;
    public $nim;
    public $jurusan;

    public function __construct($nama, $nim, $jurusan)
    {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
    }

    public function tampilkanData()
    {
        return "Nama: $this->nama | NIM: $this->nim | Jurusan: $this->jurusan";
    }
}

// Membuat objek Mahasiswa
$mhs1 = new Mahasiswa("Andi", "12345", "Informatika");
$mhs2 = new Mahasiswa("Sari", "67890", "Teknik Elektro");

// Output
echo "<pre>";
echo $mhs1->tampilkanData() . $br;
echo $mhs2->tampilkanData() . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
2. Class Produk
================================================== */
echo "<div class='box'><h2>2. Class Produk</h2>";

// Class Produk
class Produk
{
    public $nama;
    public $harga;
    public $stok;

    public function __construct($nama, $harga, $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function cekStok()
    {
        return $this->stok > 0 ? "Stok tersedia: $this->stok" : "Stok habis";
    }

    public function tampilkanProduk()
    {
        return "Produk: $this->nama | Harga: Rp$this->harga | " . $this->cekStok();
    }
}

// Membuat objek Produk
$produk1 = new Produk("Laptop", 10000000, 5);
$produk2 = new Produk("Mouse", 150000, 0);

// Output
echo "<pre>";
echo $produk1->tampilkanProduk() . $br;
echo $produk2->tampilkanProduk() . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
3. Class Buku
================================================== */
echo "<div class='box'><h2>3. Class Buku</h2>";

// Class Buku
class Buku
{
    public $judul;
    public $penulis;
    public $tahun;

    public function __construct($judul, $penulis, $tahun)
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    public function infoBuku()
    {
        return "Judul: $this->judul | Penulis: $this->penulis | Tahun: $this->tahun";
    }
}

// Membuat objek Buku
$buku1 = new Buku("Belajar PHP", "Andi Saputra", 2023);
$buku2 = new Buku("Pemrograman OOP", "Sari Dewi", 2022);

// Output
echo "<pre>";
echo $buku1->infoBuku() . $br;
echo $buku2->infoBuku() . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
SELESAI
================================================== */
echo "<div class='box'><h2>✅ Latihan Selesai</h2></div>";
echo "</body></html>";
?>