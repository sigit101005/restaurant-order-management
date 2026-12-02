# 🍽️ Restaurant Order Management System

**Aplikasi Manajemen Pemesanan Restoran Berbasis Web Menggunakan PHP Native, MySQL, RESTful API, dan Docker**

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Enabled-2496ED?logo=docker&logoColor=white)
![API](https://img.shields.io/badge/API-RESTful-green)
![License](https://img.shields.io/badge/Project-Academic-orange)

---

## 1. Deskripsi Proyek

Restaurant Order Management System merupakan aplikasi berbasis web yang dikembangkan untuk membantu proses pengelolaan operasional restoran secara terkomputerisasi.

Aplikasi ini dirancang untuk mempermudah pengelolaan data menu, kategori, pengguna, pemesanan, pembayaran, dan laporan transaksi. Sistem menggunakan dua jenis hak akses, yaitu **Admin** dan **Cashier (Kasir)**, dengan fitur yang disesuaikan berdasarkan peran masing-masing pengguna.

Aplikasi dikembangkan menggunakan PHP Native dengan pendekatan Object-Oriented Programming (OOP), MySQL sebagai sistem manajemen basis data, serta RESTful API untuk menyediakan layanan pertukaran data dalam format JSON.

Selain itu, aplikasi telah dilengkapi dengan Docker dan Docker Compose agar lingkungan aplikasi dan database dapat dijalankan dalam container secara terintegrasi.

## 2. Tujuan Pengembangan

Tujuan pengembangan aplikasi ini adalah:

1. Membangun sistem pengelolaan restoran berbasis web.
2. Mempermudah pengelolaan kategori dan data menu restoran.
3. Membantu proses pencatatan pesanan dan pembayaran.
4. Menyediakan pengelolaan pengguna berdasarkan hak akses.
5. Menyediakan laporan transaksi untuk kebutuhan administrasi.
6. Menerapkan konsep dasar pemrograman dan Object-Oriented Programming.
7. Mengimplementasikan RESTful API dengan format JSON.
8. Menerapkan containerization menggunakan Docker.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native 8.3 | Backend aplikasi |
| MySQL 8.4 | Sistem manajemen basis data |
| HTML5 | Struktur halaman web |
| CSS3 | Tampilan aplikasi |
| JavaScript | Interaksi pada halaman |
| Bootstrap | Framework antarmuka |
| PDO | Koneksi dan pengelolaan database |
| Composer | Manajemen dependensi PHP |
| RESTful API | Komunikasi dan pertukaran data |
| JSON | Format request dan response API |
| Docker | Menjalankan aplikasi dalam container |
| Docker Compose | Mengelola beberapa service |
| Apache | Web server |
| PhpSpreadsheet | Pembuatan laporan Excel |
| Dompdf | Pembuatan laporan PDF |

## 4. Fitur Aplikasi

### 4.1 Autentikasi dan Hak Akses

- Login pengguna.
- Verifikasi password menggunakan mekanisme password hashing.
- Pengelolaan session.
- Pembagian hak akses Admin dan Cashier.
- Dashboard berdasarkan role pengguna.

### 4.2 Dashboard

- Menampilkan halaman utama setelah login.
- Menampilkan informasi sesuai hak akses pengguna.
- Menyediakan navigasi menuju fitur aplikasi.

### 4.3 Manajemen Kategori

- Menambahkan kategori menu.
- Melihat daftar kategori.
- Mengubah data kategori.
- Menghapus kategori.

### 4.4 Manajemen Menu

- Menambahkan menu makanan atau minuman.
- Melihat daftar menu.
- Mengubah informasi menu.
- Menghapus menu.
- Mengelola harga dan stok menu.
- Menghubungkan menu dengan kategori.

### 4.5 Manajemen Pengguna

- Menambahkan pengguna.
- Melihat data pengguna.
- Mengubah informasi pengguna.
- Menghapus pengguna.
- Mengatur role pengguna.

### 4.6 Manajemen Pesanan

- Membuat pesanan pelanggan.
- Menambahkan detail item pesanan.
- Menghitung total transaksi.
- Menyimpan data pesanan.
- Mengelola informasi pesanan.

### 4.7 Manajemen Pembayaran

- Mencatat pembayaran pesanan.
- Mendukung metode pembayaran tunai, transfer, dan QRIS.
- Memvalidasi jumlah pembayaran.
- Menghubungkan pembayaran dengan transaksi pesanan.

### 4.8 Laporan

- Menampilkan laporan transaksi.
- Melakukan penyaringan laporan berdasarkan tanggal.
- Mengekspor laporan ke format Excel.
- Mengekspor laporan ke format PDF.

## 5. Hak Akses Pengguna

Aplikasi memiliki dua jenis pengguna:

| Role | Deskripsi |
|---|---|
| Admin | Mengelola data utama aplikasi, pengguna, menu, kategori, serta laporan |
| Cashier | Melakukan aktivitas operasional kasir seperti melihat menu, mengelola pesanan, dan pembayaran |

Setiap pengguna mendapatkan akses sesuai dengan role yang dimiliki.

## 6. Struktur Folder Proyek

Struktur utama proyek:

```text
restaurant-order-management/
│
├── app/
│   ├── config/
│   │   └── Database.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── Admin.php
│   │   └── Cashier.php
│   │
│   └── services/
│       └── AuthService.php
│
├── menus/
├── orders/
├── payments/
├── reports/
├── api/
│   └── menus.php
│
├── dashboard.php
├── login.php
├── index.php
│
├── restaurant_db.sql
├── composer.json
├── composer.lock
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── .gitignore
└── README.md
```

*Catatan: Struktur di atas merupakan struktur utama yang telah diidentifikasi. File tambahan dapat tersedia di dalam folder masing-masing.*

## 7. Perancangan Basis Data

Aplikasi menggunakan database bernama:

`restaurant_db`

Tabel utama yang digunakan:

| Tabel | Fungsi |
|---|---|
| users | Menyimpan data pengguna dan role |
| categories | Menyimpan kategori menu |
| menus | Menyimpan data menu, harga, dan stok |
| orders | Menyimpan transaksi pemesanan |
| order_details | Menyimpan rincian item pesanan |
| payments | Menyimpan data pembayaran |

### 7.1 Relasi Database

Gambaran relasi utama:

- Satu kategori dapat memiliki banyak menu.
- Satu pesanan dapat memiliki banyak detail pesanan.
- Setiap detail pesanan berhubungan dengan satu menu.
- Data pesanan terhubung dengan pengguna yang melakukan transaksi.
- Data pembayaran berhubungan dengan pesanan.

Relasi tersebut digunakan untuk menjaga keterhubungan data antar tabel melalui Primary Key dan Foreign Key.

### 7.2 Pengelolaan Database

Database menggunakan MySQL dan dapat diinisialisasi melalui file:

`restaurant_db.sql`

File tersebut berisi struktur dan data awal database yang digunakan oleh aplikasi.

## 8. Penerapan Konsep Pemrograman

### 8.1 Variabel dan Tipe Data

Variabel digunakan untuk menyimpan informasi seperti nama pengguna, harga menu, stok, jumlah pesanan, dan total pembayaran.

Tipe data yang digunakan menyesuaikan kebutuhan informasi, seperti string, integer, float, boolean, dan array.

### 8.2 Operator

Operator digunakan untuk melakukan operasi perhitungan, perbandingan, dan logika.

Contoh penerapan:
- Menghitung total harga pesanan.
- Membandingkan jumlah pembayaran dengan total transaksi.
- Memeriksa ketersediaan stok.

### 8.3 Percabangan

Percabangan menggunakan kondisi seperti `if`, `else`, dan `switch` untuk menentukan proses berdasarkan kondisi tertentu.

Contohnya:
- Memeriksa role Admin atau Cashier.
- Memvalidasi data yang dimasukkan.
- Memeriksa status pembayaran.

### 8.4 Perulangan

Perulangan digunakan untuk menampilkan data menu, daftar pesanan, kategori, dan laporan transaksi.

### 8.5 Function dan Method

Function dan method digunakan untuk memisahkan proses program menjadi bagian yang lebih terstruktur dan dapat digunakan kembali.

### 8.6 Array

Array digunakan untuk menyimpan dan mengolah kumpulan data, misalnya hasil query database dan detail pesanan.

## 9. Penerapan Object-Oriented Programming (OOP)

Aplikasi menerapkan beberapa konsep OOP berikut:

### 9.1 Encapsulation

Encapsulation diterapkan dengan menggunakan atribut `private` pada class User serta menyediakan method public untuk mengakses informasi yang diperlukan.

### 9.2 Inheritance

Inheritance diterapkan melalui class Admin dan Cashier yang mewarisi class User.

```php
class Admin extends User
{
    // Implementasi fitur Admin
}

class Cashier extends User
{
    // Implementasi fitur Cashier
}
```

### 9.3 Abstraction

Abstraction diterapkan menggunakan abstract class User dan abstract method `getDashboardFeatures()`.

Class turunan harus menyediakan implementasi method tersebut sesuai kebutuhan masing-masing role.

### 9.4 Struktur OOP

```text
User (Abstract Class)
│
├── Admin
│
└── Cashier
```

Pendekatan ini membantu membuat kode lebih terstruktur, mudah dikembangkan, dan memisahkan tanggung jawab setiap class.

## 10. RESTful API

Aplikasi menyediakan RESTful API untuk mengelola data menu.

**Endpoint:**

```text
http://localhost:8080/api/menus.php
```

### 10.1 HTTP Method

| Method | Fungsi |
|---|---|
| GET | Mengambil data menu |
| POST | Menambahkan data menu |
| PUT | Memperbarui data menu |
| DELETE | Menghapus data menu |

### 10.2 Format Data

API menggunakan format JSON untuk pertukaran data.

Contoh response JSON:

```json
{
    "success": true,
    "message": "Data berhasil diambil",
    "data": []
}
```

Contoh tersebut menggambarkan format response; isi aktual mengikuti hasil pemanggilan API.

### 10.3 Penanganan HTTP Status Code

| Status Code | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Request tidak valid |
| 404 | Data tidak ditemukan |
| 405 | HTTP method tidak diizinkan |
| 409 | Terjadi konflik data |
| 415 | Content-Type tidak didukung |
| 500 | Terjadi kesalahan pada server |

### 10.4 Error Handling

Penanganan kesalahan diterapkan menggunakan `try-catch` agar kesalahan proses dapat ditangani dengan baik.

Implementasi ini membantu:
- Menangani kesalahan saat proses database.
- Memberikan informasi error dalam format JSON.
- Menggunakan HTTP status code sesuai jenis kesalahan.
- Menghindari aplikasi berhenti tanpa penanganan kesalahan.

## 11. Docker dan Docker Compose

Aplikasi menggunakan Docker untuk menjalankan lingkungan aplikasi dan database secara terpisah dalam container.

### 11.1 Dockerfile

Dockerfile digunakan untuk membangun image aplikasi berdasarkan image PHP 8.3 Apache.

Konfigurasi mencakup:
- PHP 8.3.
- Apache Web Server.
- Ekstensi PDO dan PDO MySQL.
- Ekstensi PHP yang dibutuhkan aplikasi.
- Composer.
- Konfigurasi Apache mod_rewrite.
- Instalasi dependensi aplikasi.

### 11.2 Docker Compose

Docker Compose digunakan untuk mengelola dua service utama:

| Service | Fungsi |
|---|---|
| web | Menjalankan aplikasi PHP dan Apache |
| db | Menjalankan database MySQL |

Kedua service dihubungkan melalui jaringan internal Docker.

Database menggunakan named volume `db_data` agar data database tetap tersimpan ketika container dihentikan atau dibuat ulang.

### 11.3 Port yang Digunakan

| Komponen | Port |
|---|---|
| Aplikasi Web | 8080 |
| MySQL | 3307 (host) |
| MySQL | 3306 (container) |

## 12. Instalasi dan Menjalankan Aplikasi

### 12.1 Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.3 atau versi yang sesuai.
- MySQL.
- Apache atau Laragon.
- Composer.
- Docker Desktop.
- Git.

### 12.2 Menjalankan Menggunakan Laragon

1. Clone repository:

```bash
git clone https://github.com/sigit101005/restaurant-order-management.git
```

2. Masuk ke folder proyek:

```bash
cd restaurant-order-management
```

3. Jalankan Laragon dan aktifkan Apache serta MySQL.

4. Buat database dengan nama:

```sql
CREATE DATABASE restaurant_db;
```

5. Import file `restaurant_db.sql` melalui phpMyAdmin atau MySQL.

6. Pastikan konfigurasi koneksi database pada `app/config/Database.php` sesuai dengan lingkungan lokal.

7. Akses aplikasi melalui:

```text
http://localhost/restaurant-order-management
```

### 12.3 Menjalankan Menggunakan Docker

1. Pastikan Docker Desktop sudah berjalan.

2. Clone repository:

```bash
git clone https://github.com/sigit101005/restaurant-order-management.git
```

3. Masuk ke folder proyek:

```bash
cd restaurant-order-management
```

4. Bangun image dan jalankan container:

```bash
docker compose up -d --build
```

5. Periksa status container:

```bash
docker compose ps
```

6. Akses aplikasi:

```text
http://localhost:8080
```

7. Akses API:

```text
http://localhost:8080/api/menus.php
```

### 12.4 Menghentikan Container

Untuk menghentikan service:

```bash
docker compose down
```

Untuk menghentikan container sekaligus menghapus volume database:

```bash
docker compose down -v
```

**Perhatian:** Perintah `docker compose down -v` akan menghapus volume database Docker sehingga data di dalam volume tersebut hilang.

## 13. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan aplikasi dan komponen pendukung berjalan sesuai fungsinya.

| Pengujian | Hasil |
|---|---|
| Docker image build | Berhasil |
| Docker container run | Berhasil |
| Container aplikasi | Berjalan |
| Container database | Berjalan dan healthy |
| Halaman login melalui Docker | Berjalan normal |
| REST API menu melalui Docker | Berjalan normal |
| GET API | Pernah diuji |
| POST API | Pernah diuji |
| PUT API | Pernah diuji |
| DELETE API | Pernah diuji |

Pengujian Docker dilakukan dengan membangun image menggunakan `docker build`, menjalankan container menggunakan `docker run`, serta memeriksa service menggunakan `docker ps`.

## 14. Git dan GitHub

Proyek menggunakan Git sebagai version control untuk mencatat perkembangan pengembangan aplikasi.

Repository GitHub:

**https://github.com/sigit101005/restaurant-order-management**

Repository bersifat publik agar source code dapat diakses dan diperiksa.

Pengembangan dilakukan melalui beberapa commit bertahap, mulai dari struktur awal proyek, implementasi OOP, modul aplikasi, RESTful API, hingga konfigurasi Docker.

## 15. Pengembangan Selanjutnya

Beberapa pengembangan yang dapat dilakukan pada masa mendatang:

1. Menambahkan autentikasi API menggunakan token.
2. Menambahkan dokumentasi API menggunakan OpenAPI atau Swagger.
3. Menambahkan pengujian otomatis.
4. Mengembangkan fitur dashboard statistik.
5. Menambahkan fitur pencetakan struk transaksi.
6. Meningkatkan keamanan dan validasi aplikasi.
7. Mengembangkan sistem notifikasi pesanan.

## 16. Identitas Proyek

| Keterangan | Informasi |
|---|---|
| Nama Proyek | Restaurant Order Management System |
| Jenis Proyek | Aplikasi Manajemen Pemesanan Restoran |
| Bahasa Pemrograman | PHP Native |
| Database | MySQL |
| Arsitektur API | RESTful API |
| Containerization | Docker |
| Repository | https://github.com/sigit101005/restaurant-order-management |

---

**Restaurant Order Management System**  
*Academic Project — Programming, RESTful API, and Docker*

**Akun dan Password**
admin=admin123
cashier=cashier123
