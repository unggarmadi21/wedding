# Installation

## Setup this repository first

Usage

```bash
git clone https://github.com/unggarmadi21/wedding
cd wedding
```

## Setup Laravel Packages and Migrations

### Make sure you do this before setup on bash

-   PHP version is on version 8
-   .env File is available or exists
-   Change database config on .env file
-   Composer installed

### Bash Usage

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install && npm run dev
php artisan migrate:fresh --seed
php artisan serve
php artisan storage:link
```
### On Dokcker

Berikut adalah langkah-langkah untuk menyiapkan dan menjalankan proyek Laravel yang sudah ada dengan Docker/Sail.

## 🛠️ Langkah-Langkah Menjalankan Proyek Laravel dengan Docker (Sail)

Pastikan Anda sudah menginstal **Docker Desktop** (atau Docker Engine & Compose) sebelum memulai.

### Langkah 1: Pindah ke Direktori Proyek

Akses folder proyek Laravel yang baru saja Anda *clone* di terminal Anda:

```bash
cd nama-folder-proyek-laravel
```

-----

### Langkah 2: Mengatur File Environment (`.env`)

Proyek yang di-*clone* biasanya tidak menyertakan file `.env` karena berisi kredensial sensitif.

1.  **Duplikat File:** Buat salinan dari file contoh (`.env.example`) menjadi file `.env`.

    ```bash
    cp .env.example .env
    ```

2.  **Konfigurasi Database:** Buka file `.env` yang baru dan pastikan konfigurasi database sudah sesuai dengan Sailor. Secara *default*, Sail akan menggunakan koneksi berikut:

    ```env
    # Pastikan DB_HOST adalah 'mysql' (nama layanan di docker-compose.yml)
    DB_CONNECTION=mysql
    DB_HOST=mysql
    DB_PORT=3306
    DB_DATABASE=laravel
    DB_USERNAME=sail
    DB_PASSWORD=password
    ```

-----

### Langkah 3: Menjalankan Kontainer Docker (Sail)

Jalankan perintah berikut untuk mengunduh *image* yang dibutuhkan, membuat (build) kontainer, dan menjalankannya di latar belakang (*detached mode*):

```bash
./vendor/bin/sail up -d
```

  * Jika Anda telah membuat *alias* `sail` sebelumnya, Anda cukup menggunakan `sail up -d`.
  * **Penting:** Perintah ini akan membutuhkan waktu di awal karena harus mengunduh *image* PHP, MySQL, dan Nginx.

-----

### Langkah 4: Instalasi Dependensi PHP (Composer)

Karena Anda baru saja meng-*clone* proyek, folder `vendor` yang berisi semua dependensi PHP (yang diatur oleh Composer) kemungkinan besar belum ada. Anda harus menginstalnya **di dalam kontainer** agar sesuai dengan lingkungan PHP/Docker:

```bash
sail composer install
```

  * Perintah ini akan membaca `composer.json` dan menginstal semua paket ke dalam folder `vendor` di lingkungan kontainer.

-----

### Langkah 5: Generate Application Key

Setiap aplikasi Laravel membutuhkan kunci enkripsi unik (`APP_KEY`) yang tersimpan di file `.env`. Anda harus membuatnya:

```bash
sail artisan key:generate
```

-----

### Langkah 6: Migrasi Database

Jalankan migrasi untuk membuat tabel-tabel database yang diperlukan. Pastikan layanan `mysql` di Docker sudah berjalan.

```bash
sail artisan migrate
```

  * Jika Anda memiliki *seeders* untuk data awal, Anda dapat menambahkannya: `sail artisan db:seed`.

-----

### Langkah 7: Akses Aplikasi

Aplikasi Anda sekarang sudah siap diakses. Buka *browser* dan kunjungi:

  * **http://localhost**

Proyek Laravel Anda sekarang berjalan di dalam lingkungan Docker yang terisolasi dan konsisten\!

**Tip:** Untuk melihat semua kontainer yang berjalan, Anda bisa menggunakan perintah `docker ps` atau `sail ps`.
