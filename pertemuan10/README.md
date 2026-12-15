# ShopEase — Dokumentasi Aplikasi

**Nama:** Maulana Akbar
**NRP:** 5025231259
**Kelas:** PBKK D
**Pertemuan:** 10
**Framework:** CodeIgniter 4.7.6
**Database:** MySQL/MariaDB lewat driver MySQLi

## 1. Ringkasan aplikasi

**ShopEase** adalah toko daring yang menjual perlengkapan belajar dan kebutuhan meja kerja. Aplikasi ini menyatukan proses memilih barang, membentuk pesanan, mengecek pembayaran, hingga mengirimkannya, sehingga seluruh alur dapat diikuti baik oleh pembeli maupun oleh staf toko.

Katalognya berputar di seputar alat tulis, aksesori digital, perlengkapan meja, dan kebutuhan harian — misalnya Notebook Grid A5, Keyboard Wireless Compact, Lampu Meja Focus LED, Desk Organizer Modular, dan Stand Laptop Aluminium. Tema yang sama dipakai konsisten pada nama produk, kategori, spesifikasi, ilustrasi, maupun teks pada antarmuka.

Struktur kode mengikuti pola **Model–View–Controller (MVC)**: setiap URL diteruskan ke controller, data diproses lewat model, lalu hasilnya dirender oleh view. Pembagian hak akses bukan sekadar soal tampilan menu — di sisi server, setiap permintaan tetap diperiksa statusnya: apakah sudah login, apa perannya, apakah pesanan itu miliknya, dan apakah transisi status yang diminta memang diperbolehkan.

Isi dokumen ini berfokus pada cara kerja aplikasi dan keterkaitan antarbagiannya. Langkah-langkah teknis untuk menjalankannya dipisah ke [Panduan Instalasi](docs/INSTALASI.md).

## 2. Dashboard dan identitas visual

![Screenshot dashboard admin ShopEase](../Images/05-dashboard-admin-shopease.png)

*Lampiran utama — tangkapan layar asli dashboard admin di `/admin/dashboard`, diambil dari ShopEase yang dijalankan di localhost memakai Chrome headless pada 10 Desember 2026. Angka yang tampil adalah data demo pada saat pengambilan, sudah termasuk transaksi hasil pengujian.*

Tata letak dashboard dibagi tiga kolom. Sidebar kiri memuat navigasi ke pengemasan, verifikasi pembayaran, laporan, produk, pesanan, pelanggan, ulasan, dan kategori. Kolom tengah menyajikan sapaan untuk admin, status toko, kartu ringkasan, produk terlaris, dan tabel pesanan yang baru masuk. Panel kanan menunjukkan pelanggan terbaru, capaian omzet terhadap target, jumlah pembayaran yang masih perlu diverifikasi, serta produk yang stoknya menipis.

Pewarnaan status dipakai agar admin bisa langsung membedakan pesanan yang sudah selesai dari yang dibatalkan pada tabel. Tombol detail membuka rincian transaksi, sementara tombol Kelola Pesanan mengarahkan admin ke halaman pengelolaan. Karena angka pada gambar mengikuti kondisi database saat screenshot diambil, nilainya bisa berbeda seiring bertambahnya transaksi.

Palet ShopEase memakai **biru tinta** sebagai warna identitas dan navigasi, **limau** sebagai penekanan pada tombol, dengan latar yang menyerupai tekstur kertas. Halaman toko memakai navigasi horizontal supaya katalog dan keranjang gampang dijangkau, sedangkan area admin/operator memakai sidebar untuk mengelompokkan aktivitas pengelolaan dan pengiriman.

![Identitas visual dan palet warna ShopEase](../Images/01-identitas-visual.png)

*Gambar 1. Ringkasan identitas visual yang dipakai pada CSS dan aset aplikasi — ini adalah diagram identitas, bukan tangkapan layar halaman.*

Berikut beberapa **aset produk asli yang dipakai aplikasi**:

| Notebook Grid A5 | Keyboard Wireless Compact | Lampu Meja Focus LED |
| --- | --- | --- |
| ![Ilustrasi Notebook Grid A5](public/uploads/produk/notebook.svg) | ![Ilustrasi keyboard wireless](public/uploads/produk/keyboard.svg) | ![Ilustrasi lampu meja LED](public/uploads/produk/lamp.svg) |
| Alat tulis untuk catatan dan sketsa | Perangkat penunjang meja kerja | Pencahayaan untuk belajar |

*Gambar 2. Ilustrasi produk lokal yang tampil pada kartu katalog dan halaman detail produk — bukan tangkapan layar program.*

