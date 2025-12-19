<?php
// Aktifkan output HTML
echo "<!DOCTYPE html>
<html>
<head>
    <title>Materi Dasar PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background: #f9f9f9;
            padding: 20px;
        }
        h2 {
            color: #6a1b9a;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }
        .box {
            background: #fff;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,.1);
        }
        pre {
            background: #272822;
            color: #f8f8f2;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>";

/* ==============================================
1. VARIABEL & OUTPUT
============================================== */
echo "<div class='box'>";
echo "<h2>1. Variabel & Output</h2>";

$salam = "Selamat Datang Ratu,";
$salam2 = "Bagaimana harimu hari ini?";

echo "<pre>";
echo $salam . " " . $salam2;
echo "</pre>";
echo "</div>";

/* ==============================================
2. OPERATOR ARITMATIKA
============================================== */
echo "<div class='box'>";
echo "<h2>2. Operator Aritmatika</h2>";

$angka1 = 10;
$angka2 = 5;
$angka3 = 10;

echo "<pre>";
echo "Angka 1 = $angka1\n";
echo "Angka 2 = $angka2\n\n";

echo "Penjumlahan : $angka1 + $angka2 = " . ($angka1 + $angka2) . "\n";
echo "Pengurangan : $angka1 - $angka2 = " . ($angka1 - $angka2) . "\n";
echo "Perkalian   : $angka1 * $angka2 = " . ($angka1 * $angka2) . "\n";
echo "Pembagian   : $angka1 / $angka2 = " . ($angka1 / $angka2) . "\n";
echo "Modulus     : $angka1 % $angka2 = " . ($angka1 % $angka2) . "\n";
echo "Total       : $angka1 + $angka2 - $angka3 = " . ($angka1 + $angka2 - $angka3);
echo "</pre>";
echo "</div>";

/* ==============================================
3. OPERATOR PERBANDINGAN
============================================== */
echo "<div class='box'>";
echo "<h2>3. Operator Perbandingan</h2>";

echo "<pre>";
echo "10 == 5  : ";
var_dump($angka1 == $angka2);
echo "10 == 10 : ";
var_dump($angka1 == $angka3);
echo "10 != 5  : ";
var_dump($angka1 != $angka2);
echo "10 > 5   : ";
var_dump($angka1 > $angka2);
echo "10 < 5   : ";
var_dump($angka1 < $angka2);
echo "</pre>";
echo "</div>";

/* ==============================================
4. OPERATOR LOGIKA
============================================== */
echo "<div class='box'>";
echo "<h2>4. Operator Logika</h2>";

echo "<pre>";
echo "(10 > 5) && (10 == 10) : ";
var_dump(($angka1 > $angka2) && ($angka1 == $angka3));
echo "</pre>";
echo "</div>";

/* ==============================================
5. KONDISIONAL IF ELSE (LOGIN)
============================================== */
echo "<div class='box'>";
echo "<h2>5. Kondisional If Else (Login)</h2>";

$username = "amelcantik123";
$password = "orangcantik123";

echo "<pre>";
if ($username === "amelcantik123" && $password === "orangcantik123") {
    echo "Login berhasil!\nSelamat Datang Yang Mulia Ratu 👑";
} else {
    echo "Login gagal!\nUsername atau Password salah!";
}
echo "</pre>";
echo "</div>";

/* ==============================================
6. IF ELSE SEDERHANA
============================================== */
echo "<div class='box'>";
echo "<h2>6. If Else Sederhana (Kelulusan)</h2>";

$nilai = 85;

echo "<pre>";
echo "Nilai = $nilai\n";
echo ($nilai >= 85) ? "Status: LULUS 🎉" : "Status: TIDAK LULUS ❌";
echo "</pre>";
echo "</div>";

/* ==============================================
7. NESTED IF
============================================== */
echo "<div class='box'>";
echo "<h2>7. Nested If (Penilaian)</h2>";

$nilai = 90;
$kehadiran = 80;
$keaktifan = 60;

echo "<pre>";
if ($nilai >= 90) {
    echo "Akademik : Grade A+\n";
    if ($kehadiran >= 80) {
        echo "Kehadiran: Grade A\n";
        if ($keaktifan >= 70) {
            echo "Keaktifan: Grade B+";
        } else {
            echo "Gagal: Keaktifan kurang";
        }
    } else {
        echo "Gagal: Kehadiran kurang";
    }
} else {
    echo "Gagal: Nilai akademik kurang";
}
echo "</pre>";
echo "</div>";

/* ==============================================
8. PENENTUAN GRADE
============================================== */
echo "<div class='box'>";
echo "<h2>8. Penentuan Grade</h2>";

$nilai = 60;

echo "<pre>";
if ($nilai >= 90) {
    echo "Grade A+";
} elseif ($nilai >= 80) {
    echo "Grade A";
} elseif ($nilai >= 70) {
    echo "Grade B";
} else {
    echo "Grade Blok ❌";
}
echo "</pre>";
echo "</div>";

/* ==============================================
9. PERTUKARAN NILAI
============================================== */
echo "<div class='box'>";
echo "<h2>9. Pertukaran Nilai</h2>";

$a = 5;
$b = 6;

$switchA = $a * $b / $a;
$switchB = $a * $b / $b;

echo "<pre>";
echo "Nilai A = $switchA\n";
echo "Nilai B = $switchB";
echo "</pre>";
echo "</div>";

echo "</body></html>";