# 📊 UML DIAGRAMS VISUAL — MEBEL BAROKAH

> File ini berisi semua diagram UML dalam format gambar (PNG) untuk keperluan dokumentasi skripsi/laporan.
> Semua gambar tersimpan di folder: `docs/images/`

---

## 📁 Daftar Lengkap File Gambar

### 🔷 Sequence Diagrams (8 diagram)

| No | Kode | Nama Diagram | File Gambar |
|----|------|-------------|-------------|
| 1 | SD01 | Registrasi Akun | `images/sequence_registrasi.png` |
| 2 | SD02 | Login | `images/sequence_login.png` |
| 3 | SD03 | Browse & Lihat Produk | `images/sequence_browse_produk.png` |
| 4 | SD04 | Tambah ke Keranjang | `images/sequence_tambah_keranjang.png` |
| 5 | SD05 | Checkout Pesanan | `images/sequence_checkout.png` |
| 6 | SD06 | Upload Bukti Transfer | `images/sequence_upload_bukti.png` |
| 7 | SD07 | Request Custom Mebel | `images/sequence_request_custom.png` |
| 8 | SD08 | Autentikasi Token Sanctum | `images/sequence_sanctum_auth.png` |

### 🔶 Activity Diagrams (7 diagram)

| No | Kode | Nama Diagram | File Gambar |
|----|------|-------------|-------------|
| 1 | AD01 | Registrasi Pelanggan | `images/activity_registrasi.png` |
| 2 | AD02 | Login | `images/activity_login.png` |
| 3 | AD03 | Belanja Produk (Browse → Cart) | `images/activity_belanja.png` |
| 4 | AD04 | Upload Bukti Pembayaran | `images/activity_pembayaran.png` |
| 5 | AD05 | Request Custom Mebel | `images/activity_request_custom.png` |
| 6 | AD06 | Logout | `images/activity_logout.png` |
| 7 | AD07 | Verifikasi Pembayaran (Admin) | `images/activity_admin_verifikasi.png` |
| 8 | — | Checkout Pesanan | `images/activity_checkout.png` |

### 🔵 Class Diagram (1 diagram)

| No | Nama Diagram | File Gambar |
|----|-------------|-------------|
| 1 | Class Diagram Sistem Mebel Barokah | `images/class_diagram.png` |

---

## 🔷 SEQUENCE DIAGRAMS

### Gambar 3.1 — SD01: Sequence Diagram Registrasi Akun

![Sequence Diagram Registrasi](images/sequence_registrasi.png)

**Endpoint:** `POST /api/auth/register`  
**Aktor:** Guest → Aplikasi Flutter → Laravel API → Database  
**Deskripsi:** Alur registrasi akun pelanggan baru. Sistem memvalidasi keunikan username/email, kemudian membuat record di `sys_users`, `mst_pelanggan`, dan `personal_access_tokens`.

---

### Gambar 3.2 — SD02: Sequence Diagram Login

![Sequence Diagram Login](images/sequence_login.png)

**Endpoint:** `POST /api/auth/login`  
**Aktor:** Pelanggan → Aplikasi Flutter → Laravel API → Database  
**Deskripsi:** Alur login. Terdapat dua skenario: *[Kredensial Salah]* mengembalikan 422, dan *[Login Berhasil]* menghasilkan token Sanctum.

---

### Gambar 3.3 — SD03: Sequence Diagram Browse & Lihat Produk

![Sequence Diagram Browse Produk](images/sequence_browse_produk.png)

**Endpoint:** `GET /api/categories` → `GET /api/categories/{id}/products` → `GET /api/products/{id}`  
**Aktor:** Guest/Pelanggan → Aplikasi Flutter → Laravel API → Database  
**Deskripsi:** Alur menjelajah produk mulai dari memilih kategori, melihat daftar produk, hingga membuka detail produk.

---

### Gambar 3.4 — SD04: Sequence Diagram Tambah ke Keranjang

![Sequence Diagram Tambah Keranjang](images/sequence_tambah_keranjang.png)

