<?php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Latihan Tugas PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
            line-height: 1.6;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        h2 {
            color: #6a1b9a;
        }
        .box {
            background: #ffffff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        pre {
            background: #272822;
            color: #f8f8f2;
            padding: 12px;
            border-radius: 6px;
        }
    </style>
</head>
<body>";

echo "<h1>Tugas 1 Latihan Nested If Pada PHP!</h1>";

/* ==============================================
1. CEK GANJIL / GENAP
============================================== */
echo "<div class='box'>";
echo "<h2>1. Cek Ganjil atau Genap</h2>";

$angka = 1;

echo "<pre>";
echo "Angka = $angka\n";

if ($angka % 2 == 0) {
    echo "Hasil : Angka Genap";
} else {
    echo "Hasil : Angka Ganjil";
}
echo "</pre>";
echo "</div>";

/* ==============================================
2. CEK UMUR
============================================== */
echo "<div class='box'>";
echo "<h2>2. Cek Umur</h2>";

$umur = 20;

echo "<pre>";
echo "Umur = $umur tahun\n";

if ($umur >= 18) {
    echo "Status : Dewasa";
} else {
    echo "Status : Remaja";
}
echo "</pre>";
echo "</div>";

/* ==============================================
3. CEK DISKON BELANJA
============================================== */
echo "<div class='box'>";
echo "<h2>3. Cek Diskon Belanja</h2>";

$hargaBarang1 = 10000;
$hargaBarang2 = 110000;
$totalBelanja = $hargaBarang1 + $hargaBarang2;

echo "<pre>";
echo "Harga Barang 1 : Rp$totalBelanja\n";
echo "Total Belanja  : Rp$totalBelanja\n";

if ($totalBelanja >= 120000) {
    echo "Status : Selamat! Kamu dapat diskon 🎉";
} else {
    echo "Status : Belanja belum memenuhi syarat diskon";
}
echo "</pre>";
echo "</div>";

/* ==============================================
4. CEK GRADE NILAI
============================================== */
echo "<div class='box'>";
echo "<h2>4. Cek Nilai</h2>";

$nilaiKamu = 60;

echo "<pre>";
echo "Nilai = $nilaiKamu\n";

if ($nilaiKamu >= 90) {
    echo "Grade : A";
} elseif ($nilaiKamu >= 80) {
    echo "Grade : B";
} elseif ($nilaiKamu >= 70) {
    echo "Grade : C";
} else {
    echo "Grade : D";
}
echo "</pre>";
echo "</div>";

/* ==============================================
5. CEK SUHU RUANGAN
============================================== */
echo "<div class='box'>";
echo "<h2>5. Cek Suhu Ruangan</h2>";

$suhu = 40;

echo "<pre>";
echo "Suhu = $suhu °C\n";

if ($suhu >= 35) {
    echo "Cuaca : Panas Banget 🔥";
} elseif ($suhu >= 25 && $suhu < 35) {
    echo "Cuaca : Normal 🌤️";
} else {
    echo "Cuaca : Dingin ❄️";
}
echo "</pre>";
echo "</div>";

/* ==============================================
PENGERJAAN RUMAH (PR)
============================================== */
echo "<div class='box'>";
echo "<h2>📌 Pekerjaan Rumah (PR)</h2>";
echo "<pre>";
echo "1. Sistem Penilaian Mahasiswa\n";
echo "2. Aplikasi Cek Kelayakan Kredit\n";
echo "3. Sistem Tiket Bioskop\n";
echo "4. Sistem Diskon Toko (Level Diskon)";
echo "</pre>";
echo "</div>";

echo "</body></html>";
