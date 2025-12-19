<?php
echo "<!DOCTYPE html>
<html>
<head>
    <title>Pola Looping PHP</title>
    <style>
        body {
            font-family: Consolas, monospace;
            background: #f4f6f8;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        h2 {
            color: #6a1b9a;
            margin-bottom: 5px;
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
            overflow-x: auto;
        }
    </style>
</head>
<body>";

echo "<h1>Tugas 2 Latihan Pola Looping Pada PHP!</h1>";

/* ==============================================
1. POLA SEGITIGA ANGKA
============================================== */
echo "<div class='box'><h2>1. Pola Segitiga Angka</h2><pre>";
for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
2. SEGITIGA TERBALIK ANGKA
============================================== */
echo "<div class='box'><h2>2. Pola Segitiga Terbalik Angka</h2><pre>";
for ($i = 4; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
3. POLA KOTAK 5x5
============================================== */
echo "<div class='box'><h2>3. Pola Kotak 5x5</h2><pre>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= 5; $j++) {
        echo "* ";
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
4. POLA DIAGONAL
============================================== */
echo "<div class='box'><h2>4. Pola Diagonal</h2><pre>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= 5; $j++) {
        echo ($i == $j) ? "* " : "  ";
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
5. PIRAMIDA ANGKA
============================================== */
echo "<div class='box'><h2>5. Pola Piramida Angka</h2><pre>";
for ($i = 1; $i <= 5; $i++) {
    for ($sp = 5 - $i; $sp > 0; $sp--) {
        echo " ";
    }
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
6. KOTAK BINTANG BERONGGA
============================================== */
echo "<div class='box'><h2>6. Pola Bintang Berongga (5x5)</h2><pre>";
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= 5; $j++) {
        if ($i == 1 || $i == 5 || $j == 1 || $j == 5) {
            echo "* ";
        } else {
            echo "  ";
        }
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
7. POLA KETUPAT BINTANG
============================================== */
echo "<div class='box'><h2>7. Pola Ketupat Bintang</h2><pre>";
$size = 5;

// bagian atas
for ($i = 1; $i <= $size; $i++) {
    for ($sp = $size - $i; $sp > 0; $sp--)
        echo " ";
    for ($j = 1; $j <= (2 * $i - 1); $j++)
        echo "*";
    echo "\n";
}

// bagian bawah
for ($i = $size - 1; $i >= 1; $i--) {
    for ($sp = $size - $i; $sp > 0; $sp--)
        echo " ";
    for ($j = 1; $j <= (2 * $i - 1); $j++)
        echo "*";
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
8. TABEL PERKALIAN 1–10
============================================== */
echo "<div class='box'><h2>8. Tabel Perkalian 1–10</h2><pre>";
for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= 10; $j++) {
        printf("%4d", $i * $j);
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
9. POLA ZIG-ZAG ANGKA
============================================== */
echo "<div class='box'><h2>9. Pola Zig-Zag Angka (1–10)</h2><pre>";
for ($i = 1; $i <= 3; $i++) {
    for ($j = $i; $j <= 10; $j += 3) {
        echo $j . " ";
    }
    echo "\n";
}
echo "</pre></div>";

/* ==============================================
10. GANJIL & GENAP BERSELING
============================================== */
echo "<div class='box'><h2>10. Pola Ganjil & Genap Berselang</h2><pre>";
for ($i = 1; $i <= 10; $i++) {
    echo ($i % 2 == 0) ? "E " : "O ";
}
echo "\n</pre></div>";

echo "</body></html>";
