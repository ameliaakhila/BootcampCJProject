<?php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Latihan Looping PHP</title>
    <style>
        body {
            font-family: Consolas, monospace;
            background: #f5f7fa;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        h2 {
            color: #6a1b9a;
        }
        .box {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,.1);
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

echo "<h1>🔁 Latihan Looping & Pola PHP</h1>";

/* ==============================================
1. SEGITIGA PIRAMIDA
============================================== */
echo "<div class='box'>";
echo "<h2>1. Pola Piramida</h2>";

$a = 4;

echo "<pre>";
for ($i = 1; $i <= $a; $i++) {
    // Cetak spasi
    for ($j = 0; $j < $a - $i; $j++) {
        echo " ";
    }
    // Cetak bintang
    for ($j = 1; $j <= (2 * $i - 1); $j++) {
        echo "*";
    }
    echo "\n";
}
echo "</pre>";
echo "</div>";

/* ==============================================
2. POLA ANGKA BERTINGKAT
============================================== */
echo "<div class='box'>";
echo "<h2>2. Pola Angka</h2>";

echo "<pre>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }
    echo "\n";
}
echo "</pre>";
echo "</div>";

/* ==============================================
3. POLA PERSEGI PANJANG
============================================== */
echo "<div class='box'>";
echo "<h2>3. Pola Persegi Bintang</h2>";

$a = 4;
$jumlahBintang = $a * 2 - 1;

echo "<pre>";
for ($i = 1; $i <= $a; $i++) {
    for ($j = 1; $j <= $jumlahBintang; $j++) {
        echo "*";
    }
    echo "\n";
}
echo "</pre>";
echo "</div>";

/* ==============================================
4. SEGITIGA TERBALIK (FIXED)
============================================== */
echo "<div class='box'>";
echo "<h2>4. Segitiga Terbalik</h2>";

$a = 4;

echo "<pre>";
for ($i = $a; $i >= 1; $i--) {
    // Spasi di kiri
    for ($j = 0; $j < $a - $i; $j++) {
        echo " ";
    }
    // Bintang
    for ($j = 1; $j <= (2 * $i - 1); $j++) {
        echo "*";
    }
    echo "\n";
}
echo "</pre>";
echo "</div>";

echo "</body></html>";