Logo dan ilustrasi disimpan dalam format SVG. Karena CSS, logo, dan gambar katalog seluruhnya tersedia secara lokal, tampilan utama tidak bergantung pada CDN. Data produknya sendiri tetap berasal dari database; gambar hanya berperan sebagai representasi visualnya.

**Jenis lampiran:** gambar dashboard di atas adalah tangkapan layar halaman yang benar-benar dirender browser. Gambar identitas, alur transaksi, MVC, dan relasi database merupakan diagram penjelasan, sedangkan ilustrasi produk adalah aset katalog yang dipakai aplikasi.

## 3. Pengguna dan pembagian hak akses

| Pengguna | Peran dalam program | Aktivitas yang tersedia |
| --- | --- | --- |
| Tamu | Pengunjung yang belum masuk | Membaca beranda, katalog, detail, tentang, kontak, serta membuka registrasi/login |
| Pembeli | Pemilik transaksi belanja | Mengelola keranjang dan alamat, checkout, mengunggah bukti, melihat pesanan sendiri, favorit, dan ulasan |
| Admin | Pengelola toko dan pemeriksa pembayaran | Mengelola kategori/produk, melihat pelanggan/ulasan, memverifikasi pembayaran, mengubah status yang diizinkan, dan membaca laporan |
| Operator | Petugas pengemasan dan pengiriman | Melihat daftar/detail pesanan, menyiapkan item sesuai varian, mencatat kurir/resi, dan menyelesaikan pengiriman |

Setiap pendaftaran lewat form publik otomatis menjadi akun pembeli; tidak ada opsi untuk memilih peran admin atau operator dari form registrasi. Begitu login berhasil, session menyimpan ID pengguna beserta perannya, dan dari situlah akses berikutnya ditentukan.

Admin dan operator berbagi layout panel yang sama, namun isi menu serta kewenangannya berbeda. Ketika operator membuka dashboard, ia langsung diarahkan ke antrean pesanan berstatus diproses, dan tidak diberi akses ke produk, laporan, antrean verifikasi, maupun gambar bukti pembayaran.

![Alur pembeli, admin, dan operator pada ShopEase](../Images/02-alur-transaksi.png)

*Gambar 3. Pembagian kerja ketiga peran, jalur penolakan/pembatalan, serta pencatatan jejak pesanan.*

## 4. Halaman-halaman publik

### 4.1 Beranda

**URL:** `/` · **Controller:** `Shop::home()` · **View:** `shop/home.php`

Beranda membuka ShopEase dengan judul “Mulai dari meja. Wujudkan ide besarmu.” dan tombol menuju katalog, dengan ilustrasi keyboard sebagai elemen visual utamanya. Di bagian bawah, pengunjung akan menemukan daftar kategori, enam produk aktif terbaru, produk terlaris, serta ulasan-ulasan terkini.

Jumlah pilihan produk yang tampil dihitung dari produk yang statusnya aktif, sedangkan daftar terlaris disusun dari jumlah item pada pesanan yang berstatus diproses, dikirim, atau selesai. Artinya, bagian rekomendasi memang didasarkan pada data transaksi yang sudah melewati tahap pembayaran, bukan sekadar urutan ID produk.

Setiap kartu produk menampilkan ilustrasi, kategori, nama, ringkasan spesifikasi, harga, dan tautan ke detail. Navigasi menyesuaikan status pengguna: tamu mendapat akses masuk/daftar, pembeli mendapat akses favorit/pesanan/keranjang, sementara petugas toko mendapat akses ke panel kerja.

### 4.2 Katalog dan pencarian

**URL:** `/katalog` · **Controller:** `Shop::katalog()` · **View:** `shop/katalog.php`

Halaman katalog menampilkan sembilan produk per halaman. Dari dua belas produk aktif pada data awal, hasilnya terbagi menjadi dua halaman. Satu produk arsip yang dinonaktifkan sengaja disiapkan pada data demo untuk menunjukkan bahwa produk yang sudah tidak dijual memang tidak akan muncul di katalog publik.

| Input | Cara program memakainya |
| --- | --- |
| `q` | Mencari kemiripan pada nama, merek, atau spesifikasi |
| `kategori` | Membatasi produk menurut kategori yang dipilih |
| `jenis` | Memilih ATK, Aksesori, Elektronik, atau Perlengkapan |
| `urut` | Mengurutkan produk terbaru, termurah, atau termahal |

Keempat filter ini bisa dikombinasikan sekaligus. Contohnya, `/katalog?q=Notebook&kategori=1&jenis=ATK&urut=termurah` akan menampilkan produk yang memenuhi semua batasan tersebut secara bersamaan. Kalau hasilnya kosong, view akan menampilkan pesan beserta tombol untuk mereset filter.

### 4.3 Detail produk

