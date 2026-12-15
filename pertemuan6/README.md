# Meet 6 - Student Registration Manager dengan SQL Server dan WPF

**Nama**  : Maulana Akbar  
**NRP**   : 5025231259

Pada pertemuan keenam ini, aplikasi **Student Registration Manager** yang dibangun di Meet 5 dikembangkan lebih lanjut dengan mengganti media penyimpanan data, dari yang semula hanya disimpan di memori, kini terhubung langsung ke **SQL Server** melalui **ADO.NET (`Microsoft.Data.SqlClient`)**. Pengerjaannya dibagi ke dalam dua tahap besar: **Hands-On Lab 1** yang berfokus pada perancangan serta pengujian database di SQL Server Management Studio (SSMS), dan **Hands-On Lab 2** yang menghubungkan aplikasi desktop WPF dengan database tersebut. Selain itu, tampilan aplikasi juga disegarkan dengan skema warna dan gaya kartu yang baru.

## Yang Dikerjakan di Meet 6

1. **Hands-On Lab 1 (SQL Server & SSMS):**
   - Menyiapkan database `StudentRegistrationDB` pada instance `localhost\SQLEXPRESS`.
   - Membuat dua tabel yang saling berelasi dengan pola **1:N** (`Programs` dan `Students`), lengkap dengan `PRIMARY KEY`, `FOREIGN KEY`, `UNIQUE`, dan `DEFAULT`.
   - Mengisi data awal berupa 5 program studi beserta 5 mahasiswa, kemudian menambahkan 3 mahasiswa baru hingga totalnya menjadi 8 data.
   - Memverifikasi integritas data dengan mencoba memasukkan `ProgramId` yang tidak valid (uji `FOREIGN KEY`) dan `NIM` yang kembar (uji `UNIQUE`).
   - Berlatih menulis query `INNER JOIN`, `WHERE`, `COUNT`, dan `GROUP BY`.
2. **Hands-On Lab 2 (WPF & ADO.NET):**
   - Memanfaatkan paket NuGet `Microsoft.Data.SqlClient` sebagai penghubung ke SQL Server.
   - Mengambil hasil `INNER JOIN` dari database memakai kombinasi `SqlConnection`, `SqlCommand`, dan `SqlDataReader`.
   - Menyajikan data pada `DataGrid`, dilengkapi tombol **Refresh Data**, indikator status koneksi, serta penanganan error melalui `try-catch`.
   - Menuntaskan **Mini Challenge** dengan menampilkan kolom tambahan **Alamat** dan **Dibuat**, sekaligus menghitung total mahasiswa secara langsung dari database lewat `SELECT COUNT(*)`.

Alur data pada aplikasi ini dapat digambarkan sebagai berikut:

```text
SQL Server (StudentRegistrationDB)
    |  INNER JOIN Programs & Students + SELECT COUNT(*)
    v
MahasiswaRepository (ADO.NET / Microsoft.Data.SqlClient)
    |  SqlConnection -> SqlCommand -> SqlDataReader
    v
Models (Mahasiswa & ProgramStudi)
    |  List<Mahasiswa> & total count
    v
MainWindow.xaml (DataGrid, Refresh Data, Status & Total)
```

## Struktur Database

Database `StudentRegistrationDB` terdiri atas dua tabel yang berelasi satu ke banyak (`1:N`):

- **`Programs`**: menampung data induk program studi (`ProgramId` sebagai PK, `ProgramCode` bersifat UNIQUE, `ProgramName`, `IsActive`, `CreatedAt`).
- **`Students`**: menampung data mahasiswa (`StudentId` sebagai PK, `NIM` bersifat UNIQUE, `Name`, `ProgramId` sebagai FK yang mengacu ke `Programs`, `BirthDate`, `Address`, `PhoneNumber`, `CreatedAt`, `UpdatedAt`).

## Struktur Project

```text
Meet 6/
├── README.md
├── Database/
│   └── StudentRegistrationDB.sql
├── Images/
│   ├── 1.png
│   ├── 2.png
│   ├── 3.png
│   ├── 4.png
│   ├── 5.png
│   └── 6.png
└── StudentRegistrationApp/
    ├── App.xaml
    ├── App.xaml.cs
    ├── MainWindow.xaml
    ├── MainWindow.xaml.cs
    ├── Data/
    │   └── MahasiswaRepository.cs
    ├── Models/
    │   ├── Mahasiswa.cs
    │   └── ProgramStudi.cs
    └── StudentRegistrationApp.csproj
```

## Cara Menjalankan

1. Jalankan script `Database/StudentRegistrationDB.sql` di SSMS pada instance `localhost\SQLEXPRESS`.
2. Jalankan aplikasi WPF melalui terminal:
   ```powershell
   dotnet run --project "Meet 6\StudentRegistrationApp\StudentRegistrationApp.csproj"
   ```

## Dokumentasi Uji Coba

### 1. Koneksi SQL Server Berhasil di SSMS

![Koneksi SSMS ke localhost SQLEXPRESS](Images/1.png)

### 2. Database `StudentRegistrationDB` pada Object Explorer

![Database StudentRegistrationDB](Images/2.png)

### 3. Isi Tabel `Programs` dan Tabel `Students`

![Tabel Programs dan Students](Images/3.png)

### 4. Pengujian Constraint (`FOREIGN KEY` dan `UNIQUE`)

![Pengujian constraint ditolak oleh SQL Server](Images/4.png)

### 5. Hasil Query `INNER JOIN` (8 Data Mahasiswa)

![Hasil query JOIN 8 data mahasiswa](Images/5.png)

### 6. Aplikasi WPF Menampilkan Data dari SQL Server dengan Tampilan Baru

![Aplikasi WPF Student Registration Manager dengan SQL Server](Images/6.png)
