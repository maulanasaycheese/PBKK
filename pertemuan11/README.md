# ShopEase — Meet 11: Deskripsi Tugas dan Tahapan Proyek

**Nama:** Maulana Akbar · **NRP:** 5025231259 · **Kelas:** PBKK D

## Deskripsi Tugas

Tugas Pertemuan 11 melanjutkan aplikasi toko daring **ShopEase** (CodeIgniter 4) yang dibangun pada Pertemuan 10, dengan fokus pada **sistem autentikasi akun**. Pada Meet 10, login masih sangat sederhana; tugas Meet 11 adalah memperluasnya menjadi sistem akun yang lebih lengkap, mencakup:

- Login berbasis **email** (sambil tetap kompatibel dengan akun lama yang masih memakai username).
- Registrasi mandiri untuk pembeli, lengkap dengan **konfirmasi kata sandi** dan validasi agar email/username tidak terdaftar ganda.
- Pemeriksaan **status akun** (aktif/nonaktif) setiap kali pengguna login atau membuka halaman terlindungi.
- Halaman **keamanan akun** agar pengguna bisa mengganti kata sandinya sendiri, disertai mekanisme pembatalan sesi lama begitu kata sandi diganti.
- Pembatasan akses berbasis peran (pembeli, admin, operator) yang tetap diperiksa di sisi server, bukan hanya disembunyikan dari tampilan.

Secara konsep, tugas ini melatih penerapan **autentikasi dan otorisasi** pada arsitektur MVC: bagaimana session, filter (middleware), dan model saling bekerja sama untuk menjaga agar setiap pengguna hanya bisa mengakses apa yang menjadi haknya.

## Tahapan Proyek

1. **Perancangan skema data.** Menambahkan kolom `email` (unik, boleh kosong untuk akun lama), `is_active`, dan `auth_version` pada tabel `users` lewat migration `AddAccountAuthentication`. Kolom `auth_version` dipakai belakangan untuk membatalkan sesi lama saat kata sandi diganti.

2. **Pembaruan model pengguna.** `UserModel` diperbarui agar bisa mencari akun yang masih aktif berdasarkan email, sekaligus memperbarui hash kata sandi dan menaikkan versi autentikasi saat terjadi perubahan.

3. **Implementasi registrasi.** Membuat `Auth::register` (menampilkan form) dan `Auth::attemptRegister` (memvalidasi input, menormalkan email ke huruf kecil, memastikan konfirmasi kata sandi cocok, lalu menyimpan akun pembeli baru).

4. **Implementasi login dan logout.** `Auth::login`/`attemptLogin` mencari akun lewat email atau username, memverifikasi kata sandi dengan `password_verify()`, lalu menyimpan data penting ke session. `Auth::logout` mengakhiri sesi lewat permintaan POST yang dilindungi CSRF.

5. **Pembuatan filter akses.** Menyusun empat filter: `GuestFilter` (menjaga halaman login/registrasi hanya untuk tamu), `AuthFilter` (mengarahkan tamu ke login saat mengakses halaman terlindungi), `RoleFilter` (mengembalikan HTTP 403 bila peran tidak sesuai), dan `AccountSessionFilter` (memeriksa ulang status akun dan versi autentikasi dari database pada setiap permintaan).

6. **Implementasi halaman keamanan akun.** Membuat `Akun::index` dan `Akun::password` agar pengguna bisa melihat identitasnya dan mengganti kata sandi; perubahan ini otomatis menaikkan `auth_version` sehingga sesi-sesi lama di perangkat lain langsung tertolak.

7. **Pengujian dan dokumentasi.** Menjalankan pengujian HTTP untuk registrasi, login ketiga peran, akun nonaktif, kompatibilitas akun lama, percobaan akses lintas peran, logout, dan pembatalan sesi — menghasilkan 61 pemeriksaan regresi yang lulus — lalu menuliskan hasilnya ke `docs/PENGUJIAN.md` dan `docs/hasil-http.txt`, serta melengkapi `docs/INSTALASI.md` dengan akun demo yang baru.

Hasil akhir tahap ini menjadi fondasi akun yang dipakai pada tugas Pertemuan 12.