**URL:** `/produk/{slug}` · **Controller:** `Shop::detail()` · **View:** `shop/detail.php`

Halaman ini menjelaskan satu produk secara lengkap: ilustrasi, deskripsi, merek, spesifikasi, jenis, berat, harga, dan stok. Rating rata-rata dihitung dari kumpulan ulasan produk tersebut dan ditampilkan berdampingan dengan jumlah ulasannya.

Pembeli bisa memilih varian dan jumlah sebelum menambahkannya ke keranjang. Produk yang stoknya sudah habis tidak bisa dibeli, dan tamu akan diarahkan untuk login sebagai pembeli lebih dulu. Produk yang nonaktif atau slug yang tidak dikenali akan menghasilkan HTTP 404.

Pada data demo, pilihan variannya adalah Standar, Hitam, Biru, dan Putih. Stok masih dikelola di tingkat produk, belum dipecah per warna, sehingga satu produk hanya bisa punya satu varian terpilih dalam session keranjang — menambahkan ID yang sama akan menambah jumlahnya sekaligus memperbarui varian yang dipilih.

### 4.4 Tentang dan kontak

**URL:** `/tentang`, `/kontak` · **Controller:** `Informasi`

Halaman tentang memperkenalkan fokus ShopEase sebagai toko kebutuhan belajar dan meja kerja, sementara halaman kontak menampilkan informasi layanan demonstrasi. Keduanya memakai layout toko yang sama agar identitas dan navigasinya tetap konsisten dengan katalog.

## 5. Akun, favorit, dan ulasan

### 5.1 Registrasi dan login

Controller `Auth` menangani form login, pengecekan kredensial, pendaftaran akun pembeli, serta logout. Saat registrasi, nama, username unik, nomor telepon, dan panjang password diperiksa lebih dulu. Password disimpan dalam bentuk hasil `password_hash()`, lalu dicocokkan lewat `password_verify()` saat login, dan ID session diperbarui begitu login berhasil.

`GuestFilter` bertugas mengarahkan keluar pengguna yang sudah login dari halaman login/registrasi. `AuthFilter` memeriksa session sebelum sebuah route terlindungi diproses, sementara `RoleFilter` akan mengembalikan 403 bila peran pengguna tidak sesuai dengan route yang diminta.

### 5.2 Favorit

**URL:** `/favorit` · **Controller:** `Shop::favorit()`, `Shop::toggleFavorit()`

Fitur ini memungkinkan pembeli menyimpan produk agar mudah ditemukan lagi nanti. Menekan aksi favorit pada produk yang sudah tersimpan akan langsung menghapusnya dari daftar pribadi. Tabel `favorites` membatasi agar pasangan pengguna–produk tidak tersimpan ganda.

### 5.3 Ulasan

Setiap ulasan terdiri dari rating 1–5 dan komentar sepanjang 6–500 karakter. Komentarnya ditampilkan di halaman detail produk, dan beberapa ulasan terbaru juga ikut tampil di beranda. Admin bisa membaca daftar seluruh ulasan dari panelnya. Pada implementasi saat ini, menulis ulasan memang dibatasi hanya untuk akun pembeli, tetapi belum dibatasi lebih jauh ke pembeli yang sudah menyelesaikan transaksi atas produk tersebut.

## 6. Keranjang dan alamat pengiriman

**URL:** `/keranjang` · **Controller:** `Cart` · **View:** `shop/keranjang.php`

Keranjang menjadi penghubung antara pilihan di katalog dengan transaksi yang nantinya dibuat. Dari sini pembeli bisa menambah produk, mengubah jumlah, atau menghapus item. Session hanya menyimpan ID produk, jumlah, dan varian — harga tidak pernah diperlakukan sebagai input yang dipercaya begitu saja dari browser.

Fungsi `Cart::hydrate()` membaca ulang produk aktif dari database, mengambil harga dan stok terkininya, menghitung subtotal, lalu menyesuaikan item bila ternyata stoknya sudah berubah. Produk yang tidak aktif atau tidak tersedia otomatis disingkirkan dari hasil keranjang. Saat menambah item, jumlahnya harus berupa bilangan bulat positif dan totalnya tidak boleh melampaui stok yang ada.

| Perhitungan | Aturan |
| --- | --- |
| Subtotal item | Harga database × jumlah |
| Subtotal belanja | Jumlah seluruh subtotal item |
| Ongkir normal | Rp 18.000 |
| Gratis ongkir | Subtotal minimal Rp 200.000 |
| Total tagihan | Subtotal belanja + ongkir |

Formulir alamat di halaman checkout meminta nama penerima, nomor telepon, dan alamat lengkap. Pembeli bisa menyimpan alamatnya untuk dipilih kembali nanti; controller hanya akan membaca daftar alamat milik pengguna yang sedang login, dan ID alamat pengguna lain tidak pernah dipakai untuk mengisi form.

