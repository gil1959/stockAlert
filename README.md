# Anggota Kelompok

1. Tasya Triani (G1A024019)
2. M Nathan Algibran (G1A024057)
3. Ragil Kurniawan (G1A024063)

# StokAlert: Sistem Informasi Inventaris UMKM dengan Pemantauan Persediaan dan Peringatan Stok Minimum Berbasis Web

## Tentang Aplikasi

StokAlert adalah aplikasi web yang dirancang untuk membantu pemilik UMKM dan staf dalam memantau persediaan barang secara terstruktur. Setiap perubahan jumlah stok hanya terjadi melalui pencatatan transaksi barang masuk dan barang keluar, bukan melalui pengeditan angka stok secara manual, sehingga jumlah persediaan dan riwayat mutasi selalu sinkron serta mudah diaudit. Sistem juga mengevaluasi stok terhadap batas minimum secara otomatis agar pemilik usaha segera mengetahui barang yang perlu diisi ulang.

## Fitur Utama

1. **Autentikasi dan Pembatasan Peran**
   * Login dan logout menggunakan sesi Laravel dengan password terenkripsi.
   * Peran **Pemilik** memiliki akses penuh untuk mengelola data barang, kategori, dan akun pengguna.
   * Peran **Staf** dapat melihat dashboard, memantau daftar barang dan stok menipis, mencatat transaksi masuk dan keluar, serta melihat riwayat transaksi.
2. **Pengelolaan Data Barang dan Kategori**
   * Tambah, ubah, cari, filter kategori, dan arsipkan barang (soft delete agar riwayat transaksi lama tetap utuh).
   * Kode SKU bersifat unik untuk setiap barang dan angka stok berjalan terkunci pada halaman ubah data barang.
   * Pengelolaan kategori barang khusus untuk akun Pemilik.
3. **Pencatatan Transaksi Masuk dan Keluar Secara Atomik**
   * Pencatatan barang masuk menambah stok berjalan secara otomatis.
   * Pencatatan barang keluar memvalidasi agar jumlah keluar lebih dari nol dan tidak melebihi stok yang tersedia.
   * Seluruh pembaruan stok dan penyimpanan transaksi dijalankan di dalam database transaction untuk menjaga konsistensi data.
4. **Peringatan Stok Minimum Otomatis**
   * Sistem menandai barang apabila jumlah stok saat ini kurang dari atau sama dengan batas minimum (`current_stock <= min_stock`).
   * Ringkasan peringatan tampil langsung pada halaman Dashboard, badge menu navigasi, halaman khusus Stok Menipis, serta notifikasi sesaat setelah transaksi dilakukan.
5. **Riwayat Transaksi Permanen (Read Only)**
   * Menampilkan catatan stok sebelum, jumlah mutasi, stok sesudah, petugas pencatat, dan waktu transaksi.
   * Mendukung filter berdasarkan barang, jenis transaksi (masuk atau keluar), serta rentang tanggal.
6. **Mode Terang dan Mode Gelap**
   * Tersedia pengalih tampilan Mode Terang dan Mode Gelap yang tersimpan otomatis pada browser pengguna.

## Teknologi yang Digunakan

1. PHP 8.4 dan Framework Laravel (arsitektur MVC dengan Blade server side rendering)
2. Database MySQL (InnoDB)
3. Tailwind CSS v4 dan Vite untuk kompilasi aset frontend

## Cara Menjalankan Aplikasi

### Prasyarat

1. PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `gd`, dan `zip`
2. Composer
3. Node.js dan npm
4. Server database MySQL

### Langkah Instalasi

1. Clone repositori ini lalu masuk ke folder proyek:
   ```bash
   git clone https://github.com/gil1959/stockAlert.git
   cd stockAlert
   ```

2. Instal dependency PHP dan aset JavaScript:
   ```bash
   composer install
   npm install
   ```

3. Salin file konfigurasi environment dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat database MySQL bernama `stokalert`, lalu sesuaikan pengaturan koneksi pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stokalert
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi tabel dan seeder data awal:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. Bangun aset frontend dan jalankan server lokal Laravel:
   ```bash
   npm run build
   php artisan serve
   ```

7. Buka browser dan akses alamat `http://127.0.0.1:8000`.

### Akun Demo Bawaan

1. **Pemilik:** `owner@stokalert.test` dengan password `password123`
2. **Staf:** `staff@stokalert.test` dengan password `password123`

### Menjalankan Pengujian

Pastikan database pengujian `stokalert_test` tersedia di MySQL sesuai konfigurasi `phpunit.xml`, lalu jalankan:
```bash
php artisan test
```
