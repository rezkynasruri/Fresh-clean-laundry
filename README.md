# Fresh Clean Laundry

**Sistem Informasi Manajemen Laundry Berbasis Web**

Fresh Clean Laundry merupakan aplikasi berbasis web yang dikembangkan sebagai proyek akhir tugas sekolah semester ganjil. Aplikasi ini dirancang untuk membantu pengelolaan operasional usaha laundry, mulai dari manajemen pelanggan, layanan, transaksi, pembayaran, hingga pemantauan proses laundry.

Project ini dibangun menggunakan Laravel dengan database MySQL dan Bootstrap 5 sebagai pendukung antarmuka.

## Tujuan Project

Membangun sistem informasi laundry yang dapat membantu pengelolaan operasional usaha secara lebih terstruktur, mempermudah pencatatan transaksi, serta menyediakan informasi yang dibutuhkan oleh admin dan pelanggan.

## Fitur Aplikasi

### 1. Manajemen Admin
- Dashboard admin.
- Manajemen data pelanggan.
- Manajemen data layanan.
- Manajemen pengguna.
- Manajemen transaksi.
- Pengelolaan pembayaran.
- Pemantauan proses laundry.
- Laporan data pelanggan.
- Laporan data layanan.
- Laporan data transaksi.
- Laporan pembayaran.
- Laporan proses laundry.
- Fitur cetak laporan.

### 2. Manajemen Akun
- Login admin dan pelanggan.
- Pembagian hak akses berdasarkan role.
- Pendaftaran akun pelanggan secara mandiri.
- Pembuatan akun pelanggan oleh admin.

### 3. Antarmuka
- Sidebar navigasi admin.
- Dashboard admin dan pelanggan.
- Layout halaman yang konsisten.
- Tampilan responsif.
- Komponen antarmuka menggunakan Bootstrap 5.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend |
| Laravel | Framework aplikasi |
| MySQL | Sistem manajemen database |
| Bootstrap 5 | Framework CSS |
| HTML | Struktur halaman |
| CSS | Pengaturan tampilan |
| JavaScript | Interaksi antarmuka |
| Git & GitHub | Version control |

## Persyaratan Sistem

- PHP yang kompatibel dengan versi Laravel project.
- Composer.
- MySQL.
- Web browser.
- Git.

Disarankan menggunakan Laragon sebagai lingkungan pengembangan lokal di Windows.

## Instalasi dan Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/rezkynasruri/Fresh-clean-laundry.git
```

### 2. Masuk ke Direktori Project

```bash
cd Fresh-clean-laundry
```

### 3. Install Dependency

```bash
composer install
```

### 4. Salin File Konfigurasi

```bash
copy .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Buat Database

Buat database MySQL dengan nama:

```text
db_fresh_clean_laundry
```

### 7. Konfigurasi Database

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_DATABASE=db_fresh_clean_laundry
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password berdasarkan konfigurasi MySQL masing-masing.

### 8. Import Database

Import struktur dan data database menggunakan file SQL yang tersedia di dalam project.

### 9. Jalankan Server Laravel

```bash
php artisan serve
```

### 10. Buka Aplikasi

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Tahapan Pengembangan

Project ini dikembangkan melalui beberapa tahapan:

- **F1:** Analisis permasalahan.
- **F2:** Analisis kebutuhan sistem.
- **F3:** Konsep pengembangan sistem.
- **F4:** Perancangan antarmuka dan sistem.
- **F5:** Implementasi aplikasi.

## Pengembang

**Rezky Nasruri**

- GitHub: [rezkynasruri](https://github.com/rezkynasruri)
- Repository: [Fresh Clean Laundry](https://github.com/rezkynasruri/Fresh-clean-laundry)

## Status Project

**Project Akhir Tugas Sekolah Semester Ganjil**

Project saat ini berada pada tahap implementasi, pengujian, dan penyempurnaan fitur aplikasi.

---

Project ini dikembangkan sebagai bagian dari pembelajaran dan penerapan kompetensi Rekayasa Perangkat Lunak (RPL).