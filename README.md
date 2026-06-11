# SmartFarming Tebu

A simple PHP CRUD app with Bootstrap and Chart.js for managing sugarcane farming plots.

## Setup
1. Place project in `htdocs/smartfarm`
2. Create MySQL database `smart_farming`
3. Create table `lahan` with columns: `id`, `nama`, `luas`, `umur`, `status`
4. Use XAMPP and open `http://localhost/smartfarm/`

## Notes
- `koneksi.php` connects to MySQL.
- `index.php` displays form, table, chart, summary cards, filter/search, flash alerts, and export CSV.
- `simpan.php`, `update.php`, `hapus.php` use prepared statements and session flash messages.
# 🌱 Smart Farm

Project Smart Farm adalah aplikasi berbasis PHP dan MySQL yang digunakan untuk mengelola data pertanian secara digital.

## 📋 Fitur

* Tambah data tanaman
* Edit data tanaman
* Hapus data tanaman
* Tampilkan data tanaman
* Export data
* Koneksi database MySQL
* Interface berbasis web

## 🛠️ Teknologi yang Digunakan

* PHP
* MySQL
* HTML
* CSS
* XAMPP
* Git & GitHub

## 📂 Struktur Project

```text
smartfarm/
│
├── index.php
├── koneksi.php
├── simpan.php
├── edit.php
├── update.php
├── hapus.php
├── export.php
├── simpan.py
└── README.md
```

## 🚀 Cara Menjalankan

1. Install XAMPP.
2. Jalankan Apache dan MySQL.
3. Salin project ke folder:

```text
C:\xampp\htdocs\smartfarm
```

4. Buat database MySQL:

```sql
CREATE DATABASE smart_farming;
```

5. Import tabel yang diperlukan.
6. Buka browser:

```text
http://localhost/smartfarm
```

## 👨‍💻 Developer

**Mohammad Alwi Nurhadi**

Mahasiswa Informatika

## 📌 Catatan

Project ini dibuat sebagai media pembelajaran pemrograman web, database, Git, dan GitHub.
