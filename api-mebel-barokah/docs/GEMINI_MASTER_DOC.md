# 🪑 SISTEM MEBEL BAROKAH — DOKUMENTASI LENGKAP UNTUK AI

> File ini berisi **ringkasan lengkap sistem** untuk dipahami oleh AI/Gemini.  
> Sistem ini adalah **aplikasi e-commerce mebel** berbasis Flutter (mobile) + Laravel (REST API).

---

## 🏗️ ARSITEKTUR UMUM

```
[Flutter Mobile App] ←→ [Laravel REST API] ←→ [Database SQLite/MySQL]
         ↑                      ↑                      ↑
   Dart / Flutter 3       PHP 8 / Laravel 11       10 Tabel Utama
   ApiService.dart        Sanctum Auth Token       Prefix: sys/mst/trx
   Port: --                Port: 8000               
   Base URL: http://192.168.1.24:8000/api
```

**Dua komponen utama:**
1. **Backend API** — Laravel 11 di `c:/laragon/www/api-mebel-barokah`
2. **Mobile App** — Flutter di `f:/Kuliah/Semester 6/Joki Rendi/mebel_online`

---

## 👥 AKTOR & ROLE

| Aktor | Role di DB | Akses |
|-------|-----------|-------|
| Guest | *(tidak login)* | Lihat produk & kategori saja |
| Pelanggan | `role = 'pelanggan'` | Semua fitur customer |
| Admin | `role = 'admin'` | Panel admin (terpisah) |

---

## 🗄️ DATABASE (10 Tabel Utama)

### Konvensi Prefix:
- `sys_` = Tabel sistem (users, auth)
- `mst_` = Master data (referensi)
- `trx_` = Transaksi (data bisnis)

### Struktur Lengkap:

```sql
-- 1. sys_users: Akun login semua user
sys_users (id_user PK, username UNIQUE, email UNIQUE, password, role ENUM[admin|pelanggan], 
           is_active, nama_lengkap, no_whatsapp, bio, foto_profil, deleted_at, ...)

-- 2. mst_kategori: Kategori produk mebel
mst_kategori (id_kategori PK, nama_kategori, slug UNIQUE [auto-generated], deskripsi, is_active)

-- 3. mst_produk: Produk mebel
mst_produk (id_produk PK, id_kategori FK, kode_produk UNIQUE, nama_produk, deskripsi_produk,
            kualitas_kayu, dimensi, berat_kg, harga DECIMAL, stok INT, gambar_produk, is_active)

-- 4. mst_pelanggan: Profil pelanggan (1:1 dengan sys_users)
mst_pelanggan (id_pelanggan PK, id_user FK, nama_lengkap, no_whatsapp, 
               alamat_lengkap, kota, provinsi, kode_pos, foto_profil)

-- 5. trx_keranjang: Keranjang belanja (dihapus saat checkout)
trx_keranjang (id_keranjang PK, id_pelanggan FK, id_produk FK, kuantitas)

-- 6. trx_pesanan: Header pesanan
trx_pesanan (id_pesanan PK VARCHAR "ORD-YYYYMM-NNN", id_pelanggan FK, tgl_pesanan,
             total_harga, ongkos_kirim, grand_total, alamat_pengiriman, catatan_pesanan,
             status_pesanan ENUM[Menunggu Ongkir|Menunggu Pembayaran|Diproses|Dikirim|Selesai|Dibatalkan],
             status_pembayaran ENUM[Belum Bayar|DP|Lunas], jumlah_dp)

-- 7. trx_detail_pesanan: Detail item per pesanan (snapshot harga)
trx_detail_pesanan (id_detail PK, id_pesanan FK, id_produk FK, 
                    nama_produk_snapshot, harga_satuan, kuantitas, subtotal)

-- 8. trx_pembayaran: Riwayat bayar (bisa DP + Pelunasan)
trx_pembayaran (id_pembayaran PK, id_pesanan FK, tipe_pembayaran ENUM[DP|Pelunasan],
                nominal, bukti_transfer, tgl_pembayaran, 
                status_verifikasi ENUM[Menunggu|Diterima|Ditolak], catatan_admin)

-- 9. trx_request_model: Request custom desain mebel
trx_request_model (id_request PK, id_pesanan FK nullable, id_pelanggan FK,
                   judul_request, catatan_desain, file_referensi, estimasi_harga,
                   status_revisi ENUM[Menunggu Persetujuan|Revisi|Disetujui|Ditolak],
                   catatan_admin, tgl_request)

-- 10. trx_stok: Log mutasi stok otomatis
trx_stok (id_stok PK, id_produk FK, tipe_transaksi ENUM[Masuk|Keluar],
          jumlah, stok_akhir, keterangan, id_user FK nullable)
```

