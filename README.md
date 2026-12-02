# identitas mahasiswa
- Nama : Muhamad Iqbal Hafidho
- NPM : 2371020090
- Program Studi : Sistem Informasi
- kelas : 7C
- Kelompok kompre : 16
- fakultas : Sains dan Teknologi
- Universitas : UIN Raden Intan Lampung
- https://github.com/Muhamadiqbalhafidho/sakuin.git
- Video Tutorial : https://drive.google.com/file/d/1i35AbSsxCSlluOf57bXL8vrJF2Qs7Yo4/view?usp=sharing

# SAKUIN

SAKUIN adalah aplikasi berbasis web untuk membantu
pelajar, mahasiswa, dan masyarakat dalam mencatat
serta mengelola keuangan pribadi.

Aplikasi ini dikembangkan sebagai proyek tugas
ujian komprehensif bidang teknologi informasi.

## Fitur Utama

### Dashboard
- Informasi saldo tersedia.
- Total pemasukan dan pengeluaran.
- Total uang dimiliki.
- Total tabungan.
- Grafik keuangan.
- Filter laporan berdasarkan bulan dan tahun.

### Transaksi
- Menambahkan pemasukan.
- Menambahkan pengeluaran.
- Melihat riwayat transaksi.
- Mengubah transaksi.
- Menghapus transaksi.
- Filter jenis transaksi.
- Validasi nominal dan saldo.

### Target Tabungan
- Membuat target tabungan.
- Mengubah target tabungan.
- Melakukan setoran tabungan.
- Melakukan penarikan tabungan.
- Melihat progres pencapaian.
- Menghapus target dengan saldo kosong.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.3 | Bahasa pemrograman |
| Laravel 13 | Framework backend |
| MySQL 8.4 | Database |
| Blade | Template engine |
| HTML dan CSS | Antarmuka pengguna |
| JavaScript | Interaksi antarmuka |
| Nginx | Web server |
| Docker | Containerization |
| Docker Compose | Pengelolaan container |
| Git dan GitHub | Version control |
| Visual Studio Code | Code editor |

## Implementasi Fundamental Pemrograman

- Variabel dan tipe data.
- Operator aritmatika dan logika.
- Percabangan.
- Perulangan.
- Array dan struktur data.
- Function dan method.
- Validasi input.

## Object-Oriented Programming

SAKUIN menerapkan konsep OOP dalam
pengelolaan transaksi keuangan.

- Encapsulation.
- Inheritance.
- Polymorphism.
- Abstraction.

Logika bisnis dipusatkan pada FinanceService
agar dapat digunakan kembali oleh controller
web dan REST API.

## Arsitektur Aplikasi

Aplikasi menggunakan arsitektur MVC
(Model, View, Controller) dengan service layer.

Alur aplikasi:

Browser / API Client
        |
      Nginx
        |
Laravel Controller
        |
  FinanceService
        |
      Model
        |
      MySQL

## Arsitektur Docker

SAKUIN menggunakan tiga container:

| Container | Fungsi |
|---|---|
| sakuin-app | PHP dan Laravel |
| sakuin-nginx | Web server |
| sakuin-mysql | Database MySQL |

Data MySQL disimpan menggunakan Docker volume
agar tetap tersedia setelah container dihentikan.

## REST API

Base URL:

    http://localhost:8081/api

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | /summary | Ringkasan keuangan |
| GET | /transactions | Daftar transaksi |
| GET | /transactions/{id} | Detail transaksi |
| POST | /transactions | Tambah transaksi |
| PUT | /transactions/{id} | Ubah transaksi |
| DELETE | /transactions/{id} | Hapus transaksi |

API menggunakan format JSON untuk pertukaran data.

## Error Handling

Sistem menggunakan validasi Laravel dan
mekanisme try-catch untuk menangani kesalahan.

| Status Code | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 404 | Data tidak ditemukan |
| 422 | Validasi gagal |
| 500 | Kesalahan internal server |

## Instalasi

### Persyaratan

- Git
- Docker Desktop
- Docker Compose

### Clone Repository

    git clone https://github.com/Muhamadiqbalhafidho/sakuin
    cd sakuin 
    
    https://drive.google.com/file/d/1i35AbSsxCSlluOf57bXL8vrJF2Qs7Yo4/view?usp=sharing

### Konfigurasi Environment

Buat file .env berdasarkan .env.example.

Pada Windows PowerShell:

    Copy-Item .env.example .env

Sesuaikan konfigurasi database dengan
service MySQL pada compose.yaml.

### Build dan Jalankan Docker

    docker compose build app
    docker compose up -d

### Instalasi Dependency

    docker compose exec app composer install

### Generate Application Key

    docker compose exec app php artisan key:generate

### Migration dan Seeder

    docker compose exec app php artisan migrate --seed

### Akses Aplikasi

    http://localhost:8081

### Menghentikan Aplikasi

    docker compose stop

### Menjalankan Kembali Aplikasi

    docker compose up -d

## Pengujian REST API

Pengujian dilakukan melalui terminal PowerShell
Visual Studio Code menggunakan curl.

Contoh request:

    curl.exe -i http://localhost:8081/api/summary

## Pengujian Docker

    docker compose ps
    docker compose build app
    docker build -t sakuin-app:kompre .
    docker run --rm --entrypoint php sakuin-app:kompre -v

## Keamanan dan Batasan

SAKUIN merupakan aplikasi demonstrasi lokal
untuk satu pengguna.

Aplikasi belum menggunakan autentikasi pengguna
dan tidak ditujukan untuk deployment publik.

## Tujuan Pengembangan

Proyek ini dibuat untuk mendemonstrasikan
penerapan fundamental pemrograman, OOP,
arsitektur MVC, REST API, JSON, error handling,
database, Docker, dan version control.

## Versi

SAKUIN v1.0

Dikembangkan untuk tugas ujian komprehensif.