Alamat yang dipilih akan disalin ke pesanan saat checkout dilakukan, sehingga perubahan pada data alamat tersimpan tidak akan mengubah tujuan pengiriman pada transaksi-transaksi lama.

## 7. Checkout dan pembuatan transaksi

**URL:** `/checkout` · **Controller:** `Checkout::index()`, `Checkout::process()` · **View:** `shop/checkout.php`

Halaman checkout menyajikan alamat tersimpan, form penerima, rincian belanja, ongkir, dan total. Sebuah token checkout dibuat begitu halaman ini dibuka dan ikut dikirim bersama form — token ini terpisah dari CSRF dan fungsinya khusus untuk menolak pengiriman ulang form yang sudah pernah diproses.

Urutan perubahan pada database saat checkout berhasil adalah sebagai berikut:

1. Periksa token dan validasi data penerima.
2. Baca ulang item keranjang langsung dari database.
3. Mulai transaksi database, lalu kurangi stok secara bersyarat — dengan catatan stok mencukupi, produk masih aktif, dan harganya belum berubah.
4. Buat baris `orders` baru berisi pemilik, invoice, alamat, nominal, dan status `menunggu_pembayaran`.
5. Simpan snapshot nama, varian, harga, jumlah, dan subtotal pada `order_items`.
6. Catat event pembuatan pesanan pada `order_events`.
7. Commit kalau seluruh langkah berhasil, lalu bersihkan cart dan token checkout.

Bila terjadi kesalahan di tengah jalan, seluruh transaksi akan di-rollback, sehingga pesanan, item, maupun stok tidak pernah dibiarkan berubah sebagian saja. Nomor invoice mengikuti pola `SE-YYYYMMDD-XXXXXXXX`, dengan akhiran acak plus indeks unik.

Snapshot pada setiap item inilah yang menjaga isi transaksi tetap terbaca dengan benar meskipun nama atau harga produknya belakangan diubah oleh admin. Nilai uang sendiri disimpan sebagai integer rupiah supaya perhitungannya tidak bergantung pada pecahan floating point.

## 8. Pembayaran, pengiriman, dan riwayat pesanan

### 8.1 Riwayat dan detail pembeli

**URL:** `/pesanan`, `/pesanan/{id}` · **Controller:** `Pesanan`

Daftar riwayat hanya memuat pesanan milik pengguna yang sedang login. Halaman detailnya menampilkan alamat, item beserta varian, rincian harga, ongkir, total, status, bukti pembayaran, catatan verifikasi, dan nomor resi bila sudah diisi, lengkap dengan jejak perubahan status di bagian bawah.

Mencoba membuka pesanan milik pembeli lain akan menghasilkan 404 — tujuannya menjaga kerahasiaan data transaksi sekaligus tidak membocorkan keberadaan nomor pesanan pengguna lain.

### 8.2 Upload dan pemeriksaan bukti

Pembeli dapat mengunggah bukti pembayaran selama status pesanan masih `menunggu_pembayaran`. Program menerima file JPG/PNG/WebP hingga maksimal 2 MB dan menyimpannya dengan nama acak di `writable/uploads/bukti`, yakni di luar direktori publik.

Gambar buktinya hanya bisa diakses lewat `Berkas::bukti()`, bukan URL file publik biasa — controller akan memeriksa lebih dulu apakah yang mengakses adalah pemilik pesanan atau admin sebelum isi file dikirim. Operator sendiri tidak diberi hak membuka bukti ini, meski tetap bisa mengakses detail operasional pesanan.

Begitu upload berhasil, status pesanan berpindah ke `menunggu_verifikasi`. Admin lalu bisa menyetujui atau menolaknya; penolakan wajib disertai alasan yang akan terlihat oleh pembeli, dan status pesanan kembali ke tahap pembayaran agar bukti bisa diunggah ulang. Sebaliknya, persetujuan akan mencatat ID pemeriksa beserta waktu verifikasinya.

### 8.3 Pengemasan dan resi

Setelah disetujui, status pesanan menjadi `diproses`. Operator membaca nama, varian, dan jumlah item untuk menyiapkan barangnya. Untuk berpindah ke status `dikirim`, kurir dan nomor resi wajib diisi — server akan menolak perubahan status kalau salah satu kosong. Pembeli kemudian bisa melihat data ini pada halaman detail pesanannya.

### 8.4 Status dan pembatalan