### Relasi Database:
```
sys_users (1) ──────────────── (1) mst_pelanggan
mst_kategori (1) ──────────── (N) mst_produk
mst_pelanggan (1) ─────────── (N) trx_keranjang
mst_produk (1) ────────────── (N) trx_keranjang
mst_pelanggan (1) ─────────── (N) trx_pesanan
trx_pesanan (1) ────────────── (N) trx_detail_pesanan
mst_produk (1) ────────────── (N) trx_detail_pesanan
trx_pesanan (1) ────────────── (N) trx_pembayaran
trx_pesanan (1) ────────────── (1) trx_request_model
mst_pelanggan (1) ─────────── (N) trx_request_model
mst_produk (1) ────────────── (N) trx_stok
```

---

## 🔗 REST API ENDPOINTS

**Auth:** Bearer Token (Laravel Sanctum)  
**Base URL:** `http://192.168.1.24:8000/api`

### Public (No Auth):
```
POST /auth/register  → Daftarkan pelanggan baru, return token
POST /auth/login     → Login dengan username/email + password, return token
GET  /categories     → List semua kategori aktif
GET  /categories/:id → Detail satu kategori
GET  /products       → List produk (query: page, per_page)
GET  /products/search?q={keyword} → Cari produk
GET  /products/:id   → Detail satu produk
GET  /categories/:id/products → Produk per kategori
```

### Protected (Butuh Bearer Token):
```
GET  /user                              → Profil user login
POST /logout                            → Logout (hapus token)

GET  /cart                              → Isi keranjang
POST /cart                              → Tambah ke keranjang {id_produk, kuantitas}
PUT  /cart/:id                          → Update kuantitas {kuantitas}
DELETE /cart/:id                        → Hapus dari keranjang

POST /checkout                          → Checkout {alamat_pengiriman, catatan_pesanan}
GET  /pesanan                           → Riwayat pesanan
POST /pesanan/:id/bukti-transfer        → Upload bukti bayar (multipart: tipe_pembayaran, nominal, bukti_transfer)

GET  /custom-request                    → List request custom
POST /custom-request                    → Buat request custom (multipart: judul_request, catatan_desain, gambar_referensi?)
```

---

## ⚙️ LOGIKA BISNIS UTAMA

### 1. Registrasi Otomatis Buat 2 Record:
- `sys_users` (akun login, role=pelanggan)
- `mst_pelanggan` (profil detail)

### 2. Login Restriction:
- Hanya role `pelanggan` yang bisa login via aplikasi mobile
- Admin (role=admin) → error 403

### 3. Proses Checkout (Transaction):
```
BEGIN TRANSACTION
  1. Ambil semua trx_keranjang user
  2. Buat trx_pesanan (status: Menunggu Ongkir)
  3. Loop tiap item:
     a. Cek stok produk
     b. Buat trx_detail_pesanan (simpan snapshot harga & nama)
     c. Kurangi stok di mst_produk
     d. Log trx_stok (tipe=Keluar)
  4. Update total_harga & grand_total di trx_pesanan
  5. DELETE semua trx_keranjang user
COMMIT
```

### 4. Alur Status Pesanan:
```
Menunggu Ongkir → (Admin input ongkir) → Menunggu Pembayaran
Menunggu Pembayaran → (Bayar lunas + verif admin) → Diproses
Diproses → (Admin update) → Dikirim
Dikirim → (Konfirmasi terima) → Selesai
[Mana saja] → (Batalkan) → Dibatalkan
```

### 5. Alur Pembayaran (Dua Tahap):
```
Pelanggan upload bukti DP → Admin verifikasi → status_pembayaran = DP
Pelanggan upload bukti Pelunasan → Admin verifikasi → status_pembayaran = Lunas → Pesanan Diproses
```

### 6. Request Custom Mebel:
```
Pelanggan submit request → status = Menunggu Persetujuan
Admin review:
  → Revisi: pelanggan harus edit & submit ulang
  → Disetujui: admin isi estimasi_harga
  → Ditolak: dengan catatan alasan
```

### 7. Stok Otomatis:
- Stok berkurang otomatis saat checkout berhasil
- Log tersimpan di `trx_stok` dengan `tipe_transaksi = 'Keluar'`
- `id_user = null` berarti dilakukan oleh sistem/mobile