**Endpoint:** `POST /api/cart`  
**Aktor:** Pelanggan → Aplikasi Flutter → Laravel API → Database  
**Deskripsi:** Alur penambahan produk ke keranjang. Sistem cek stok, lalu *INSERT* (item baru) atau *UPDATE* kuantitas (item sudah ada) di `trx_keranjang`.

---

### Gambar 3.5 — SD05: Sequence Diagram Checkout Pesanan

![Sequence Diagram Checkout](images/sequence_checkout.png)

**Endpoint:** `POST /api/checkout`  
**Aktor:** Pelanggan → Aplikasi Flutter → Laravel API → Database  
**Deskripsi:** Alur checkout dengan database transaction (BEGIN...COMMIT). Membuat `trx_pesanan`, `trx_detail_pesanan`, update stok, catat `trx_stok`, kosongkan keranjang.

---

### Gambar 3.6 — SD06: Sequence Diagram Upload Bukti Transfer

![Sequence Diagram Upload Bukti Transfer](images/sequence_upload_bukti.png)

**Endpoint:** `POST /api/pesanan/{id}/bukti-transfer`  
**Aktor:** Pelanggan → Aplikasi Flutter → Laravel API → File Storage → Database  
**Deskripsi:** Alur upload bukti transfer. File foto disimpan ke storage, record `trx_pembayaran` dibuat status *"Menunggu"* untuk verifikasi admin.

---

### Gambar 3.7 — SD07: Sequence Diagram Request Custom Mebel

![Sequence Diagram Request Custom](images/sequence_request_custom.png)

**Endpoint:** `GET /api/custom-request` & `POST /api/custom-request`  
**Aktor:** Pelanggan → Aplikasi Flutter → Laravel API → File Storage → Database  
**Deskripsi:** Alur pengajuan request custom mebel. Gambar referensi (opsional) disimpan ke storage, kemudian `trx_request_model` dibuat dengan status *"Menunggu Persetujuan"*.

---

### Gambar 3.8 — SD08: Sequence Diagram Autentikasi Token Sanctum

![Sequence Diagram Sanctum Auth](images/sequence_sanctum_auth.png)

**Aktor:** Aplikasi Flutter → Sanctum Middleware → Controller → Database  
**Deskripsi:** Alur validasi token Bearer pada setiap request yang memerlukan autentikasi. Token dicek di tabel `personal_access_tokens`, jika valid request dilanjutkan ke Controller.

---

## 🔶 ACTIVITY DIAGRAMS

### Gambar 3.9 — AD01: Activity Diagram Registrasi Akun

