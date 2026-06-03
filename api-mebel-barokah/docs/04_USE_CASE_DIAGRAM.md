# 🎭 USE CASE DIAGRAM — MEBEL BAROKAH

## Aktor Sistem

| Aktor | Deskripsi |
|-------|-----------|
| **Guest** | Pengunjung yang belum login |
| **Pelanggan** | User yang sudah login dengan role `pelanggan` |
| **Admin** | Pengelola sistem dengan role `admin` |
| **Sistem** | Proses otomatis (generate ID, log stok, dll) |

---

## Use Case Diagram Lengkap

```
╔══════════════════════════════════════════════════════════════════════╗
║                    SISTEM MEBEL BAROKAH                             ║
║                                                                      ║
║  ┌──────────────────────────────────────────────────────────────┐   ║
║  │                   <<sistem>>                                  │   ║
║  │                                                               │   ║
║  │   AUTENTIKASI                                                 │   ║
║  │   ● UC01 - Registrasi Akun                                   │   ║
║  │   ● UC02 - Login                                             │   ║
║  │   ● UC03 - Logout                                            │   ║
║  │   ● UC04 - Lihat Profil                                      │   ║
║  │                                                               │   ║
║  │   PRODUK & KATEGORI                                           │   ║
║  │   ● UC05 - Lihat Semua Kategori                              │   ║
║  │   ● UC06 - Lihat Produk per Kategori                         │   ║
║  │   ● UC07 - Cari Produk                                       │   ║
║  │   ● UC08 - Lihat Detail Produk                               │   ║
║  │                                                               │   ║
║  │   KERANJANG                                                   │   ║
║  │   ● UC09 - Tambah ke Keranjang                               │   ║
║  │   ● UC10 - Lihat Isi Keranjang                               │   ║
║  │   ● UC11 - Update Kuantitas Item                             │   ║
║  │   ● UC12 - Hapus Item dari Keranjang                         │   ║
║  │                                                               │   ║
║  │   PESANAN & PEMBAYARAN                                        │   ║
║  │   ● UC13 - Checkout Pesanan                                  │   ║
║  │   ● UC14 - Lihat Riwayat Pesanan                             │   ║
║  │   ● UC15 - Upload Bukti Transfer                             │   ║
║  │                                                               │   ║
║  │   CUSTOM ORDER                                                │   ║
║  │   ● UC16 - Buat Request Custom Mebel                         │   ║
║  │   ● UC17 - Lihat Status Request Custom                       │   ║
║  │                                                               │   ║
║  │   ADMIN (Panel Terpisah)                                      │   ║
║  │   ● UC18 - Kelola Produk (CRUD)                              │   ║
║  │   ● UC19 - Kelola Kategori (CRUD)                            │   ║
║  │   ● UC20 - Verifikasi Pembayaran                             │   ║
║  │   ● UC21 - Update Status Pesanan                             │   ║
║  │   ● UC22 - Review Request Custom                             │   ║
║  │   ● UC23 - Kelola Stok                                       │   ║
║  │                                                               │   ║
║  │   SISTEM OTOMATIS                                             │   ║
║  │   ● UC24 - Generate ID Pesanan                               │   ║
║  │   ● UC25 - Log Mutasi Stok                                   │   ║
║  │   ● UC26 - Hapus Keranjang setelah Checkout                  │   ║
║  └──────────────────────────────────────────────────────────────┘   ║
║                                                                      ║
║  👤 GUEST ────────► UC01, UC02, UC05, UC06, UC07, UC08             ║
║  👤 PELANGGAN ─────► UC03, UC04, UC05-UC17                         ║
║  👤 ADMIN ─────────► UC18-UC23                                      ║
║  🤖 SISTEM ────────► UC24, UC25, UC26                               ║
╚══════════════════════════════════════════════════════════════════════╝
```

---

## Detail Use Case per Aktor

### 👤 Guest (Tidak Login)

```mermaid
flowchart LR
    Guest(["👤 Guest"])
    UC01["UC01\nRegistrasi Akun"]
    UC02["UC02\nLogin"]
    UC05["UC05\nLihat Kategori"]
    UC06["UC06\nLihat Produk\nper Kategori"]
    UC07["UC07\nCari Produk"]
    UC08["UC08\nLihat Detail\nProduk"]

    Guest --> UC01
    Guest --> UC02
    Guest --> UC05
    Guest --> UC06
    Guest --> UC07
    Guest --> UC08
```

### 👤 Pelanggan (Sudah Login)

