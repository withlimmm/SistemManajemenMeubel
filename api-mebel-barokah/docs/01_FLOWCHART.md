# 📊 FLOWCHART — ALUR PROSES BISNIS MEBEL BAROKAH

## 1. Alur Registrasi & Login

```mermaid
flowchart TD
    A([🚀 Buka Aplikasi]) --> B{Sudah punya akun?}
    
    B -->|Belum| C[Halaman Register]
    C --> D[Isi Form: username, email, password, nama, WA, alamat]
    D --> E{Validasi Input}
    E -->|Gagal| F[Tampilkan Error] --> D
    E -->|Berhasil| G[POST /auth/register]
    G --> H[Buat SysUser role=pelanggan]
    H --> I[Buat MstPelanggan]
    I --> J[Generate Sanctum Token]
    J --> K[Simpan Token di App]
    K --> L([🏠 Halaman Home])
    
    B -->|Sudah| M[Halaman Login]
    M --> N[Isi username/email + password]
    N --> O[POST /auth/login]
    O --> P{Cek Kredensial}
    P -->|Salah| Q[Error: Kredensial salah] --> M
    P -->|Bukan pelanggan| R[Error 403: Hanya pelanggan]
    P -->|Berhasil| S[Return Token]
    S --> K
```

---

## 2. Alur Browse Produk

```mermaid
flowchart TD
    A([🏠 Home]) --> B[GET /categories]
    B --> C[Tampilkan Kategori]
    C --> D{User klik kategori?}
    D -->|Ya| E[GET /categories/:id/products]
    D -->|Tidak| F[GET /products]
    E --> G[Tampilkan Daftar Produk]
    F --> G
    G --> H{User klik produk?}
    H -->|Ya| I[GET /products/:id]
    I --> J[Halaman Detail Produk]
    J --> K{Aksi user?}
    K -->|Tambah ke Keranjang| L{Sudah login?}
    K -->|Kembali| G
    L -->|Belum| M[Redirect Login]
    L -->|Sudah| N[POST /cart]
    N --> O{Stok cukup?}
    O -->|Tidak| P[Error: Stok tidak mencukupi]
    O -->|Ya| Q[Item masuk keranjang ✅]
    
    G --> R[🔍 Search Bar]
    R --> S[GET /products/search?q=keyword]
    S --> G
```

---

## 3. Alur Keranjang & Checkout

```mermaid
flowchart TD
    A([🛒 Buka Keranjang]) --> B[GET /cart]
    B --> C[Tampilkan Item Keranjang]
    C --> D{Aksi?}
    D -->|Update qty| E[PUT /cart/:id]
    E --> F{Stok cukup?}
    F -->|Tidak| G[Error Stok]
    F -->|Ya| C
    D -->|Hapus item| H[DELETE /cart/:id]
    H --> C
    D -->|Checkout| I{Keranjang kosong?}
    I -->|Ya| J[Error: Keranjang kosong]
    I -->|Tidak| K[Isi Alamat Pengiriman]
    K --> L[POST /checkout]
    L --> M[Buat TrxPesanan: status=Menunggu Ongkir]
    M --> N{Loop: Tiap item keranjang}
    N --> O{Stok cukup?}
    O -->|Tidak| P[Rollback + Error]
    O -->|Ya| Q[Buat TrxDetailPesanan]
    Q --> R[Kurangi stok mst_produk]
    R --> S[Log TrxStok: tipe=Keluar]
    S --> N
    N -->|Selesai| T[Update total_harga pesanan]
    T --> U[Hapus semua keranjang]
    U --> V[✅ Checkout Berhasil]
    V --> W[Notif: Menunggu admin hitung ongkir]
```

---

## 4. Alur Pembayaran

```mermaid
flowchart TD
    A([📋 Lihat Pesanan]) --> B[GET /pesanan]
    B --> C[List Pesanan dengan Status]
    C --> D{Status pesanan?}
    D -->|Menunggu Ongkir| E[Tunggu Admin Update Ongkir]
    D -->|Menunggu Pembayaran| F[Halaman Upload Bukti]
    D -->|Diproses/Dikirim/Selesai| G[Info Status Saja]
    D -->|Dibatalkan| H[Pesanan Dibatalkan]
    
    F --> I[Pilih Tipe: DP / Pelunasan]
    I --> J[Isi Nominal]
    J --> K[Upload Foto Bukti Transfer]
    K --> L[POST /pesanan/:id/bukti-transfer]
    L --> M[Buat TrxPembayaran: status=Menunggu]
    M --> N[✅ Upload Berhasil]
    N --> O[Menunggu Verifikasi Admin]
    O --> P{Admin verifikasi?}
    P -->|Diterima| Q[Update status_verifikasi=Diterima]
    P -->|Ditolak| R[Update status_verifikasi=Ditolak]
    Q --> S{Cek total pembayaran}
    S -->|Sudah Lunas| T[Update status_pembayaran=Lunas]
    S -->|Baru DP| U[Update status_pembayaran=DP]
```

---

## 5. Alur Request Custom Mebel

```mermaid
flowchart TD
    A([🛋️ Menu Request Custom]) --> B{Sudah login?}
    B -->|Tidak| C[Redirect Login]
    B -->|Ya| D[Halaman Form Request]
    D --> E[Isi Judul Request]
    E --> F[Isi Catatan Desain]
    F --> G{Ada gambar referensi?}
    G -->|Ya| H[Upload Gambar JPG/PNG max 2MB]
    G -->|Tidak| I
    H --> I[POST /custom-request]
    I --> J[Buat TrxRequestModel]
    J --> K[status=Menunggu Persetujuan]
    K --> L[✅ Request Terkirim]
    L --> M[Notif: Admin sedang review]
    M --> N{Admin review?}
    N -->|Disetujui| O[status=Disetujui + estimasi_harga diisi]
    N -->|Revisi| P[status=Revisi + catatan_admin]
    N -->|Ditolak| Q[status=Ditolak + catatan_admin]
    O --> R[Pelanggan terima estimasi]
    P --> S[Pelanggan revisi request]
    S --> I
```

---

## 6. Alur Lengkap Sistem (Master Flow)

```mermaid
flowchart LR
    subgraph CLIENT["📱 Flutter Client"]
        A1[Welcome Screen]
        A2[Login/Register]
        A3[Home Screen]
        A4[Product Detail]
        A5[Cart Screen]
        A6[Orders Screen]
        A7[Custom Request]
        A8[Profile Screen]
    end

    subgraph API["⚙️ Laravel API"]
        B1[Auth Controller]
        B2[Produk Controller]
        B3[Cart Controller]
        B4[Checkout Controller]
        B5[Custom Order Controller]
    end

    subgraph DB["🗄️ Database"]
        C1[(sys_users)]
        C2[(mst_kategori)]
        C3[(mst_produk)]
        C4[(mst_pelanggan)]
        C5[(trx_keranjang)]
        C6[(trx_pesanan)]
        C7[(trx_detail_pesanan)]
        C8[(trx_pembayaran)]
        C9[(trx_request_model)]
        C10[(trx_stok)]
    end

    A1 --> A2
    A2 --> B1 --> C1
    B1 --> C4
    A3 --> B2 --> C2
    B2 --> C3
    A4 --> B3 --> C5
    A5 --> B4 --> C6
    B4 --> C7
    B4 --> C10
    A6 --> B4 --> C8
    A7 --> B5 --> C9
```
