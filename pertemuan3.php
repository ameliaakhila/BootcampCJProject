<?php
/*
====================================================
MATERI PHP – FUNCTION, STUDI KASUS, & OOP
Output: Terminal (CLI) & Browser (HTML)
====================================================
*/

/* ==================================================
PENGATUR OUTPUT
================================================== */
// Jika dijalankan di browser → pakai <br>
// Jika dijalankan di terminal → pakai PHP_EOL
$br = (php_sapi_name() === 'cli') ? PHP_EOL : "<br>";
$hr = (php_sapi_name() === 'cli')
    ? str_repeat("=", 50) . PHP_EOL
    : "<hr>";

/* ==================================================
HTML HEADER
================================================== */
echo "<!DOCTYPE html>
<html>
<head>
    <title>Materi Dasar PHP</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h1, h2 { color: #6a1b9a; }
        h1 { text-align: center; }
        .box { background: #fff; padding: 15px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,.1); }
        pre { background: #272822; color: #f8f8f2; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<h1>Materi Dasar PHP – Function, Studi Kasus, & OOP</h1>";

/* ==================================================
1. FUNCTION DASAR
================================================== */
echo "<div class='box'><h2>1. FUNCTION DASAR</h2>";

/**
 * Fungsi greeting
 * Menampilkan sapaan sederhana
 */
function greeting()
{
    return "Halo Ratu 👑";
}
echo greeting() . $br . $br;

/**
 * Fungsi berhitung
 * Menjumlahkan dua angka
 */
function berhitung($a, $b)
{
    return $a + $b;
}
echo "Hasil 5 + 3 = " . berhitung(5, 3) . $br;

echo "</div>";

/* ==================================================
2. SISTEM PENILAIAN SISWA
================================================== */
echo "<div class='box'><h2>2. SISTEM PENILAIAN SISWA</h2>";

/**
 * Menghitung nilai akhir berdasarkan bobot
 */
function nilaiAkhir($tugas, $uts, $uas)
{
    return round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4));
}

/**
 * Menentukan grade
 */
function gradeNilai($nilai)
{
    if ($nilai >= 90)
        return "A";
    if ($nilai >= 80)
        return "B";
    if ($nilai >= 70)
        return "C";
    return "D";
}

/**
 * Menentukan kelulusan
 */
function statusKelulusan($nilai)
{
    return ($nilai >= 70) ? "LULUS 🎉" : "TIDAK LULUS ❌";
}

// Data nilai siswa
$tugas = 80;
$uts = 85;
$uas = 90;

// Proses
$akhir = nilaiAkhir($tugas, $uts, $uas);
$grade = gradeNilai($akhir);
$status = statusKelulusan($akhir);

// Output
echo "<pre>";
echo "Nilai Akhir   : $akhir" . $br;
echo "Grade         : $grade" . $br;
echo "Status        : $status" . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
3. SISTEM DISKON BELANJA
================================================== */
echo "<div class='box'><h2>3. SISTEM DISKON BELANJA</h2>";

/**
 * Menghitung total belanja
 */
function totalBelanja($a, $b, $c)
{
    return $a + $b + $c;
}

/**
 * Menentukan diskon
 */
function diskon($total)
{
    if ($total >= 100000)
        return 0.2;
    if ($total >= 50000)
        return 0.1;
    return 0;
}

/**
 * Menghitung total bayar
 */
function totalBayar($total, $diskon)
{
    return $total - ($total * $diskon);
}

// Data belanja
$harga1 = 50000;
$harga2 = 30000;
$harga3 = 20000;

// Proses
$total = totalBelanja($harga1, $harga2, $harga3);
$diskonPersen = diskon($total);
$bayar = totalBayar($total, $diskonPersen);

// Output
echo "<pre>";
echo "Total Belanja : Rp$total" . $br;
echo "Diskon        : " . ($diskonPersen * 100) . "%" . $br;
echo "Total Bayar   : Rp$bayar" . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
4. OOP – CLASS & OBJECT
================================================== */
echo "<div class='box'><h2>4. OOP – CLASS & OBJECT</h2>";

/**
 * Class Mahasiswa
 */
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

// Membuat objek
$mhs1 = new Mahasiswa("Andi", "12345", "Informatika");

// Output
echo "<pre>";
echo $mhs1->tampilkanData() . $br;
echo "</pre>";
echo "</div>";

/* ==================================================
SELESAI
================================================== */
echo "<div class='box'><h2>✅ Program selesai dijalankan</h2></div>";
echo "</body></html>";
?>