```mermaid
flowchart LR
    Pelanggan(["👤 Pelanggan"])
    
    subgraph AUTH["🔐 Autentikasi"]
        UC03["UC03 Logout"]
        UC04["UC04 Lihat Profil"]
    end
    
    subgraph PRODUK["🛋️ Produk"]
        UC05["UC05 Lihat Kategori"]
        UC06["UC06 Produk per Kategori"]
        UC07["UC07 Cari Produk"]
        UC08["UC08 Detail Produk"]
    end
    
    subgraph CART["🛒 Keranjang"]
        UC09["UC09 Tambah ke Keranjang"]
        UC10["UC10 Lihat Keranjang"]
        UC11["UC11 Update Kuantitas"]
        UC12["UC12 Hapus Item"]
    end
    
    subgraph ORDER["📦 Pesanan"]
        UC13["UC13 Checkout"]
        UC14["UC14 Riwayat Pesanan"]
        UC15["UC15 Upload Bukti Transfer"]
    end
    
    subgraph CUSTOM["🎨 Custom"]
        UC16["UC16 Request Custom"]
        UC17["UC17 Status Custom"]
    end

    Pelanggan --> AUTH
    Pelanggan --> PRODUK
    Pelanggan --> CART
    Pelanggan --> ORDER
    Pelanggan --> CUSTOM
```

### 👤 Admin

```mermaid
flowchart LR
    Admin(["👤 Admin"])

    subgraph PRODUK_ADMIN["🛋️ Kelola Produk"]
        UC18["UC18 CRUD Produk"]
        UC19["UC19 CRUD Kategori"]
        UC23["UC23 Kelola Stok"]
    end

    subgraph ORDER_ADMIN["📦 Kelola Pesanan"]
        UC20["UC20 Verifikasi Pembayaran"]
        UC21["UC21 Update Status Pesanan"]
    end

    subgraph CUSTOM_ADMIN["🎨 Kelola Custom"]
        UC22["UC22 Review Request Custom"]
    end

    Admin --> PRODUK_ADMIN
    Admin --> ORDER_ADMIN
    Admin --> CUSTOM_ADMIN
```

---

## Tabel Spesifikasi Use Case

### UC01 — Registrasi Akun

| Atribut | Detail |
|---------|--------|
| **ID** | UC01 |
| **Nama** | Registrasi Akun Pelanggan |
| **Aktor** | Guest |
| **Trigger** | Guest klik tombol "Daftar" |
| **Pre-kondisi** | Guest belum memiliki akun |
| **Post-kondisi** | Akun dibuat, token dihasilkan, user otomatis login |
| **Main Flow** | 1. Guest buka halaman register → 2. Isi form (username, email, password, nama, WA, alamat) → 3. Validasi input → 4. Sistem buat SysUser + MstPelanggan → 5. Generate token → 6. Redirect Home |
| **Alt Flow** | A1: Username/email sudah terdaftar → tampilkan error |
| **Endpoint** | `POST /api/auth/register` |

### UC02 — Login

| Atribut | Detail |
|---------|--------|
| **ID** | UC02 |
| **Nama** | Login Pelanggan |
| **Aktor** | Guest |
| **Trigger** | Guest klik tombol "Masuk" |
| **Pre-kondisi** | Guest sudah memiliki akun |
| **Post-kondisi** | Token tersimpan di aplikasi, masuk ke Home |
| **Main Flow** | 1. Guest isi username/email + password → 2. POST /auth/login → 3. Validasi kredensial → 4. Cek role = pelanggan → 5. Return token → 6. Simpan token → 7. Redirect Home |
| **Alt Flow** | A1: Kredensial salah → error 422; A2: Role admin → error 403 |
| **Endpoint** | `POST /api/auth/login` |

### UC09 — Tambah ke Keranjang

| Atribut | Detail |
|---------|--------|
| **ID** | UC09 |
| **Nama** | Tambah Produk ke Keranjang |
| **Aktor** | Pelanggan |
| **Pre-kondisi** | Pelanggan sudah login, produk tersedia |
| **Post-kondisi** | Item ditambahkan/diperbarui di keranjang |
| **Main Flow** | 1. Pilih produk → 2. Input kuantitas → 3. Tap "Tambah" → 4. POST /cart → 5. Cek stok → 6. Tambah ke trx_keranjang |
| **Alt Flow** | A1: Stok tidak cukup → error; A2: Sudah ada di keranjang → tambah kuantitas |
| **Endpoint** | `POST /api/cart` |

### UC13 — Checkout Pesanan

| Atribut | Detail |
|---------|--------|
| **ID** | UC13 |
| **Nama** | Proses Checkout |
| **Aktor** | Pelanggan, Sistem |
| **Pre-kondisi** | Pelanggan login, keranjang tidak kosong |
| **Post-kondisi** | Pesanan dibuat, keranjang dikosongkan, stok berkurang |
| **Main Flow** | 1. Buka keranjang → 2. Tap Checkout → 3. Isi alamat → 4. POST /checkout → 5. Sistem validasi stok → 6. Buat TrxPesanan → 7. Buat TrxDetailPesanan → 8. Kurangi stok → 9. Log TrxStok → 10. Hapus keranjang |
| **Alt Flow** | A1: Keranjang kosong → error; A2: Stok tidak cukup → rollback |
| **Endpoint** | `POST /api/checkout` |