| Status awal | Status berikutnya | Aksi dan pelaku |
| --- | --- | --- |
| `menunggu_pembayaran` | `menunggu_verifikasi` | Pemilik mengunggah bukti |
| `menunggu_pembayaran` | `dibatalkan` | Pemilik/admin membatalkan |
| `menunggu_verifikasi` | `diproses` | Admin menyetujui bukti |
| `menunggu_verifikasi` | `menunggu_pembayaran` | Admin menolak dengan alasan |
| `menunggu_verifikasi` | `dibatalkan` | Admin membatalkan |
| `diproses` | `dikirim` | Admin/operator mengisi kurir dan resi |
| `diproses` | `dibatalkan` | Admin membatalkan |
| `dikirim` | `selesai` | Admin/operator menyelesaikan |
| `selesai`, `dibatalkan` | Tidak ada | Status akhir |

Seluruh aturan transisi ini berada di `OrderModel::ubahStatus()`. Sebelum status diubah, baris pesanan dikunci lebih dulu lewat `SELECT ... FOR UPDATE`; pengecekan status, peran, pengembalian stok bila dibatalkan, dan penulisan event semuanya berlangsung dalam satu transaksi. Karena status baru dibaca setelah penguncian ini, dua permintaan pembatalan yang masuk bersamaan tidak akan mengembalikan stok dua kali.

Setiap jejak pesanan menyimpan status awal/akhir, identitas aktor, waktu kejadian, dan catatan. Yang ditampilkan ke layar hanya waktu, perubahan status, dan catatannya saja — identitas aktor tetap tersimpan di database untuk keperluan pencatatan internal.

## 9. Panel admin dan operator

### 9.1 Dashboard admin

**URL:** `/admin/dashboard` · **Controller:** `Admin/Dashboard`

Dashboard ini merangkum jumlah pesanan, favorit, ulasan, pelanggan terbaru, kebutuhan verifikasi, stok menipis, hingga produk terlaris. Omzet dijumlahkan dari subtotal produk untuk pesanan berstatus diproses, dikirim, dan selesai, dengan progress-nya mengacu pada target Rp 5 juta yang tertera pada labelnya.

Daftar produk terlaris disusun dari `order_items` yang digabungkan dengan `orders`, sementara panel stok menipis menandai produk dengan stok maksimal enam agar admin bisa cepat menentukan kebutuhan penambahan persediaan.

### 9.2 Pengelolaan kategori

**URL:** `/admin/kategori` · **Controller:** `Admin/Kategori`

Dari sini, admin bisa menambah kategori baru, mengubah namanya, atau menghapus kategori yang sudah tidak dipakai. Slug-nya dibuat otomatis saat kategori ditambahkan. Penghapusan kategori yang masih memiliki produk akan ditolak controller sekaligus dilindungi oleh foreign key, sehingga produk-produknya tidak ikut terhapus selama kategori itu masih dipakai.

### 9.3 Pengelolaan produk

**URL:** `/admin/produk` · **Controller:** `Admin/Produk`

Halaman daftar produknya dilengkapi pencarian nama, pagination delapan item per halaman, serta tautan ke form tambah/edit. Data yang dikelola mencakup nama, kategori, jenis, berat, merek, harga, stok, spesifikasi, deskripsi, foto, dan status aktif.

Form unggah foto menerima JPG/PNG/WebP maksimal 2 MB dan menampilkan pratinjaunya lewat `FileReader`. Keunikan slug diperiksa oleh model. Aksi hapus pada panel sebenarnya hanya menonaktifkan produk — produknya hilang dari etalase, tapi riwayat transaksinya tetap utuh — dan bisa diaktifkan kembali lewat form edit kapan saja.

### 9.4 Pesanan dan verifikasi

**URL:** `/admin/pesanan`, `/admin/pembayaran` · **Controller:** `Admin/Pesanan`

Daftar pesanan bisa dicari berdasarkan invoice atau nama penerima, dan disaring menurut status, dengan pagination sepuluh pesanan per halaman untuk daftar umumnya. Antrean pembayaran sendiri khusus menampilkan pesanan yang sedang menunggu verifikasi.

Halaman detailnya memuat penerima, alamat, item, total, status, bukti transfer untuk admin, serta form transisi status. Pilihan status pada form ini disesuaikan dengan peran dan status terkini, dan aturan yang sama tetap diperiksa ulang di model agar tidak bisa dilewati lewat permintaan buatan.

### 9.5 Pelanggan dan ulasan

Admin bisa membaca daftar pembeli terdaftar dan ulasan-ulasan terbaru dari sini, mendukung pemantauan pelanggan sekaligus melihat tanggapan terhadap produk. Yang tersedia baru sebatas tampilan daftar; belum ada CRUD akun pelanggan atau moderasi hapus ulasan pada menu ini.

### 9.6 Laporan penjualan

**URL:** `/admin/laporan` · **Controller:** `Admin/Laporan`