![Activity Diagram Registrasi](images/activity_registrasi.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur registrasi dari input form hingga redirect ke Home. Mencakup validasi field, cek duplikat username/email, dan generate token.

---

### Gambar 3.10 — AD02: Activity Diagram Login

![Activity Diagram Login](images/activity_login.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur login dari input kredensial hingga redirect Home. Validasi server-side termasuk cek kredensial dan role pengguna.

---

### Gambar 3.11 — AD03: Activity Diagram Belanja Produk

![Activity Diagram Belanja](images/activity_belanja.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur lengkap belanja dari browse kategori, lihat detail produk, cek login, pilih kuantitas, tambah ke keranjang, hingga membuka keranjang.

---

### Gambar 3.12 — AD04: Activity Diagram Upload Bukti Pembayaran

![Activity Diagram Pembayaran](images/activity_pembayaran.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur upload bukti transfer dari buka riwayat pesanan, pilih tipe pembayaran, upload foto, validasi file, hingga menunggu verifikasi admin.

---

### Gambar 3.13 — AD05: Activity Diagram Request Custom Mebel

![Activity Diagram Request Custom](images/activity_request_custom.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur pengajuan request custom mebel termasuk upload gambar referensi (opsional) dan validasi file.

---

### Gambar 3.14 — AD06: Activity Diagram Logout

![Activity Diagram Logout](images/activity_logout.png)

**Swimlane:** Pelanggan | Sistem  
**Deskripsi:** Alur logout dengan konfirmasi dialog, penghapusan token dari database dan app storage, kemudian redirect ke Welcome Screen.

---

### Gambar 3.15 — AD07: Activity Diagram Verifikasi Pembayaran (Admin)

![Activity Diagram Admin Verifikasi](images/activity_admin_verifikasi.png)

**Swimlane:** Admin | Sistem  
**Deskripsi:** Alur admin memverifikasi bukti pembayaran. Jika diterima, sistem update status pembayaran (DP/Lunas) dan status pesanan. Jika ditolak, sistem kirim notifikasi ke pelanggan.

---

### Gambar 3.16 — Checkout Pesanan

![Activity Diagram Checkout](images/activity_checkout.png)

**Swimlane:** Pelanggan | Aplikasi Flutter | Sistem  
**Deskripsi:** Alur checkout dari keranjang hingga pembuatan pesanan di database dengan validasi stok.

---

## 🔵 CLASS DIAGRAM

### Gambar 3.17 — Class Diagram Sistem Mebel Barokah

![Class Diagram](images/class_diagram.png)

**Deskripsi:** Class diagram yang menggambarkan seluruh model/entitas sistem beserta atribut, method, dan relasi antar kelas:

| Kelas | Tabel Database | Fungsi |
|-------|---------------|--------|
| `SysUser` | `sys_users` | Data akun login (pelanggan & admin) |
| `MstKategori` | `mst_kategori` | Kategori produk mebel |
| `MstProduk` | `mst_produk` | Data produk mebel |
| `MstPelanggan` | `mst_pelanggan` | Profil pelanggan |
| `TrxKeranjang` | `trx_keranjang` | Keranjang belanja |
| `TrxPesanan` | `trx_pesanan` | Data pesanan |
| `TrxDetailPesanan` | `trx_detail_pesanan` | Detail item pesanan |
| `TrxPembayaran` | `trx_pembayaran` | Riwayat pembayaran |
| `TrxRequestModel` | `trx_request_model` | Request custom mebel |
| `TrxStok` | `trx_stok` | Mutasi stok produk |

**Relasi Utama:**
- `SysUser` **1:1** `MstPelanggan` — Memiliki
- `MstKategori` **1:N** `MstProduk` — Memiliki
- `MstPelanggan` **1:N** `TrxKeranjang` — Memasukkan
- `MstProduk` **1:N** `TrxKeranjang` — Dimasukkan ke
- `MstPelanggan` **1:N** `TrxPesanan` — Melakukan
- `TrxPesanan` **1:N** `TrxDetailPesanan` — Terdiri dari
- `TrxPesanan` **1:N** `TrxPembayaran` — Dibayar dengan
- `MstPelanggan` **1:N** `TrxRequestModel` — Mengajukan

---

## 📝 Template Prompt untuk Regenerasi Diagram

Gunakan template ini kalau ingin membuat ulang atau menambah diagram baru:

### Template Sequence Diagram
```
Buat UML Sequence Diagram gaya skripsi Indonesia untuk alur [NAMA ALUR].
Participant (kiri ke kanan): [Pelanggan] [Aplikasi Flutter] [Laravel API] [File Storage?] [Database]
Endpoint: [METHOD /api/endpoint]
Alur pesan bernomor:
1. [actor A] → [actor B]: "[nama_method()]" [solid/dashed]
2. ...
Alt fragment: [kondisi alternatif]
Caption: "Gambar X.X Sequence Diagram [Nama]"
Gaya: white background, thin black lines, dashed lifelines, activation boxes, UML notation akademik.
```

### Template Activity Diagram (Swimlane)
```
Buat UML Activity Diagram swimlane gaya skripsi Indonesia untuk alur [NAMA ALUR].
Swimlane: [Pelanggan/Admin] | [Sistem]
Alur:
- Start node (filled circle)
- [aktivitas per lane dengan panah kiri/kanan]
- Diamond decision dengan label Ya/Tidak
- End node (circle with ring)
Caption: "Gambar X.X Activity Diagram [Nama]"
Gaya: white background, thin black lines, outer border rectangle, formal academic.
```

### Template Class Diagram
```
Buat UML Class Diagram gaya skripsi Indonesia.
Kelas: [list kelas dengan atribut dan method]
Relasi: [SysUser "1" → "1" MstPelanggan : "Memiliki"]
Caption: "Gambar X.X Class Diagram"
Gaya: white background, class boxes dengan 3 section (nama/atribut/method), thin black lines.
```
