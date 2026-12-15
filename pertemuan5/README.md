# Meet 5 - Student Registration Manager dengan MVVM

**Nama**  : Maulana Akbar
**NRP**   : 5025231259

Meet 5 melanjutkan aplikasi registrasi mahasiswa yang dibangun pada Meet 4. Fitur-fitur inti tidak diubah, tetapi susunan kodenya dirapikan dengan menerapkan pola **Model-View-ViewModel (MVVM)**. Tujuannya agar kode lebih rapi dan mudah dirawat, sementara relasi antara form, data mahasiswa, dan proses CRUD tetap berjalan seperti sebelumnya.

## Fokus Meet 5

Fokus tugas ini adalah menerapkan MVVM pada aplikasi WPF, dengan pembagian tanggung jawab sebagai berikut:

1. **View** (`MainWindow.xaml`) hanya bertugas menampilkan UI dan melakukan binding data.
2. **ViewModel** menangani state form, validasi, pencarian, dan command.
3. **Model** mendefinisikan struktur data mahasiswa.
4. **Repository** bertindak sebagai lapisan penyimpanan data sementara.
5. **RelayCommand** menjembatani tombol pada XAML dengan aksi di ViewModel, tanpa perlu event handler di code-behind.

Alur kerja aplikasi secara ringkas:

\`\`\`text
Pengguna
    |
    v
MainWindow.xaml
    |  Data Binding dan ICommand
    v
MahasiswaViewModel
    |
    +--> MahasiswaRepository
    |        |
    |        v
    |    Mahasiswa Model
    |
    +--> Validasi dan notifikasi
\`\`\`

## Fitur Aplikasi

- Mengisi NIM, nama mahasiswa, program studi, dan jenis kelamin.
- Menampilkan seluruh data lewat \`DataGrid\`.
- Menyimpan data mahasiswa baru.
- Memilih baris pada tabel untuk menampilkan ulang isinya di form.
- Memperbarui data terpilih melalui tombol \`Update\`.
- Menghapus data disertai konfirmasi.
- Mengosongkan kembali isian form (Reset).
- Mencari data berdasarkan NIM, nama, atau program studi.
- Validasi terhadap seluruh input wajib.
- Penghitung otomatis jumlah mahasiswa yang tersimpan.
- Tampilan antarmuka dengan skema warna ungu-cyan, dibuat berbeda dari contoh referensi.

## Penjelasan Struktur MVVM

Pada Meet 5, tampilan, data, dan logika dipisahkan dengan jelas mengikuti pola MVVM.

### Model

\`Models/Mahasiswa.cs\` merepresentasikan satu data mahasiswa, mencakup NIM, nama, program studi, dan jenis kelamin, serta menyediakan fungsi pencarian sederhana.

### View

\`MainWindow.xaml\` memuat seluruh elemen tampilan seperti \`TextBox\`, \`ComboBox\`, \`DataGrid\`, dan \`Button\`. Tidak ada logika CRUD yang ditulis langsung di XAML.

### ViewModel

\`ViewModels/MahasiswaViewModel.cs\` menjadi pusat logika aplikasi: mengelola properti form lewat \`INotifyPropertyChanged\`, menyiapkan data untuk \`DataGrid\`, menjalankan validasi, operasi CRUD, pencarian, serta penghitung data.

\`ViewModels/RelayCommand.cs\` mengimplementasikan \`ICommand\` agar tombol pada UI bisa langsung memanggil method di ViewModel melalui binding.

### Repository

\`Data/MahasiswaRepository.cs\` memisahkan operasi terhadap koleksi data dari ViewModel. Untuk saat ini data masih disimpan di memory, sesuai cakupan praktikum. Jika suatu saat dibutuhkan, database SQL bisa ditambahkan tanpa harus mengubah bagian tampilan.

### Code-behind

\`MainWindow.xaml.cs\` hanya bertugas membuat instance \`MahasiswaRepository\` dan menjadikan \`MahasiswaViewModel\` sebagai \`DataContext\`. Dengan begitu, code-behind tidak menyimpan logika bisnis apa pun.

## Struktur Project

\`\`\`text
Meet 5/
├── README.md
├── Images/
│   ├── 1.png
│   ├── 2.png
│   ├── 3.png
│   ├── 4.png
│   ├── 5.png
│   ├── 6.png
│   └── 7.png
└── StudentRegistrationApp/
    ├── App.xaml
    ├── App.xaml.cs
    ├── MainWindow.xaml
    ├── MainWindow.xaml.cs
    ├── Data/
    │   └── MahasiswaRepository.cs
    ├── Models/
    │   └── Mahasiswa.cs
    ├── ViewModels/
    │   ├── MahasiswaViewModel.cs
    │   └── RelayCommand.cs
    └── StudentRegistrationApp.csproj
\`\`\`

## Dokumentasi Uji Coba
<img width="1468" height="1050" alt="student_registration_mockup_ungu_cyan" src="https://github.com/user-attachments/assets/ade55049-90b5-40aa-9454-861b8c21a0ce" />