Laporan menampilkan transaksi pada rentang tanggal pilihan, bisa pula dibatasi menurut status tertentu. Tanggal yang tidak valid atau rentang yang terbalik akan ditolak. Omzet yang dihitung hanya mencakup subtotal produk untuk pesanan diproses/dikirim/selesai, sementara ongkir dihitung terpisah.

Grafik penjualan hariannya memakai elemen HTML `meter`, sedangkan tabelnya memuat invoice, waktu, status, subtotal produk, dan ongkir. Tombol cetak memanfaatkan CSS untuk menyembunyikan navigasi dan form, sehingga isi laporan lebih enak dibaca saat dicetak.

## 10. Penerapan MVC dan routing

![Arsitektur MVC dan alur permintaan ShopEase](../Images/03-arsitektur-mvc.png)

*Gambar 4. Pemisahan routing/filter, controller, model, view, dan response browser.*

| Lapisan | Berkas utama | Peran dalam program |
| --- | --- | --- |
| Route | `app/Config/Routes.php` | Memetakan URL/metode ke controller dan memasang filter peran |
| Filter | `AuthFilter`, `RoleFilter`, `GuestFilter` | Memeriksa sesi, hak akses, dan status tamu |
| Controller publik | `Shop`, `Informasi`, `Auth` | Membaca input publik serta menyusun data halaman |
| Controller transaksi | `Cart`, `Checkout`, `Pesanan`, `Berkas` | Menangani keranjang, pesanan, dan berkas privat |
| Controller panel | `Admin/Dashboard`, `Kategori`, `Produk`, `Pesanan`, `Laporan` | Menangani kegiatan pengelolaan toko |
| Model | `ProdukModel`, `OrderModel`, `OrderItemModel`, `AddressModel`, dan model akun/ulasan/favorit | Query, snapshot data, serta aturan bisnis |
| View | `Views/shop`, `Views/auth`, `Views/admin` | Menampilkan data dan form |
| Layout/partial | `layouts/store.php`, `layouts/admin.php`, `partials/order_events.php` | Kerangka dan komponen yang dipakai ulang |

Sebagai contoh alur membaca katalog: route menerima `GET /katalog`, lalu `Shop::katalog()` membaca filter yang dikirim, `ProdukModel` menyusun query bersama kategorinya, dan view tinggal menerima daftar beserta pager-nya — query produk tidak pernah dijalankan langsung dari view.

Contoh lain, alur mengubah pesanan: `POST /admin/pesanan/{id}/status` melewati pemeriksaan CSRF, login, dan filter peran lebih dulu. Controller membaca status/kurir/resi/catatan yang dikirim, lalu memanggil aturan di `OrderModel`. Setelah hasilnya diterima, pengguna dikembalikan ke halaman detail dengan pesan berhasil atau gagal.

Auto routing dalam proyek ini dimatikan dan setiap route diberi nama secara eksplisit, terbagi menjadi publik, tamu, pembeli, serta admin/operator. Perubahan data selalu memakai POST, sedangkan GET dipakai khusus untuk membaca/menampilkan data. Contoh nama route-nya adalah `get.katalog`, `post.checkout`, dan `admin.post.pesanan.num.status`.

## 11. Rancangan database

![Relasi tabel bisnis ShopEase](../Images/04-relasi-database.png)

*Gambar 5. Tabel bisnis beserta hubungan utamanya. Favorites dan reviews masing-masing berelasi ke pengguna dan produk; tabel migrations hanya menyimpan versi skema dan tidak ditampilkan sebagai entitas bisnis.*

| Tabel | Data yang disimpan | Hubungan penting |
| --- | --- | --- |
| `users` | Nama, username unik, nomor telepon, password hash, peran | Satu pengguna dapat memiliki alamat, pesanan, favorit, ulasan |
| `kategori` | Nama dan slug | Satu kategori memiliki banyak produk |
| `produk` | Merek, jenis, spesifikasi, harga, stok, gambar, flag aktif | Mengacu kategori; direferensikan item/favorit/ulasan |
| `addresses` | Penerima, nomor telepon, alamat | Dimiliki satu pengguna |
| `orders` | Invoice unik, pemilik, alamat snapshot, nominal, status, bukti, pemeriksa, kurir/resi | Memiliki banyak item dan event |
| `order_items` | Snapshot nama, varian, harga, jumlah, subtotal | Mengacu pesanan; produk dapat menjadi NULL jika dihapus langsung pada database |
| `order_events` | Status awal/akhir, catatan, aktor, waktu | Mengacu satu pesanan |
| `favorites` | Pasangan pengguna–produk yang unik | Relasi banyak pengguna dengan banyak produk |
| `reviews` | Rating, komentar, pengguna, produk, waktu | Mengacu pengguna dan produk |
| `migrations` | Riwayat versi skema | Dikelola CodeIgniter |