---

## 📱 FLUTTER APP — SCREENS & NAVIGASI

```
WelcomeScreen (landing)
    ├── LoginScreen
    └── RegisterScreen
         └── MainNavigation (Bottom Nav Bar)
              ├── [0] HomeScreen       → Browse kategori + produk
              ├── [1] CartScreen       → Keranjang + checkout
              ├── [2] OrdersScreen     → Riwayat pesanan
              ├── [3] CustomRequestScreen → Form request custom
              └── [4] ProfileScreen    → Profil + logout

ProductDetailScreen (dari HomeScreen)
```

### ApiService Pattern (Flutter):
```dart
// Semua call melewati ApiService static methods
class ApiService {
  static String? _authToken;  // Disimpan setelah login
  
  // Header otomatis tambah Authorization: Bearer {token}
  static Map<String, String> get _headers { ... }
  
  // CRUD methods: get(), post(), put(), delete()
  // Domain methods: getKategori(), getProduk(), addToCart(), checkout(), dll
}
```

---

## 🔐 AUTENTIKASI (Laravel Sanctum)

1. Login/Register → server return `token` (string)
2. Flutter simpan token di `ApiService._authToken`
3. Setiap request protected → kirim `Authorization: Bearer {token}`
4. Laravel Sanctum validasi token via tabel `personal_access_tokens`
5. Logout → delete token dari DB → token tidak berlaku lagi

---

## 📂 FILE STORAGE

| Folder | Isi | Endpoint |
|--------|-----|---------|
| `storage/app/public/products/` | Gambar produk | `GET /storage/products/...` |
| `storage/app/public/bukti_transfer/` | Foto bukti bayar | Upload via multipart |
| `storage/app/public/request_custom/` | Gambar referensi custom | Upload via multipart |

---

## 🛠️ STACK TEKNOLOGI

| Layer | Teknologi | Versi |
|-------|-----------|-------|
| Backend Framework | Laravel | 11.x |
| Auth | Laravel Sanctum | 4.x |
| Language Backend | PHP | 8.x |
| Database (Dev) | SQLite | - |
| Database (Prod) | MySQL | 8.x |
| Mobile Framework | Flutter | 3.x |
| Language Frontend | Dart | 3.x |
| HTTP Client | http package | Dart |
| File Handling | image_picker / http multipart | Flutter |

---

## 📌 CATATAN PENTING

1. **Snapshot harga** — `trx_detail_pesanan.harga_satuan` dan `nama_produk_snapshot` tidak berubah walaupun harga produk diedit kemudian.

2. **Soft Delete** — `sys_users` menggunakan SoftDeletes (kolom `deleted_at`). Data tidak terhapus permanen.

3. **ID Pesanan** — Format: `ORD-202601-001` (prefix ORD + tahun-bulan + nomor urut 3 digit). Bukan auto-increment integer.

4. **Ongkos kirim manual** — Tidak ada kalkulasi otomatis. Admin yang input ongkir setelah checkout.

5. **Dua tabel keranjang/pesanan** — Keranjang (`trx_keranjang`) bersifat sementara dan dihapus saat checkout. Histori ada di `trx_detail_pesanan`.

6. **Token tidak expire** — Sanctum token tidak ada expiry time (konfigurasi default). Hanya expire saat logout.

7. **CORS** — Sudah dikonfigurasi untuk menerima request dari Flutter Web (`--disable-web-security` flag digunakan saat dev).

---

## 📁 INDEKS DOKUMENTASI LENGKAP

| File | Konten |
|------|--------|
| `00_SYSTEM_OVERVIEW.md` | Arsitektur & ringkasan sistem |
| `01_FLOWCHART.md` | Flowchart alur proses (Mermaid) |
| `02_ERD.md` | Entity Relationship Diagram |
| `03_DATABASE_DESIGN.md` | DDL SQL + kamus data lengkap |
| `04_USE_CASE_DIAGRAM.md` | Use Case + spesifikasi |
| `05_SEQUENCE_DIAGRAM.md` | Sequence Diagram per fitur |
| `06_CLASS_DIAGRAM.md` | Class Diagram (Laravel + Flutter) |
| `07_ACTIVITY_DIAGRAM.md` | Activity Diagram per proses |
| `08_API_ENDPOINTS.md` | API Reference + contoh request/response |
| `09_UML_COMPONENT.md` | Component, Deployment, State Machine Diagram |
| `GEMINI_MASTER_DOC.md` | **File ini — Master doc untuk AI** |
