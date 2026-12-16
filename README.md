# Restoran Nusantara

Sistem informasi manajemen restoran sederhana menggunakan PHP Native, PDO, MySQL/MariaDB, HTML, CSS, Bootstrap 5, dan JavaScript.

## Persyaratan

- XAMPP dengan Apache, PHP 8.0+ (PDO MySQL), dan MySQL/MariaDB.
- Browser web.
- Koneksi internet agar Bootstrap 5 dari CDN dapat dimuat.

## Instalasi di Windows / XAMPP

1. Salin folder `restoran_nusantara` ke `C:\xampp\htdocs\restoran_nusantara`.
2. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, pilih `database\restoran_nusantara.sql`, lalu jalankan impor. File SQL membuat database `restoran_nusantara` beserta tabel dan data contoh.
   - Impor akan membuat ulang tabel dengan nama yang sama. Data lama di tabel tersebut akan dihapus.
5. Periksa `config\database.php`. Pengaturan awal menggunakan host `localhost`, user `root`, password kosong, dan database `restoran_nusantara`.
6. Buka `http://localhost/restoran_nusantara/`.

## Akun login awal

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@restoran.test` | `password` |
| Staf | `staf@restoran.test` | `password` |
| Dwi | `dwi` (atau `dwi@restoran.test`) | `123` |

Password contoh sengaja sederhana untuk demonstrasi. Ganti password akun sebelum digunakan untuk data nyata.

## Alur penggunaan

1. Tambahkan atau periksa kategori dan menu.
2. Tambahkan pelanggan bila diperlukan.
3. Buka **Buat Pesanan**, pilih menu dan jumlah.
4. Pada keranjang, ubah jumlah/hapus item bila perlu dan isi diskon. Pajak dihitung 10% dari subtotal; total = subtotal + pajak - diskon.
5. Simpan transaksi, kemudian pilih metode pembayaran dan masukkan jumlah bayar (minimal sebesar total). Kembalian dihitung otomatis.
6. Cetak struk dari halaman pembayaran/transaksi. Status pesanan dapat dikelola di **Status Pesanan**.
7. Gunakan **Laporan Penjualan** untuk memfilter transaksi berdasarkan tanggal. Total penjualan hanya menghitung pembayaran yang lunas.

## Catatan

- Semua operasi tulis menggunakan prepared statement dan token CSRF.
- Gambar menu menerima URL atau path gambar yang dapat diakses browser; gambar lokal opsional dapat diletakkan di `assets\img`. Pengunggahan file melalui form tidak disediakan.
- Untuk menambah akun pengguna lainnya, masukkan data ke tabel `users` dengan password hasil `password_hash()` dan role `admin` atau `staf`.