Data pembayaran dan pengiriman sengaja disimpan sebagai kolom di `orders`, karena model tugas ini memang hanya mengasumsikan satu transfer dan satu pengiriman per pesanan. Riwayat statusnya sendiri dipisah ke `order_events` agar perubahan-perubahan sebelumnya tidak tertimpa oleh status terakhir.

Foreign key menjaga keterkaitan antar-tabel yang utama. Sementara itu, `actor_id` pada event dan `verified_by` pada orders hanya menyimpan identitas petugas tanpa foreign key tersendiri. Skemanya disusun lewat lima migration, dan data demonya berasal dari `Meet10Seeder`.

## 12. Contoh alur transaksi

Dimas memilih dua Notebook Grid A5 varian Biru. Dengan harga satuan Rp 42.000, perhitungannya menjadi:

| Komponen | Nilai |
| --- | ---: |
| 2 × Notebook Grid A5 | Rp 84.000 |
| Ongkir, karena subtotal di bawah Rp 200.000 | Rp 18.000 |
| Total pembayaran | **Rp 102.000** |

Setelah checkout berhasil, stok Notebook berkurang dua dan data itemnya mencatat harga Rp 42.000. Dimas lalu mengunggah bukti transfer, admin memeriksa nominalnya dan menyetujuinya, operator menyiapkan dua item varian Biru serta mengisi kurir/resi, hingga akhirnya status berpindah menjadi dikirim. Pembeli bisa melihat nomor resinya di halaman detail, dan petugas nantinya tinggal menandai pesanan sebagai selesai.

Kalau bukti transfernya tidak terbaca, admin akan menolaknya disertai alasan, dan Dimas bisa mengunggah ulang. Seandainya pesanan dibatalkan pada tahap yang masih diizinkan, dua unit tadi akan dikembalikan ke stok, dan seluruh perpindahan statusnya tetap tersimpan dalam jejak pesanan.

## 13. Validasi dan perlindungan data

| Mekanisme | Penerapan pada program |
| --- | --- |
| Autentikasi | Password hash, verifikasi password, regenerasi ID session |
| Otorisasi | Filter route dan pemeriksaan peran pada aturan perubahan status |
| Kepemilikan | Pesanan, alamat, dan bukti diperiksa menurut pengguna |
| CSRF | Form perubahan data membawa token dan diperiksa filter global |
| Escaping | Teks dinamis pada view menggunakan `esc()` |
| Validasi data | Batas panjang input, angka, rating, status, stok, dan tanggal |
| Validasi upload | Jenis gambar dan ukuran dibatasi; nama file diacak |
| Kerahasiaan bukti | Disimpan di luar public dan disajikan melalui controller berizin |
| Konsistensi checkout | Transaksi database, pengurangan stok bersyarat, token sekali pakai |
| Konsistensi status | Kunci baris, daftar transisi, pembatasan status akhir |

Daftar di atas menjelaskan mekanisme perlindungan yang sudah diterapkan pada aplikasi ini, bukan klaim bahwa seluruh risiko keamanannya telah diaudit sepenuhnya.

## 14. Hasil pengujian dan batasan

Pengujian sebelumnya terhadap proyek ini mencatat **61 pemeriksaan HTTP lulus** dan **109 berkas PHP lolos pemeriksaan sintaks**. Laporan selengkapnya tersedia di [PENGUJIAN.md](docs/PENGUJIAN.md), dengan output mentahnya di [hasil-http.txt](docs/hasil-http.txt). Angka-angka ini berasal dari pengujian atas implementasi, bukan pengujian ulang khusus untuk revisi dokumentasi kali ini.

Cakupan pengujiannya meliputi login/peran, CSRF, katalog, transaksi checkout, penolakan submit ganda, kerahasiaan bukti, penolakan disertai alasan, unggah ulang, pengiriman, status akhir, pembatalan berulang, rentang tanggal laporan, isolasi pesanan/alamat, penghapusan kategori yang masih terpakai, serta penonaktifan/pengaktifan produk.

Beberapa batasan yang masih ada: pembayaran masih berupa simulasi transfer manual dan belum terhubung ke payment gateway, ongkir belum diambil dari API kurir sungguhan, stok belum dipecah per varian, dan penulisan ulasan belum mensyaratkan riwayat pembelian. Admin/operator juga masih menandai pesanan selesai secara manual, karena program ini belum melacak status kurir secara langsung. Rekening, kontak, dan nomor resi yang dipakai semuanya adalah data untuk keperluan pembelajaran.

