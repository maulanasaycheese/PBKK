# Activity Diagram - Checkout dan Pembayaran

```mermaid
flowchart TD
    A[Pembeli membuka katalog] --> B[Pilih menu]
    B --> C[Tambah ke keranjang]
    C --> D{Keranjang kosong?}
    D -->|Ya| A
    D -->|Tidak| E[Checkout]
    E --> F[Isi alamat penerima]
    F --> G{Validasi input dan stok?}
    G -->|Tidak| F
    G -->|Ya| H[Mulai transaksi database]
    H --> I[Kurangi stok]
    I --> J[Simpan pesanan dan item]
    J --> K[Commit transaksi]
    K --> L[Upload bukti pembayaran]
    L --> M{Bukti valid?}
    M -->|Tidak| L
    M -->|Ya| N[Status menunggu verifikasi]
    N --> O[Admin verifikasi]
    O --> P[Status diproses]
    P --> Q[Status dikirim]
    Q --> R[Status selesai]
```
