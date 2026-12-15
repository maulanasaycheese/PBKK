# Meet 4 - Student Registration App

Program desktop berbasis WPF untuk mengelola pencatatan data mahasiswa secara sederhana. Aplikasi ini disusun mengikuti materi Hands-On Lab WPF dan mencakup penggunaan berbagai jenis kontrol, penanganan event pada tombol, validasi input, serta kemampuan menambah, menghapus, dan menampilkan data.

**Nama:** Maulana Akbar  
**NRP:** 5025231259

## Fitur Utama

- `TextBox` untuk mengisi NIM dan nama mahasiswa.
- `ComboBox` untuk memilih program studi.
- `RadioButton` untuk menentukan jenis kelamin.
- Tombol `Simpan` untuk menyimpan data, `Reset` untuk mengosongkan form, dan `Hapus Data Terpilih` untuk menghapus entri yang dipilih.
- `ListBox` sebagai tampilan daftar mahasiswa yang sudah tercatat.
- Pengecekan validasi pada setiap kolom wajib sebelum data disimpan.
- Penghitung jumlah mahasiswa yang diperbarui secara otomatis.

## Hasil Pengujian

Pengujian dilakukan terhadap alur validasi form, penyimpanan data, pengosongan form, dan penghapusan data terpilih.

1. Peringatan validasi tampil saat kolom NIM masih kosong.

	![Validasi NIM](../Images/Screenshot%202026-10-07%20004146.png)

2. Form telah terisi dengan data mahasiswa.

	![Form terisi](../Images/Screenshot%202026-10-07%20004529.png)

3. Data tampil pada ListBox, dan penghitung bertambah menjadi dua mahasiswa.

	![Data mahasiswa](../Images/Screenshot%202026-10-07%20004623.png)

4. Notifikasi konfirmasi muncul setelah data tersimpan.

	![Konfirmasi penyimpanan](../Images/Screenshot%202026-10-07%20004741.png)

5. Setelah salah satu data dipilih dan dihapus, jumlah data berkurang sesuai.

	![Data setelah dihapus](../Images/Screenshot%202026-10-07%20004844.png)