Dashboard admin telah dibuka lewat Chrome headless, ditangkap sebagai PNG, lalu diperiksa secara visual — hasilnya dilampirkan pada bagian 2. Pemeriksaan visual ini baru mencakup dashboard admin saja; halaman-halaman lain, tampilan di ukuran ponsel, dan hasil cetak belum dinyatakan terverifikasi secara visual.

## 15. Berkas pendukung

- [Panduan Instalasi](docs/INSTALASI.md): persiapan, konfigurasi, dan akun demo.
- [Hasil Pengujian](docs/PENGUJIAN.md): cakupan dan hasil pemeriksaan.
- [Ekspor database awal](database/pbkk_shopease10.sql): skema dan data demonstrasi.
- [Routes.php](app/Config/Routes.php): pemetaan URL dan filter.
- [OrderModel.php](app/Models/OrderModel.php): aturan status, penguncian, dan jejak pesanan.
- [Checkout.php](app/Controllers/Checkout.php): proses pembuatan transaksi.

## 16. Lampiran seluruh menu aplikasi

Seluruh gambar berikut adalah tangkapan layar halaman ShopEase yang dijalankan secara lokal memakai akun demo. Isi tabel, jumlah, dan status yang tampil mengikuti data pada saat pengambilan gambar.

### Halaman masuk

![Tampilan Halaman masuk](../Images/06-login.png)

*Form autentikasi pengguna.*

### Registrasi pembeli

![Tampilan Registrasi pembeli](../Images/07-registrasi.png)

*Form pendaftaran akun pembeli.*

### Beranda

![Tampilan Beranda](../Images/08-beranda.png)

*Etalase utama dan navigasi publik.*

### Katalog

![Tampilan Katalog](../Images/09-katalog.png)

*Pencarian, filter, dan kartu produk.*

### Detail produk dan ulasan

![Tampilan Detail produk dan ulasan](../Images/10-detail-produk.png)

*Informasi barang, varian, jumlah, favorit, dan ulasan.*

### Tentang

![Tampilan Tentang](../Images/11-tentang.png)

*Pengenalan ShopEase.*

### Kontak

![Tampilan Kontak](../Images/12-kontak.png)

*Informasi kontak toko demo.*

### Keranjang pembeli

![Tampilan Keranjang pembeli](../Images/13-keranjang.png)

*Item, varian, jumlah, dan subtotal.*

### Checkout

![Tampilan Checkout](../Images/14-checkout.png)

*Alamat penerima dan ringkasan belanja.*

### Favorit

![Tampilan Favorit](../Images/15-favorit.png)

*Daftar produk favorit pembeli.*

### Riwayat pesanan

![Tampilan Riwayat pesanan](../Images/16-riwayat-pesanan.png)

*Daftar transaksi milik pembeli.*

### Detail pesanan pembeli

![Tampilan Detail pesanan pembeli](../Images/17-detail-pesanan.png)

*Status, pembayaran, resi, dan jejak pesanan.*

### Dashboard admin

![Tampilan Dashboard admin](../Images/05-dashboard-admin-shopease.png)

*Ringkasan toko, produk, pesanan, dan performa.*

### Daftar produk admin

![Tampilan Daftar produk admin](../Images/18-admin-produk.png)

*Pencarian dan pengelolaan produk.*

### Form produk

![Tampilan Form produk](../Images/19-admin-produk-baru.png)

*Input detail produk dan foto.*

### Kategori

![Tampilan Kategori](../Images/20-admin-kategori.png)

*Tambah, ubah, dan hapus kategori.*

### Pesanan admin

![Tampilan Pesanan admin](../Images/21-admin-pesanan.png)

*Daftar dan filter status pesanan.*

### Detail pesanan admin

![Tampilan Detail pesanan admin](../Images/22-admin-detail-pesanan.png)

*Informasi transaksi dan perubahan status.*

### Verifikasi pembayaran

![Tampilan Verifikasi pembayaran](../Images/23-admin-pembayaran.png)

*Antrean pembayaran untuk admin.*

### Laporan penjualan

![Tampilan Laporan penjualan](../Images/24-admin-laporan.png)

*Filter periode dan ringkasan penjualan.*

### Pelanggan

![Tampilan Pelanggan](../Images/25-admin-pelanggan.png)

*Daftar pembeli terdaftar.*

### Ulasan

![Tampilan Ulasan](../Images/26-admin-ulasan.png)

*Daftar ulasan produk.*

### Antrean operator

![Tampilan Antrean operator](../Images/27-operator-antrean.png)

*Daftar pesanan pada panel operator.*

### Detail pesanan operator

![Tampilan Detail pesanan operator](../Images/28-operator-detail.png)

*Rincian item dan form status pengiriman.*
