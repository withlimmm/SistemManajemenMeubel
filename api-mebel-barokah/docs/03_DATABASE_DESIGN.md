# 🗄️ RANCANGAN BASIS DATA — DATABASE DESIGN

## Daftar Tabel

| No | Nama Tabel | Prefix | Fungsi |
|----|-----------|--------|--------|
| 1 | `sys_users` | sys | Akun pengguna sistem (admin & pelanggan) |
| 2 | `mst_kategori` | mst | Master kategori produk mebel |
| 3 | `mst_produk` | mst | Master data produk mebel |
| 4 | `mst_pelanggan` | mst | Profil pelanggan (terhubung ke sys_users) |
| 5 | `trx_keranjang` | trx | Keranjang belanja sementara |
| 6 | `trx_pesanan` | trx | Header transaksi pesanan |
| 7 | `trx_detail_pesanan` | trx | Detail item dalam pesanan |
| 8 | `trx_pembayaran` | trx | Riwayat pembayaran (DP & Pelunasan) |
| 9 | `trx_request_model` | trx | Request custom mebel |
| 10 | `trx_stok` | trx | Log mutasi stok produk |
| 11 | `personal_access_tokens` | - | Token autentikasi Sanctum |

---

## 1. Tabel `sys_users`

**Fungsi:** Menyimpan akun login semua pengguna (admin dan pelanggan).

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_user` | INT UNSIGNED | PK, AUTO INCREMENT | ID unik user |
| `username` | VARCHAR(50) | UNIQUE, NOT NULL | Username login |
| `email` | VARCHAR(100) | UNIQUE, NOT NULL | Email login |
| `password` | VARCHAR(255) | NOT NULL | Password ter-hash (bcrypt) |
| `role` | ENUM | NOT NULL | Nilai: `admin`, `pelanggan` |
| `is_active` | BOOLEAN | DEFAULT true | Status aktif akun |
| `last_login_at` | DATETIME | NULL | Waktu login terakhir |
| `nama_lengkap` | VARCHAR(100) | NULL | Nama lengkap user |
| `no_whatsapp` | VARCHAR(20) | NULL | Nomor WhatsApp |
| `bio` | TEXT | NULL | Biografi/deskripsi singkat |
| `foto_profil` | VARCHAR(255) | NULL | Path foto profil di storage |
| `pref_email_alerts` | BOOLEAN | DEFAULT true | Preferensi notif email |
| `pref_push_notif` | BOOLEAN | DEFAULT true | Preferensi push notif |
| `pref_language` | VARCHAR(10) | DEFAULT 'id' | Bahasa preferensi |
| `deleted_at` | DATETIME | NULL | Soft delete timestamp |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE sys_users (
    id_user         INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    username        VARCHAR(50) UNIQUE NOT NULL,
    email           VARCHAR(100) UNIQUE NOT NULL,
    password        VARCHAR(255) NOT NULL,
    role            ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    last_login_at   DATETIME NULL,
    nama_lengkap    VARCHAR(100) NULL,
    no_whatsapp     VARCHAR(20) NULL,
    bio             TEXT NULL,
    foto_profil     VARCHAR(255) NULL,
    pref_email_alerts BOOLEAN DEFAULT TRUE,
    pref_push_notif   BOOLEAN DEFAULT TRUE,
    pref_language     VARCHAR(10) DEFAULT 'id',
    deleted_at      DATETIME NULL,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL
);
```

---

## 2. Tabel `mst_kategori`

**Fungsi:** Master data kategori produk mebel (misalnya: Kursi, Meja, Lemari).

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_kategori` | INT UNSIGNED | PK, AUTO INCREMENT | ID unik kategori |
| `nama_kategori` | VARCHAR(100) | NOT NULL | Nama kategori |
| `slug` | VARCHAR(120) | UNIQUE, NOT NULL | URL-friendly name (auto-generate) |
| `deskripsi` | TEXT | NULL | Deskripsi kategori |
| `is_active` | BOOLEAN | DEFAULT true | Status aktif |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE mst_kategori (
    id_kategori     INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nama_kategori   VARCHAR(100) NOT NULL,
    slug            VARCHAR(120) UNIQUE NOT NULL,
    deskripsi       TEXT NULL,
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL
);
```

