# 🚀 Panduan Menjalankan Project PHP

Dokumen ini menjelaskan langkah-langkah **instalasi dan menjalankan PHP** mulai dari penggunaan **local server (XAMPP & Laragon)**, **manual melalui terminal**, hingga menggunakan **extension PHP di Visual Studio Code**.

---

## 📌 Persyaratan Sistem

Sebelum memulai, pastikan perangkat kamu sudah memenuhi hal berikut:

- Sistem Operasi: Windows / Linux / macOS  
- PHP versi **7.4 atau lebih baru**  
- Web browser (Chrome, Firefox, dll)  
- Text editor (disarankan: **Visual Studio Code**)  

---

## 🔧 Cara 1: Menjalankan PHP Menggunakan XAMPP (htdocs)

### 1️⃣ Instal XAMPP
- Download XAMPP dari: https://www.apachefriends.org  
- Install seperti biasa hingga selesai  

### 2️⃣ Jalankan Apache
- Buka **XAMPP Control Panel**
- Klik tombol **Start** pada Apache  

### 3️⃣ Simpan Project PHP
Masuk ke folder berikut:
```

C:\xampp\htdocs\

```

Buat folder project, contoh:
```

C:\xampp\htdocs\project-php

```

### 4️⃣ Jalankan di Browser
Buka browser dan akses:
```

[http://localhost/project-php](http://localhost/project-php)

```

---

## 🔧 Cara 2: Menjalankan PHP Menggunakan Laragon (www)

### 1️⃣ Instal Laragon
- Download Laragon dari: https://laragon.org  
- Install dan jalankan Laragon  

### 2️⃣ Start Server
- Klik tombol **Start All**

### 3️⃣ Simpan Project PHP
Masuk ke folder:
```

C:\laragon\www\

```

Buat folder project, contoh:
```

C:\laragon\www\project-php

```

### 4️⃣ Jalankan di Browser
Akses melalui:
```

[http://localhost/project-php](http://localhost/project-php)

```
atau:
```

[http://project-php.test](http://project-php.test)

````

---

## 🖥️ Cara 3: Menjalankan PHP Secara Manual Melalui Terminal

Cara ini digunakan untuk menjalankan file PHP **tanpa web server** (tanpa XAMPP / Laragon).  
Cocok untuk script sederhana, logika, atau testing cepat.

---

### 1️⃣ Pastikan PHP Terinstal
Cek versi PHP:
```bash
php -v
````

Jika belum terinstal, download PHP dari:
[https://www.php.net/downloads](https://www.php.net/downloads)

---

### 2️⃣ Masuk ke Folder File PHP

Gunakan perintah `cd` untuk berpindah direktori:

```bash
cd path/ke/folder/project
```

Contoh di Windows:

```bash
cd C:\xampp\htdocs\project-php
```

---

### 3️⃣ Jalankan File PHP

Gunakan perintah berikut:

```bash
php namafile.php
```

Contoh:

```bash
php index.php
```

---

### 4️⃣ Hasil Ditampilkan di Terminal

Output dari script PHP akan langsung muncul di terminal.

⚠️ Catatan:

* Cara ini **tidak bisa menjalankan HTML + CSS secara visual**
* Tidak cocok untuk aplikasi web berbasis browser
* Cocok untuk:

  * Script logika
  * Perhitungan
  * Testing fungsi PHP
  * Program CLI (Command Line Interface)

---

### 📌 Contoh Script PHP CLI

```php
<?php
echo "Hello World dari Terminal!";
```

Output:

```
Hello World dari Terminal!
```

---

## 💡 Kapan Menggunakan Cara Ini?

Gunakan `php namafile.php` jika:

* Tidak membutuhkan browser
* Hanya ingin melihat output teks
* Sedang belajar dasar PHP
* Membuat script otomatis (CLI)

---

## 🧩 Cara 4: Menjalankan PHP Menggunakan Extension PHP di VS Code

### 1️⃣ Instal Visual Studio Code

* Download dari: [https://code.visualstudio.com](https://code.visualstudio.com)

---

### 2️⃣ Instal Extension PHP

* Buka VS Code
* Masuk ke **Extensions (Ctrl + Shift + X)**
* Cari dan install:

  * **PHP Server**
  * **PHP Intelephense** (opsional, untuk autocomplete)

---

### 3️⃣ Jalankan PHP Server

* Klik kanan pada file `index.php`
* Pilih **PHP Server: Serve Project**
* Browser akan terbuka otomatis

---

## 📂 Contoh Struktur Project PHP

```
project-php/
│
├── index.php
├── koneksi.php
├── assets/
│   └── style.css
└── README.md
```

---

## ⚠️ Catatan Penting

* Pastikan file utama bernama `index.php`
* Aktifkan Apache jika menggunakan XAMPP atau Laragon
* Gunakan port yang tidak bentrok (misalnya 8000 atau 8080)

---

## 💡 Tips Tambahan

* Gunakan **Laragon** untuk pengembangan yang lebih ringan dan cepat
* Gunakan **VS Code + PHP Intelephense** agar coding lebih nyaman
* Aktifkan error reporting saat development:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

## ❤️ Penutup

Semoga panduan ini membantu kamu menjalankan project PHP dengan lancar.
Happy coding & semangat belajar PHP! 🚀