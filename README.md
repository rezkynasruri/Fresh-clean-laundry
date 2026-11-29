# Fresh Clean Laundry

**Sistem Informasi Manajemen Laundry Berbasis Web**

Fresh Clean Laundry merupakan aplikasi berbasis web yang dikembangkan sebagai proyek akhir tugas sekolah semester ganjil. Aplikasi ini dirancang untuk membantu pengelolaan operasional usaha laundry, mulai dari manajemen pelanggan, layanan, transaksi, pembayaran, hingga pemantauan proses laundry.

Project ini dibangun menggunakan Laravel dengan database MySQL dan Bootstrap sebagai pendukung antarmuka.

## Tujuan Project

Membangun sistem informasi laundry yang dapat membantu pengelolaan operasional usaha secara lebih terstruktur, mempermudah pencatatan transaksi, serta menyediakan informasi yang dibutuhkan oleh admin dan pelanggan.

## Fitur Aplikasi

### Manajemen Admin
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

### Manajemen Akun
- Login admin dan pelanggan.
- Pembagian hak akses berdasarkan role.
- Pendaftaran akun pelanggan secara mandiri.
- Pembuatan akun pelanggan oleh admin.

*Catatan: Fitur autentikasi dan pendaftaran akun masih dalam tahap penyempurnaan.*

### Antarmuka
- Sidebar navigasi admin.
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

1. Clone repository:

   ```bash
   git clone https://github.com/rezkynasruri/Fresh-clean-laundry.git
   ```

2. Masuk ke direktori project:

   ```bash
   cd Fresh-clean-laundry
   ```

3. Install dependency:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama:

   ```text
   db_fresh_clean_laundry
   ```

7. Sesuaikan konfigurasi database pada file `.env`.

8. Import struktur dan data database dari file SQL project.

9. Jalankan server Laravel:

   ```bash
   php artisan serve
   ```

10. Buka aplikasi melalui browser:

   ```text
   http://127.0.0.1:8000
   ```

## Tahapan Pengembangan

Project ini dikembangkan melalui beberapa tahapan:

- F1: Analisis permasalahan.
- F2: Analisis kebutuhan sistem.
- F3: Konsep pengembangan sistem.
- F4: Perancangan antarmuka dan sistem.
- F5: Implementasi aplikasi.

## Pengembang

**Rezky Nasruri**

GitHub: [rezkynasruri](https://github.com/rezkynasruri)

Repository: [Fresh Clean Laundry](https://github.com/rezkynasruri/Fresh-clean-laundry)

## Status Project

Project Akhir Tugas Sekolah Semester Ganjil.

Saat ini project berada pada tahap implementasi dan penyempurnaan fitur.

---

Project ini dikembangkan sebagai bagian dari pembelajaran dan penerapan kompetensi Rekayasa Perangkat Lunak.