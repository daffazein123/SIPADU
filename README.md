# SIPADU — Sistem Pengarsipan Dokumen Perencanaan

SIPADU (Sistem Pengarsipan Dokumen Perencanaan) merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan dan pengarsipan dokumen pada Bagian Perencanaan Dinas Kependudukan dan Pencatatan Sipil Kabupaten Subang.

## Fitur Utama

- **Login:** Autentikasi pengguna untuk mengakses sistem.
- **Dashboard:** Menampilkan ringkasan informasi dokumen dan kategori.
- **Arsip Dokumen:** Mengelola dokumen, termasuk menambah, melihat, mengubah, mencari, memfilter, dan mengunduh dokumen.
- **Kategori Dokumen:** Mengelola kategori pengarsipan.
- **Laporan Dokumen:** Menampilkan rekapitulasi serta menyediakan ekspor laporan ke PDF dan Excel.
- **Log Aktivitas:** Mencatat aktivitas pengguna seperti penambahan, perubahan, penghapusan, dan pengunduhan dokumen.

## Teknologi yang Digunakan

- Laravel 13
- PHP 8.4
- MySQL
- Bootstrap 5
- AdminLTE
- JavaScript
- Chart.js
- Dompdf
- Laravel Excel

## Persyaratan Sistem

- PHP 8.4 atau lebih baru
- Composer
- Node.js dan npm
- MySQL
- Laragon atau lingkungan server lokal lainnya

## Instalasi

1. Clone repository:

   ```bash
   git clone <URL-REPOSITORY>
   ```

2. Masuk ke direktori project:

   ```bash
   cd sipadu
   ```

3. Install dependency PHP:

   ```bash
   composer install
   ```

4. Install dependency JavaScript:

   ```bash
   npm install
   ```

5. Salin file konfigurasi:

   ```bash
   copy .env.example .env
   ```

6. Buat application key:

   ```bash
   php artisan key:generate
   ```

7. Buat database MySQL dengan nama `sipadu_db`, kemudian sesuaikan konfigurasi database pada file `.env`.

8. Jalankan migrasi dan seeder:

   ```bash
   php artisan migrate --seed
   ```

9. Buat symbolic link untuk penyimpanan file:

   ```bash
   php artisan storage:link
   ```

10. Jalankan aplikasi:

    ```bash
    npm run build
    php artisan serve
    ```

11. Buka aplikasi melalui:

    ```text
    http://127.0.0.1:8000
    ```

## Catatan

- Repository ini berisi source code aplikasi.
- Dokumen internal dan data operasional tidak disertakan dalam repository.
- Konfigurasi lingkungan lokal disimpan pada file `.env` dan tidak dipublikasikan.
- Akun pengguna perlu disiapkan sesuai kebutuhan lingkungan instalasi.

## Status Pengembangan

SIPADU dikembangkan sebagai proyek magang pada Bagian Perencanaan Dinas Kependudukan dan Pencatatan Sipil Kabupaten Subang.

---

**SIPADU — Document Management System**