---

## 3. Tabel `mst_produk`

**Fungsi:** Master data produk mebel yang dijual.

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_produk` | INT UNSIGNED | PK, AUTO INCREMENT | ID unik produk |
| `id_kategori` | INT UNSIGNED | FK → mst_kategori | Kategori produk |
| `kode_produk` | VARCHAR(20) | UNIQUE, NOT NULL | Kode SKU produk |
| `nama_produk` | VARCHAR(200) | NOT NULL | Nama produk |
| `deskripsi_produk` | TEXT | NULL | Deskripsi lengkap |
| `kualitas_kayu` | VARCHAR(100) | NOT NULL | Jenis/kualitas kayu |
| `dimensi` | VARCHAR(100) | NULL | Format: PxLxT cm |
| `berat_kg` | DECIMAL(8,2) | NULL | Berat dalam kg |
| `harga` | DECIMAL(15,2) | NOT NULL | Harga produk (Rupiah) |
| `stok` | INT | DEFAULT 0 | Jumlah stok tersedia |
| `gambar_produk` | VARCHAR(255) | NULL | Path gambar di storage |
| `is_active` | BOOLEAN | DEFAULT true | Status aktif produk |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE mst_produk (
    id_produk       INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_kategori     INT UNSIGNED NOT NULL,
    kode_produk     VARCHAR(20) UNIQUE NOT NULL,
    nama_produk     VARCHAR(200) NOT NULL,
    deskripsi_produk TEXT NULL,
    kualitas_kayu   VARCHAR(100) NOT NULL,
    dimensi         VARCHAR(100) NULL COMMENT 'Format: PxLxT cm',
    berat_kg        DECIMAL(8,2) NULL,
    harga           DECIMAL(15,2) NOT NULL,
    stok            INT NOT NULL DEFAULT 0,
    gambar_produk   VARCHAR(255) NULL,
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    FOREIGN KEY (id_kategori) REFERENCES mst_kategori(id_kategori) ON DELETE RESTRICT
);
```

---

## 4. Tabel `mst_pelanggan`

**Fungsi:** Profil detail pelanggan, berelasi 1:1 dengan sys_users.

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_pelanggan` | INT UNSIGNED | PK, AUTO INCREMENT | ID unik pelanggan |
| `id_user` | INT UNSIGNED | FK → sys_users | Akun user terhubung |
| `nama_lengkap` | VARCHAR(100) | NOT NULL | Nama lengkap |
| `no_whatsapp` | VARCHAR(20) | NOT NULL | Nomor WhatsApp |
| `alamat_lengkap` | TEXT | NULL | Alamat lengkap |
| `kota` | VARCHAR(50) | NULL | Kota tinggal |
| `provinsi` | VARCHAR(50) | NULL | Provinsi |
| `kode_pos` | VARCHAR(10) | NULL | Kode pos |
| `foto_profil` | VARCHAR(255) | NULL | Path foto profil |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE mst_pelanggan (
    id_pelanggan    INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_user         INT UNSIGNED NOT NULL,
    nama_lengkap    VARCHAR(100) NOT NULL,
    no_whatsapp     VARCHAR(20) NOT NULL,
    alamat_lengkap  TEXT NULL,
    kota            VARCHAR(50) NULL,
    provinsi        VARCHAR(50) NULL,
    kode_pos        VARCHAR(10) NULL,
    foto_profil     VARCHAR(255) NULL,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    FOREIGN KEY (id_user) REFERENCES sys_users(id_user) ON DELETE CASCADE
);
```

---

## 5. Tabel `trx_keranjang`

**Fungsi:** Menyimpan item yang ditambahkan ke keranjang belanja (sementara, dihapus saat checkout).

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_keranjang` | INT UNSIGNED | PK, AUTO INCREMENT | ID unik item keranjang |
| `id_pelanggan` | INT UNSIGNED | FK → mst_pelanggan | Pemilik keranjang |
| `id_produk` | INT UNSIGNED | FK → mst_produk | Produk dalam keranjang |
| `kuantitas` | INT | NOT NULL | Jumlah item |
| `created_at` | DATETIME | AUTO | Waktu ditambahkan |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE trx_keranjang (
    id_keranjang    INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_pelanggan    INT UNSIGNED NOT NULL,
    id_produk       INT UNSIGNED NOT NULL,
    kuantitas       INT NOT NULL DEFAULT 1,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    FOREIGN KEY (id_pelanggan) REFERENCES mst_pelanggan(id_pelanggan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES mst_produk(id_produk) ON DELETE CASCADE
);
```

