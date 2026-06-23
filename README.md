# Project Kasir / Transaksi (Laravel + Vue Inertia)

Proyek ini adalah aplikasi web berbasis **Laravel 11+** dan **Vue.js 3** menggunakan **Inertia.js**. Proyek ini secara default menggunakan **SQLite** sebagai databasenya, sehingga instalasinya sangat mudah dan tidak memerlukan setup server database tambahan.

## 📋 Persyaratan Sistem

Sebelum memulai, pastikan komputer Anda telah terinstal:
- [PHP](https://www.php.net/downloads) (Minimal versi 8.3)
- [Composer](https://getcomposer.org/download/)
- [Node.js & NPM](https://nodejs.org/) (Disarankan versi LTS terbaru)

---

## 🚀 Panduan Instalasi (Otomatis)

Proyek ini sudah dilengkapi dengan script instalasi otomatis. Ikuti langkah berikut:

1. **Clone atau Ekstrak Project**
   Buka terminal/CMD dan arahkan ke folder proyek ini.

2. **Jalankan Script Setup**
   Ketik perintah berikut di terminal:
   ```bash
   composer setup
   ```
   *Perintah ini secara otomatis akan:*
   - Mengunduh library PHP (`composer install`).
   - Membuat file `.env` dari `.env.example`.
   - Men-generate Application Key (`php artisan key:generate`).
   - Membuat database SQLite dan menjalankan migrasi tabel (`php artisan migrate`).
   - Mengunduh library Node.js (`npm install`).
   - Mem-build aset frontend (Vue) untuk produksi (`npm run build`).

3. **Jalankan Server Lokal**
   Setelah proses setup selesai, Anda bisa menjalankan server menggunakan perintah bawaan:
   ```bash
   composer dev
   ```
   *(Perintah ini akan menjalankan `php artisan serve` dan `npm run dev` secara bersamaan)*

4. **Akses Aplikasi**
   Buka browser Anda dan kunjungi:
   [http://localhost:8000](http://localhost:8000)

---

## 🛠 Panduan Instalasi (Manual)

Jika perintah otomatis di atas gagal, Anda bisa melakukan instalasi langkah demi langkah secara manual:

1. **Install dependensi PHP**
   ```bash
   composer install
   ```

2. **Salin file konfigurasi environment**
   ```bash
   cp .env.example .env
   ```
   *(Pengguna Windows: `copy .env.example .env`)*

3. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

4. **Buat file database SQLite (jika belum ada)**
   - Buat sebuah file kosong bernama `database.sqlite` di dalam folder `database/`.
   - *Alternatif:* Jika Anda ingin menggunakan MySQL, ubah pengaturan `DB_CONNECTION` di dalam file `.env` menjadi `mysql` dan sesuaikan kredensialnya.

5. **Jalankan Migrasi Database**
   ```bash
   php artisan migrate
   ```

6. **Install dependensi Node.js**
   ```bash
   npm install
   ```

7. **Jalankan server**
   Buka 2 tab terminal yang berbeda:
   - **Terminal 1 (Backend Laravel):**
     ```bash
     php artisan serve
     ```
   - **Terminal 2 (Frontend Vue/Vite):**
     ```bash
     npm run dev
     ```

8. **Akses Aplikasi**
   Buka browser Anda dan kunjungi: [http://localhost:8000](http://localhost:8000)
