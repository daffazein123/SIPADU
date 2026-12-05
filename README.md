# SIPADU — Sistem Pengarsipan Dokumen Perencanaan

SIPADU (*Sistem Pengarsipan Dokumen Perencanaan*) merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan, penyimpanan, pencarian, dan pelaporan arsip dokumen pada Bagian Perencanaan Dinas Kependudukan dan Pencatatan Sipil Kabupaten Subang.

Aplikasi ini dikembangkan sebagai proyek magang dengan tujuan mendukung pengelolaan arsip dokumen perencanaan agar lebih terstruktur dan mudah dikelola.

## ✨ Fitur Utama

- **Login** — Autentikasi pengguna untuk mengakses sistem.
- **Dashboard** — Menampilkan ringkasan informasi dokumen dan kategori.
- **Arsip Dokumen** — Mengelola dokumen, termasuk menambah, melihat, mengubah, menghapus, mencari, memfilter, dan mengunduh dokumen.
- **Upload Dokumen** — Mendukung berkas PDF, Excel, dan Word.
- **Kategori Dokumen** — Mengelola kategori pengarsipan.
- **Laporan Dokumen** — Menampilkan rekapitulasi serta menyediakan ekspor laporan ke PDF dan Excel, termasuk fitur cetak.
- **Log Aktivitas** — Mencatat aktivitas pengguna seperti penambahan, perubahan, penghapusan, dan pengunduhan dokumen.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.4 | Bahasa pemrograman backend |
| Laravel 13 | Framework aplikasi |
| MySQL | Database |
| Bootstrap 5 | Framework CSS |
| AdminLTE | Template dashboard |
| JavaScript | Interaksi antarmuka |
| Chart.js | Visualisasi data |
| Vite | Pengelolaan aset frontend |
| DomPDF | Ekspor laporan PDF |
| Laravel Excel | Ekspor laporan Excel |

## 📋 Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.4
- Composer
- Node.js dan npm
- MySQL
- Git

Laragon dapat digunakan sebagai lingkungan pengembangan lokal pada Windows.

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/daffazein123/SIPADU.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd SIPADU
```

### 3. Install Dependency

Install dependency PHP:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Konfigurasi Database

Buat database MySQL dengan nama:

```text
sipadu_db
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipadu_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL lokal masing-masing.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat tabel database dan mengisi kategori dokumen awal.

### 8. Buat Storage Link

```bash
php artisan storage:link
```

### 9. Build Frontend Assets

```bash
npm run build
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

**Catatan autentikasi:** Repository tidak menyediakan akun login default. Akun pengguna perlu disiapkan sesuai mekanisme autentikasi aplikasi dan lingkungan instalasi masing-masing.

## 📁 Struktur Proyek

```text
SIPADU/
├── app/
│   ├── Exports/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
│   ├── images/
│   └── vendor/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
└── README.md
```

## 🔐 Keamanan dan Pengelolaan Data

- File konfigurasi environment (`.env`) tidak disertakan dalam repository.
- Dokumen internal dan data operasional tidak disertakan dalam repository.
- File dokumen yang diunggah dikelola melalui Laravel Storage.
- Setiap pengguna harus mengatur konfigurasi environment masing-masing.
- Jangan mengunggah password, token, kredensial, atau informasi sensitif ke repository publik.

## 🎯 Tujuan Pengembangan

SIPADU dikembangkan untuk mendukung pengelolaan arsip dokumen perencanaan melalui sistem yang menyediakan pengarsipan terstruktur, pencarian dokumen, rekapitulasi laporan, serta pencatatan aktivitas pengguna.

## 👨‍💻 Pengembang

Dikembangkan sebagai proyek magang mahasiswa Program Studi Sistem Informasi, Universitas Subang.
## Screenshot Aplikasi

### 1. Login
![Login](docs/screenshots/Login.png)

### 2. Dashboard
![Dashboard](docs/screenshots/Dashboard.png)

### 3. Arsip Dokumen
![Arsip](docs/screenshots/Arsip.png)

### 4. Kategori Dokumen
![Kategori](docs/screenshots/Kategori.png)

### 5. Laporan
![Laporan](docs/screenshots/Laporan.png)

### 6. Log Aktivitas
![Aktivitas](docs/screenshots/Aktivitas.png)

---

**SIPADU — Sistem Pengarsipan Dokumen Perencanaan**

