# Quiz PBWL - Sistem Informasi Pemesanan Ayam

Sistem informasi pemesanan ayam menggunakan Framework Laravel dan Laravel Fortify
(halaman login). Fitur: tampil, input, edit, dan hapus data pelanggan, jenis ayam,
dan pesanan. Total harga pesanan dihitung otomatis (berat x harga per kg).

## Menjalankan project

1. Letakkan folder ini di `C:\xampp\htdocs\pemesananayam`.
2. Jalankan Apache dan MySQL pada XAMPP.
3. Buka phpMyAdmin, tab SQL, lalu eksekusi isi file `database/dbpemesananayam.sql`
   (atau Import file tersebut).
4. Sesuaikan koneksi database pada `.env` bila perlu.
5. Buka `http://localhost/pemesananayam/public`.

## Akun awal

- Username: `admin`
- Password: `admin`

## Route utama

- `/` - halaman guest.
- `/login` - halaman login Fortify.
- `/dashboard` - dashboard setelah login.
- `/pelanggan` - CRUD pelanggan.
- `/layanan` - CRUD jenis ayam.
- `/transaksi` - CRUD pesanan.