---

## 6. Tabel `trx_pesanan`

**Fungsi:** Header/master transaksi pesanan. ID pesanan menggunakan format: `ORD-YYYYMM-NNN`.

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_pesanan` | VARCHAR(20) | PK | Format: ORD-202601-001 |
| `id_pelanggan` | INT UNSIGNED | FK → mst_pelanggan | Pemesan |
| `tgl_pesanan` | DATETIME | NOT NULL | Tanggal order dibuat |
| `total_harga` | DECIMAL(15,2) | DEFAULT 0 | Total harga produk (tanpa ongkir) |
| `ongkos_kirim` | DECIMAL(15,2) | DEFAULT 0 | Ongkos kirim (diisi admin) |
| `grand_total` | DECIMAL(15,2) | DEFAULT 0 | total_harga + ongkos_kirim |
| `alamat_pengiriman` | TEXT | NOT NULL | Alamat tujuan pengiriman |
| `catatan_pesanan` | TEXT | NULL | Catatan dari pelanggan |
| `status_pesanan` | ENUM | DEFAULT 'Menunggu Ongkir' | Status order |
| `status_pembayaran` | ENUM | DEFAULT 'Belum Bayar' | Status pembayaran |
| `jumlah_dp` | DECIMAL(15,2) | DEFAULT 0 | Jumlah DP yang dibayar |
| `bukti_pembayaran` | VARCHAR(255) | NULL | Path foto bukti (deprecated - pakai trx_pembayaran) |
| `tgl_pembayaran` | DATETIME | NULL | Tanggal konfirmasi bayar |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

**Nilai ENUM `status_pesanan`:**
| Status | Keterangan |
|--------|-----------|
| `Menunggu Ongkir` | Baru checkout, admin belum hitung ongkir |
| `Menunggu Pembayaran` | Admin sudah set ongkir, menunggu bayar |
| `Diproses` | Pembayaran diterima, pesanan sedang diproses |
| `Dikirim` | Barang sedang dikirim |
| `Selesai` | Barang sudah diterima |
| `Dibatalkan` | Pesanan dibatalkan |

```sql
CREATE TABLE trx_pesanan (
    id_pesanan          VARCHAR(20) PRIMARY KEY,
    id_pelanggan        INT UNSIGNED NOT NULL,
    tgl_pesanan         DATETIME NOT NULL,
    total_harga         DECIMAL(15,2) NOT NULL DEFAULT 0,
    ongkos_kirim        DECIMAL(15,2) NOT NULL DEFAULT 0,
    grand_total         DECIMAL(15,2) NOT NULL DEFAULT 0,
    alamat_pengiriman   TEXT NOT NULL,
    catatan_pesanan     TEXT NULL,
    status_pesanan      ENUM('Menunggu Ongkir','Menunggu Pembayaran','Diproses','Dikirim','Selesai','Dibatalkan') DEFAULT 'Menunggu Ongkir',
    status_pembayaran   ENUM('Belum Bayar','DP','Lunas') DEFAULT 'Belum Bayar',
    jumlah_dp           DECIMAL(15,2) DEFAULT 0,
    bukti_pembayaran    VARCHAR(255) NULL,
    tgl_pembayaran      DATETIME NULL,
    created_at          DATETIME NULL,
    updated_at          DATETIME NULL,
    FOREIGN KEY (id_pelanggan) REFERENCES mst_pelanggan(id_pelanggan) ON DELETE RESTRICT
);
```

---

## 7. Tabel `trx_detail_pesanan`

**Fungsi:** Detail/baris item dalam setiap pesanan. Nama produk disimpan sebagai snapshot (tidak berubah jika produk diedit).

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_detail` | INT UNSIGNED | PK, AUTO INCREMENT | ID detail |
| `id_pesanan` | VARCHAR(20) | FK → trx_pesanan | Pesanan induk |
| `id_produk` | INT UNSIGNED | FK → mst_produk | Produk dipesan |
| `nama_produk_snapshot` | VARCHAR(200) | NULL | Nama produk saat order (snapshot) |
| `harga_satuan` | DECIMAL(15,2) | NOT NULL | Harga saat order |
| `kuantitas` | INT | NOT NULL | Jumlah yang dipesan |
| `subtotal` | DECIMAL(15,2) | NOT NULL | harga_satuan × kuantitas |

