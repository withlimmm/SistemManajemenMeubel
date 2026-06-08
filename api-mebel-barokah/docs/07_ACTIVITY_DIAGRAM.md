# 🔄 ACTIVITY DIAGRAM — MEBEL BAROKAH

> Activity Diagram menggambarkan alur aktivitas/langkah dalam setiap proses bisnis.

> 📁 **Gambar PNG tersedia di:** `docs/images/` — Lihat [`10_UML_DIAGRAMS_VISUAL.md`](10_UML_DIAGRAMS_VISUAL.md) untuk semua diagram dalam format gambar.

| No | Kode | Diagram | File Gambar |
|----|------|---------|-------------|
| 1 | AD01 | Registrasi Akun | `images/activity_registrasi.png` |
| 2 | AD02 | Login | `images/activity_login.png` |
| 3 | AD03 | Belanja Produk (Browse → Cart) | `images/activity_belanja.png` |
| 4 | AD04 | Upload Bukti Pembayaran | `images/activity_pembayaran.png` |
| 5 | AD05 | Request Custom Mebel | `images/activity_request_custom.png` |
| 6 | AD06 | Logout | `images/activity_logout.png` |
| 7 | AD07 | Verifikasi Pembayaran (Admin) | `images/activity_admin_verifikasi.png` |
| 8 | — | Checkout Pesanan | `images/activity_checkout.png` |

---

## AD01 — Aktivitas Registrasi Pelanggan

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A[Buka Aplikasi]
    A --> B[Pilih Daftar Akun]
    B --> C[/Input: username, email, password\nnama lengkap, no WA, alamat/]
    C --> D{Semua field\ndiisi?}
    D -->|Tidak| E[Tampilkan validasi field kosong]
    E --> C
    D -->|Ya| F{Format email\nvalid?}
    F -->|Tidak| G[Tampilkan: Format email salah]
    G --> C
    F -->|Ya| H{Password\n≥ 6 karakter?}
    H -->|Tidak| I[Tampilkan: Password terlalu pendek]
    I --> C
    H -->|Ya| J[Kirim ke POST /auth/register]
    J --> K{Username/email\nsudah terdaftar?}
    K -->|Ya| L[Tampilkan: Data sudah ada]
    L --> C
    K -->|Tidak| M[Buat SysUser]
    M --> N[Buat MstPelanggan]
    N --> O[Generate Token Sanctum]
    O --> P[Simpan token di App]
    P --> Q[Redirect ke Home]
    Q --> End([⚫ Selesai])
```

---

## AD02 — Aktivitas Login

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A[Buka Halaman Login]
    A --> B[/Input: username atau email\ndan password/]
    B --> C[Kirim POST /auth/login]
    C --> D{User ditemukan?}
    D -->|Tidak| E[Tampilkan: Kredensial salah]
    E --> B
    D -->|Ya| F{Password\ncocok?}
    F -->|Tidak| E
    F -->|Ya| G{Role = pelanggan?}
    G -->|Tidak (admin)| H[Tampilkan Error 403:\nHanya pelanggan]
    G -->|Ya| I[Generate Token Baru]
    I --> J[Simpan Token di App]
    J --> K[Redirect ke Home]
    K --> End([⚫ Selesai])
```

---

## AD03 — Aktivitas Belanja (Browse → Cart → Checkout)

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A[Buka Home Screen]
    A --> B[Load Kategori + Produk]
    B --> C[Pilih Kategori / Semua Produk]
    C --> D[Lihat Daftar Produk]
    D --> E{Cari produk?}
    E -->|Ya| F[Search produk]
    F --> D
    E -->|Tidak| G[Klik Produk]
    G --> H[Lihat Detail Produk]
    H --> I{Stok tersedia?}
    I -->|Tidak| J[Tampilkan: Stok habis]
    J --> D
    I -->|Ya| K{Sudah login?}
    K -->|Tidak| L[Redirect Login]
    L --> M[Login] --> N[Kembali ke Detail Produk]
    N --> K
    K -->|Ya| O[Pilih Kuantitas]
    O --> P[Tap Tambah ke Keranjang]
    P --> Q{Cek Stok}
    Q -->|Tidak cukup| R[Error: Stok tidak mencukupi]
    R --> O
    Q -->|Cukup| S{Item sudah ada\ndi keranjang?}
    S -->|Ya| T[Tambah kuantitas existing]
    S -->|Tidak| U[Buat item baru di keranjang]
    T --> V[✅ Berhasil ditambahkan]
    U --> V
    V --> W{Lanjut belanja?}
    W -->|Ya| D
    W -->|Tidak| X[Buka Keranjang]
    X --> Y[Review item keranjang]
    Y --> Z{Edit keranjang?}
    Z -->|Update qty| AA[Update kuantitas]
    AA --> Y
    Z -->|Hapus item| AB[Hapus dari keranjang]
    AB --> Y
    Z -->|Tidak| AC[Tap Checkout]
    AC --> AD[/Input Alamat Pengiriman\n+ Catatan/]
    AD --> AE[Konfirmasi Checkout]
    AE --> AF[POST /checkout]
    AF --> AG{Proses\nberhasil?}
    AG -->|Tidak| AH[Tampilkan error]
    AH --> AD
    AG -->|Ya| AI[✅ Pesanan dibuat]
    AI --> AJ[Keranjang dikosongkan]
    AJ --> End([⚫ Selesai])
