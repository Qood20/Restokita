# Restokita

Aplikasi pemesanan restoran dengan peran Admin, Kasir, dan Dapur. Admin dapat mengelola meja beserta QR otomatis, menu, serta resep maksimal empat bahan per porsi. Biaya bahan pesanan disimpan sebagai snapshot agar perubahan resep tidak mengubah riwayat. Dibangun dengan Laravel 13 dan PHP 8.3.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm

Setup lokal menggunakan SQLite secara default. Setiap developer memiliki database lokal sendiri.

## Menjalankan di Windows / Laragon

```powershell
git clone https://github.com/Qood20/Restokita.git
cd Restokita
composer run setup
php artisan serve
```

Perintah `composer run setup` akan memasang dependency, membuat `.env` dan app key, membuat database SQLite, menjalankan migration dan seeder, serta membangun aset frontend.

## Akun demo lokal

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@restokita.test` | `password` |
| Kasir | `kasir@restokita.test` | `password` |
| Dapur | `dapur@restokita.test` | `password` |

Akun ini hanya untuk pengembangan lokal. Seeder mengatur ulang kata sandi akun demo menjadi `password` setiap kali dijalankan. Ganti kata sandi dan jangan gunakan akun demo ini pada aplikasi yang dapat diakses publik.

Setelah login sebagai Admin, buka panel Admin untuk menambah meja/QR dan mengelola menu. Menu demo yang sudah tersedia belum memiliki takaran dan biaya resep; isi resepnya melalui panel Admin agar biaya pesanan bisa dihitung. Pesanan yang dibuat sebelum resep menu dilengkapi akan menampilkan biaya bahan sebagai belum dihitung.

## Database dan kolaborasi

- Jangan commit `.env` atau file database lokal. `.env.example` adalah template konfigurasi; setiap developer membuat `.env` sendiri.
- Struktur database dibagikan lewat migration di `database/migrations`; data awal/demo dibuat oleh `database/seeders/DatabaseSeeder.php`.
- Jika memakai MySQL, buat database lokal masing-masing, sesuaikan `.env`, lalu jalankan `php artisan migrate --seed`.
- Jangan menjalankan seeder demo pada database produksi.