> **Catatan:** Kolom `nama_produk_snapshot` dan `harga_satuan` berfungsi sebagai **snapshot** — menyimpan data produk pada saat order dibuat agar tidak berubah jika harga/nama produk diedit.

```sql
CREATE TABLE trx_detail_pesanan (
    id_detail               INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_pesanan              VARCHAR(20) NOT NULL,
    id_produk               INT UNSIGNED NOT NULL,
    nama_produk_snapshot    VARCHAR(200) NULL,
    harga_satuan            DECIMAL(15,2) NOT NULL,
    kuantitas               INT NOT NULL,
    subtotal                DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES trx_pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES mst_produk(id_produk) ON DELETE RESTRICT
);
```

---

## 8. Tabel `trx_pembayaran`

**Fungsi:** Menyimpan setiap pembayaran (bisa DP dulu, lalu pelunasan).

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_pembayaran` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID pembayaran |
| `id_pesanan` | VARCHAR(20) | FK → trx_pesanan | Pesanan terkait |
| `tipe_pembayaran` | ENUM | NOT NULL | Nilai: `DP`, `Pelunasan` |
| `nominal` | DECIMAL(15,2) | NOT NULL | Jumlah uang dibayarkan |
| `bukti_transfer` | VARCHAR(255) | NULL | Path foto bukti di storage |
| `tgl_pembayaran` | DATETIME | NOT NULL | Waktu bayar |
| `status_verifikasi` | ENUM | DEFAULT 'Menunggu' | Status verif admin |
| `catatan_admin` | TEXT | NULL | Catatan dari admin |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE trx_pembayaran (
    id_pembayaran       BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_pesanan          VARCHAR(20) NOT NULL,
    tipe_pembayaran     ENUM('DP','Pelunasan') NOT NULL,
    nominal             DECIMAL(15,2) NOT NULL,
    bukti_transfer      VARCHAR(255) NULL,
    tgl_pembayaran      DATETIME NOT NULL,
    status_verifikasi   ENUM('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
    catatan_admin       TEXT NULL,
    created_at          DATETIME NULL,
    updated_at          DATETIME NULL,
    FOREIGN KEY (id_pesanan) REFERENCES trx_pesanan(id_pesanan) ON DELETE CASCADE
);
```

---

## 9. Tabel `trx_request_model`

