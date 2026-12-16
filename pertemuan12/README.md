# ShopEase — Meet 12: Deskripsi Tugas dan Tahapan Proyek

**Nama:** Maulana Akbar · **NRP:** 5025231259 · **Kelas:** PBKK D

## Deskripsi Tugas

Tugas Pertemuan 12 melanjutkan **ShopEase** dari sistem akun yang sudah dibangun di Pertemuan 11, dengan topik utama **CRUD, Pemesanan, dan Pengiriman**. Cakupannya meliputi:

- **CRUD katalog oleh admin** — kategori dan produk bisa ditambah, dibaca, diubah, dan dihapus/dinonaktifkan sepenuhnya lewat panel admin, termasuk filter status aktif/nonaktif pada produk.
- **Alur pemesanan penuh oleh pembeli** — mulai dari memilih produk dan varian, mengisi keranjang, checkout dengan alamat pengiriman, hingga mengunggah bukti transfer.
- **Verifikasi pembayaran oleh admin** — memeriksa bukti yang diunggah, lalu menyetujui atau menolaknya disertai alasan.
- **Pengiriman oleh operator** — mengisi kurir dan nomor resi, menandai pesanan terkirim, lalu menyelesaikannya, dengan pencatatan waktu kirim dan waktu selesai.

Secara konsep, tugas ini melatih penerapan **operasi CRUD lengkap** dan **alur kerja multi-peran (multi-actor workflow)**: bagaimana satu entitas data (pesanan) berpindah status melalui serangkaian aksi yang dilakukan oleh peran berbeda (pembeli → admin → operator), dengan aturan transisi dan konsistensi data yang dijaga di sisi server.

## Tahapan Proyek

1. **Perancangan tambahan skema data.** Menambahkan kolom `shipped_at` dan `completed_at` pada tabel `orders` lewat migration `AddDeliveryDates`, untuk mencatat waktu pengiriman dan penyelesaian pesanan. Pesanan lama dari versi sebelumnya dibiarkan kosong pada kedua kolom ini karena waktunya memang belum tercatat.

2. **Implementasi CRUD kategori dan produk.** Membangun halaman admin untuk menambah, mengubah, mencari, dan menghapus kategori (ditolak bila masih dipakai produk), serta menambah/mengubah/menonaktifkan produk lengkap dengan pencarian nama dan filter status aktif/nonaktif. Penghapusan produk sengaja diimplementasikan sebagai nonaktifkan, bukan hapus permanen, agar riwayat pesanan lama tetap utuh.

3. **Implementasi alur pemesanan pembeli.** Menyusun ulang jalur katalog → detail produk (pilih varian & jumlah) → keranjang → checkout, dengan pembuatan pesanan, penyimpanan item, dan pengurangan stok yang berjalan dalam satu transaksi database, plus token checkout agar formulir yang sama tidak membuat pesanan ganda.

4. **Implementasi unggah bukti dan verifikasi admin.** Pembeli mengunggah bukti transfer pada pesanan berstatus menunggu pembayaran; admin kemudian memeriksa antrean verifikasi dan memilih menyetujui (status lanjut ke diproses) atau menolak disertai alasan (status kembali ke menunggu pembayaran agar bisa diunggah ulang).

5. **Implementasi pengiriman oleh operator.** Operator membuka antrean pesanan yang sudah diproses, mengisi kurir dan nomor resi untuk menandai pesanan dikirim (waktunya otomatis tercatat), lalu menandai selesai setelah paket sampai — operator sendiri tidak diberi akses untuk membuka gambar bukti pembayaran.

6. **Pengetatan aturan transisi status.** Seluruh perubahan status pesanan diperiksa ulang di `OrderModel`, dengan penguncian baris (`SELECT ... FOR UPDATE`) saat status diperbarui dan pencatatan setiap perubahan ke `order_events`, termasuk pengembalian stok otomatis bila pesanan dibatalkan.

7. **Pengujian dan dokumentasi skenario end-to-end.** Menguji skenario lengkap dari checkout hingga pesanan selesai beserta cabang penolakan bukti pembayaran, memastikan batasan akses, stok, dan kedua waktu pengiriman tercatat benar, lalu menuliskan hasilnya ke `docs/PENGUJIAN.md` dan melengkapi `docs/INSTALASI.md`.

Dengan tahap ini, alur ShopEase sudah mencakup seluruh siklus transaksi: dari pemesanan pembeli, verifikasi admin, hingga pengiriman oleh operator.
