# Dokumentasi RasaKita

Dokumentasi ini mencakup analisis kebutuhan, use case, activity diagram, ERD, rancangan antarmuka, dan panduan pengujian.

## Analisis Kebutuhan

### Kebutuhan Fungsional

1. Pengguna dapat membuat akun dan masuk berdasarkan role.
2. Pembeli dapat mencari menu, menambah favorit, mengisi keranjang, dan checkout.
3. Pembeli dapat mengunggah bukti pembayaran dan memantau status pesanan.
4. Admin dapat mengelola kategori, menu, stok, pesanan, pelanggan, dan ulasan.
5. Admin dapat memfilter dan melihat laporan transaksi.

### Kebutuhan Non-Fungsional

- Responsif untuk desktop dan perangkat mobile
- Password disimpan menggunakan hashing
- Perlindungan CSRF dan validasi input
- Transaksi database untuk pengurangan stok dan pembuatan pesanan
- Waktu respons halaman utama di bawah 2 detik pada lingkungan lokal

## Use Case Utama

- Registrasi dan login
- Melihat katalog serta detail menu
- Menambah/mengubah/menghapus item keranjang
- Checkout dan upload bukti pembayaran
- Melacak status pesanan
- Mengelola kategori dan menu
- Mengubah status pesanan
- Melihat laporan transaksi

## Aktor

- **Pembeli**: melakukan pemesanan dan pelacakan.
- **Admin**: mengelola data dan pesanan.
- **Sistem**: memvalidasi stok, menghitung total, dan mencatat transaksi.

## Pengujian Manual

| Skenario | Langkah | Hasil Diharapkan |
|---|---|---|
| Login admin | Masuk dengan `admin/admin123` | Beralih ke dashboard admin |
| Tambah menu | Isi semua field dan unggah foto | Menu tampil pada katalog |
| Checkout | Tambah menu, isi alamat, submit | Pesanan terbentuk dan stok berkurang |
| Upload bukti | Unggah gambar pada pesanan | Status menjadi menunggu verifikasi |
| Ubah status | Admin mengubah status sesuai alur | Status tersimpan dan riwayat diperbarui |
| Batalkan pesanan | Batalkan pesanan aktif | Status dibatalkan dan stok dikembalikan |

## Struktur Pengumpulan

- `01_SOURCE_CODE` - source code aplikasi
- `02_DATABASE` - SQL database
- `03_DOKUMENTASI` - ERD, diagram, use case, dan screenshot
- `04_LAPORAN` - laporan final PDF
- `05_VIDEO_DEMO` - panduan demo aplikasi

## Artefak Visual

- `ERD.png` - diagram relasi database
- `ActivityDiagram.png` - alur checkout dan pembayaran
- `UseCaseDiagram.png` - hubungan aktor dan fitur
- `Screenshot_Dashboard.png` - ilustrasi tampilan dashboard admin