```

---

## AD04 — Aktivitas Pembayaran

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A[Buka Riwayat Pesanan]
    A --> B[Load GET /pesanan]
    B --> C[Lihat Status Pesanan]
    C --> D{Status pesanan?}
    D -->|Menunggu Ongkir| E[Tunggu Admin Input Ongkir]
    E --> End1([⚫ Selesai — Menunggu])
    D -->|Menunggu Pembayaran| F[Tap Upload Bukti Transfer]
    D -->|Diproses/Dikirim/Selesai| G[Tampilkan Info Status]
    G --> End2([⚫ Selesai])
    D -->|Dibatalkan| H[Tampilkan: Pesanan Dibatalkan]
    H --> End3([⚫ Selesai])
    
    F --> I[/Pilih Tipe: DP / Pelunasan/]
    I --> J[/Input Nominal Pembayaran/]
    J --> K[/Pilih Foto Bukti Transfer\ndari Galeri/]
    K --> L{File valid?\nJPG/PNG max 2MB}
    L -->|Tidak| M[Tampilkan: File tidak valid]
    M --> K
    L -->|Ya| N[Tap Kirim]
    N --> O[POST /pesanan/:id/bukti-transfer]
    O --> P[Simpan file ke storage]
    P --> Q[Buat record TrxPembayaran\nstatus=Menunggu]
    Q --> R[✅ Upload berhasil]
    R --> S[Menunggu Verifikasi Admin]
    S --> T{Admin verifikasi?}
    T -->|Diterima| U[status_verifikasi = Diterima]
    U --> V{Cek total bayar}
    V -->|Lunas| W[Update status_pembayaran = Lunas]
    V -->|Baru DP| X[Update status_pembayaran = DP]
    T -->|Ditolak| Y[status_verifikasi = Ditolak]
    Y --> Z[Notif ke pelanggan untuk upload ulang]
    W --> End4([⚫ Selesai])
    X --> End5([⚫ Selesai - Perlu Pelunasan])
    Z --> F
```

---

## AD05 — Aktivitas Request Custom Mebel

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A{Sudah login?}
    A -->|Tidak| B[Redirect Login]
    B --> C[Login] --> A
    A -->|Ya| D[Buka Menu Request Custom]
    D --> E[Load GET /custom-request]
    E --> F[Tampilkan Riwayat Request]
    F --> G{Buat request baru?}
    G -->|Tidak| End1([⚫ Selesai])
    G -->|Ya| H[Buka Form Request]
    H --> I[/Input Judul Request/]
    I --> J[/Input Catatan Desain\ndeskripsi mebel yang diinginkan/]
    J --> K{Upload gambar\nreferensi?}
    K -->|Ya| L[/Pilih Gambar dari Galeri/]
    L --> M{File valid?\nJPG/PNG max 2MB}
    M -->|Tidak| N[Tampilkan error]
    N --> L
    M -->|Ya| O[Tap Kirim]
    K -->|Tidak| O
    O --> P[POST /custom-request]
    P --> Q[Simpan file referensi\nje storage jika ada]
    Q --> R[Buat TrxRequestModel\nstatus=Menunggu Persetujuan]
    R --> S[✅ Request terkirim]
    S --> T[Menunggu Admin Review]
    T --> U{Keputusan Admin?}
    U -->|Disetujui| V[status = Disetujui]
    V --> W[Admin isi estimasi_harga]
    W --> X[Pelanggan lihat estimasi]
    X --> End2([⚫ Selesai])
    U -->|Revisi| Y[status = Revisi]
    Y --> Z[Admin isi catatan_admin]
    Z --> AA[Pelanggan revisi request]
    AA --> H
    U -->|Ditolak| AB[status = Ditolak]
    AB --> AC[Tampilkan alasan penolakan]
    AC --> End3([⚫ Selesai])
```

---

## AD06 — Aktivitas Logout

```mermaid
flowchart TD
    Start([⚪ Mulai]) --> A[Buka Profil]
    A --> B[Tap Logout]
    B --> C{Konfirmasi\nlogout?}
    C -->|Batal| D[Kembali ke Profil]
    D --> End1([⚫ Selesai])
    C -->|Ya| E[POST /api/logout]
    E --> F[Hapus token dari DB\npersonal_access_tokens]
    F --> G[Hapus token dari App Storage]
    G --> H[Redirect ke Welcome Screen]
    H --> End2([⚫ Selesai])
```

---

## AD07 — Aktivitas Admin: Verifikasi Pembayaran

```mermaid
flowchart TD
    Start([⚪ Mulai Admin]) --> A[Lihat List Pembayaran Menunggu]
    A --> B[Pilih Satu Pembayaran]
    B --> C[Lihat Detail: nominal, tipe, bukti foto]
    C --> D[Buka/Zoom foto bukti transfer]
    D --> E{Keputusan?}
    E -->|Diterima| F[Tap Terima]
    F --> G[Update trx_pembayaran:\nstatus_verifikasi = Diterima]
    G --> H{Tipe = Pelunasan?}
    H -->|Ya| I[Update trx_pesanan:\nstatus_pembayaran = Lunas]
    I --> J[Update status_pesanan = Diproses]
    H -->|Tidak (DP)| K[Update trx_pesanan:\nstatus_pembayaran = DP]
    J --> End1([⚫ Selesai])
    K --> End2([⚫ Selesai])
    E -->|Ditolak| L[Tap Tolak]
    L --> M[/Input catatan penolakan/]
    M --> N[Update trx_pembayaran:\nstatus_verifikasi = Ditolak, catatan=...]
    N --> O[Notif ke pelanggan]
    O --> End3([⚫ Selesai])
```
