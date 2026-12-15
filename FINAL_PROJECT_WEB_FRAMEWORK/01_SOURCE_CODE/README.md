# RasaKita - Food Order

Aplikasi pemesanan makanan berbasis **CodeIgniter 4** dengan fitur katalog menu, keranjang, checkout, pembayaran, pelacakan pesanan, autentikasi, role admin/pembeli, CRUD menu dan kategori, ulasan, favorit, serta laporan transaksi.

## Teknologi

- PHP 8.2+
- CodeIgniter 4.7
- MySQL/MariaDB
- HTML5, CSS3, JavaScript
- PHPUnit 10

## Fitur Utama

- Registrasi dan login dengan password hash
- Role `admin` dan `pembeli`
- CRUD kategori dan menu beserta upload foto
- Pencarian, filter kategori/tingkat pedas, dan pengurutan harga
- Keranjang dan sinkronisasi stok dari database
- Checkout dengan ongkir flat dan gratis ongkir minimal Rp200.000
- Upload bukti pembayaran dan alur status pesanan
- Favorit serta ulasan menu
- Dashboard admin dan laporan transaksi berbasis periode/status
- Validasi server-side dan proteksi CSRF

## Instalasi

1. Pastikan PHP 8.2+, Composer, dan MySQL aktif.
2. Jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`.
4. Buat database `rasakita_food_order`, lalu ubah kredensial database di `.env`.
5. Jalankan migrasi dan seeder:
   ```bash
   php spark migrate
   php spark db:seed RasaKitaSeeder
   ```
6. Jalankan server:
   ```bash
   php spark serve --host 127.0.0.1 --port 8080
   ```
7. Buka `http://localhost:8080`.

## Akun Pengujian

| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Pembeli | pembeli | pembeli123 |

## Struktur Penting

- `app/Controllers` - kontrol alur aplikasi
- `app/Models` - akses dan validasi data
- `app/Views` - tampilan publik dan admin
- `app/Database/Migrations` - skema database
- `app/Database/Seeds` - data awal pengujian
- `public/assets` - CSS dan aset visual
- `tests` - pengujian alur status pesanan

## Pengujian

```bash
composer test
```

## Alur Pesanan

`menunggu_pembayaran` -> `menunggu_verifikasi` -> `diproses` -> `dikirim` -> `selesai`

Pesanan dapat dibatalkan pada status yang masih memungkinkan. Pembatalan mengembalikan stok secara transaksi database.