**Fungsi:** Request custom desain mebel dari pelanggan.

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_request` | INT UNSIGNED | PK, AUTO INCREMENT | ID request |
| `id_pesanan` | VARCHAR(20) | FK → trx_pesanan, NULL | Pesanan terkait (jika sudah jadi order) |
| `id_pelanggan` | INT UNSIGNED | FK → mst_pelanggan | Pelanggan pembuat request |
| `judul_request` | VARCHAR(255) | NOT NULL | Judul/nama request |
| `catatan_desain` | TEXT | NOT NULL | Deskripsi keinginan desain |
| `file_referensi` | VARCHAR(255) | NULL | Path gambar referensi |
| `estimasi_harga` | DECIMAL(15,2) | NULL | Estimasi harga dari admin |
| `status_revisi` | ENUM | DEFAULT 'Menunggu Persetujuan' | Status proses |
| `catatan_admin` | TEXT | NULL | Feedback dari admin |
| `tgl_request` | DATETIME | NULL | Tanggal request dibuat |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

**Nilai ENUM `status_revisi`:**
| Status | Keterangan |
|--------|-----------|
| `Menunggu Persetujuan` | Request baru, belum diproses admin |
| `Revisi` | Admin minta revisi dari pelanggan |
| `Disetujui` | Request disetujui, siap jadi pesanan |
| `Ditolak` | Request ditolak oleh admin |

```sql
CREATE TABLE trx_request_model (
    id_request      INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_pesanan      VARCHAR(20) NULL,
    id_pelanggan    INT UNSIGNED NOT NULL,
    judul_request   VARCHAR(255) NOT NULL,
    catatan_desain  TEXT NOT NULL,
    file_referensi  VARCHAR(255) NULL,
    estimasi_harga  DECIMAL(15,2) NULL,
    status_revisi   ENUM('Menunggu Persetujuan','Revisi','Disetujui','Ditolak') DEFAULT 'Menunggu Persetujuan',
    catatan_admin   TEXT NULL,
    tgl_request     DATETIME NULL,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    FOREIGN KEY (id_pesanan) REFERENCES trx_pesanan(id_pesanan) ON DELETE SET NULL,
    FOREIGN KEY (id_pelanggan) REFERENCES mst_pelanggan(id_pelanggan) ON DELETE CASCADE
);
```

---

## 10. Tabel `trx_stok`

**Fungsi:** Log mutasi stok produk (masuk/keluar), dicatat otomatis saat checkout.

| Kolom | Tipe Data | Constraint | Keterangan |
|-------|-----------|------------|------------|
| `id_stok` | INT UNSIGNED | PK, AUTO INCREMENT | ID log stok |
| `id_produk` | INT UNSIGNED | FK → mst_produk | Produk terkait |
| `tipe_transaksi` | ENUM | NOT NULL | `Masuk` atau `Keluar` |
| `jumlah` | INT | NOT NULL | Jumlah perubahan stok |
| `stok_akhir` | INT | NOT NULL | Stok setelah perubahan |
| `keterangan` | TEXT | NULL | Keterangan mutasi |
| `id_user` | INT UNSIGNED | FK → sys_users, NULL | User yang mencatat (NULL = sistem/mobile) |
| `created_at` | DATETIME | AUTO | Waktu dibuat |
| `updated_at` | DATETIME | AUTO | Waktu diperbarui |

```sql
CREATE TABLE trx_stok (
    id_stok         INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_produk       INT UNSIGNED NOT NULL,
    tipe_transaksi  ENUM('Masuk','Keluar') NOT NULL,
    jumlah          INT NOT NULL,
    stok_akhir      INT NOT NULL,
    keterangan      TEXT NULL,
    id_user         INT UNSIGNED NULL,
    created_at      DATETIME NULL,
    updated_at      DATETIME NULL,
    FOREIGN KEY (id_produk) REFERENCES mst_produk(id_produk) ON DELETE CASCADE,
    FOREIGN KEY (id_user) REFERENCES sys_users(id_user) ON DELETE SET NULL
);
```

---

## Urutan Pembuatan Tabel (DDL Order)

Urutan harus sesuai dependency foreign key:

```
1. sys_users
2. mst_kategori
3. mst_produk         (→ mst_kategori)
4. mst_pelanggan      (→ sys_users)
5. trx_keranjang      (→ mst_pelanggan, mst_produk)
6. trx_pesanan        (→ mst_pelanggan)
7. trx_detail_pesanan (→ trx_pesanan, mst_produk)
8. trx_pembayaran     (→ trx_pesanan)
9. trx_request_model  (→ trx_pesanan, mst_pelanggan)
10. trx_stok          (→ mst_produk, sys_users)
11. personal_access_tokens (→ polymorphic ke sys_users)
```

---

## Indexing yang Disarankan

```sql
-- Untuk query produk aktif + stok
CREATE INDEX idx_produk_aktif ON mst_produk(is_active, stok);

-- Untuk filter pesanan per pelanggan
CREATE INDEX idx_pesanan_pelanggan ON trx_pesanan(id_pelanggan, created_at DESC);

-- Untuk log stok per produk
CREATE INDEX idx_stok_produk ON trx_stok(id_produk, created_at DESC);

-- Untuk keranjang per pelanggan
CREATE INDEX idx_keranjang_pelanggan ON trx_keranjang(id_pelanggan);
```
