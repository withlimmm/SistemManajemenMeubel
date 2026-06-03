# 📡 API ENDPOINTS — MEBEL BAROKAH

**Base URL:** `http://192.168.1.24:8000/api`  
**Auth:** Laravel Sanctum (Bearer Token)  
**Format:** JSON (`Content-Type: application/json`)

---

## Ringkasan Endpoint

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/auth/register` | ❌ | Registrasi pelanggan baru |
| POST | `/auth/login` | ❌ | Login dan dapatkan token |
| GET | `/categories` | ❌ | Ambil semua kategori |
| GET | `/categories/{id}` | ❌ | Ambil detail kategori |
| GET | `/products` | ❌ | Ambil semua produk (paginasi) |
| GET | `/products/search` | ❌ | Cari produk berdasarkan keyword |
| GET | `/products/{id}` | ❌ | Ambil detail produk |
| GET | `/categories/{id}/products` | ❌ | Produk per kategori |
| GET | `/user` | ✅ | Profil user yang login |
| POST | `/logout` | ✅ | Logout (hapus token) |
| GET | `/cart` | ✅ | Lihat isi keranjang |
| POST | `/cart` | ✅ | Tambah item ke keranjang |
| PUT | `/cart/{id}` | ✅ | Update kuantitas item keranjang |
| DELETE | `/cart/{id}` | ✅ | Hapus item dari keranjang |
| POST | `/checkout` | ✅ | Proses checkout pesanan |
| GET | `/pesanan` | ✅ | Riwayat pesanan pelanggan |
| POST | `/pesanan/{id}/bukti-transfer` | ✅ | Upload bukti pembayaran |
| GET | `/custom-request` | ✅ | Daftar request custom |
| POST | `/custom-request` | ✅ | Buat request custom baru |

---

## 🔓 PUBLIC ROUTES

### POST `/auth/register`
Mendaftarkan pelanggan baru dan langsung mengembalikan token.

**Request Body:**
```json
{
  "username": "budi123",
  "email": "budi@email.com",
  "password": "secret123",
  "nama_lengkap": "Budi Santoso",
  "no_whatsapp": "081234567890",
  "alamat_lengkap": "Jl. Merdeka No. 1, Jakarta"
}
```

**Response 201 Created:**
```json
{
  "status": "success",
  "message": "Registrasi berhasil",
  "data": {
    "user": {
      "id_user": 5,
      "username": "budi123",
      "email": "budi@email.com",
      "role": "pelanggan",
      "nama_lengkap": "Budi Santoso"
    },
    "pelanggan": {
      "id_pelanggan": 3,
      "id_user": 5,
      "nama_lengkap": "Budi Santoso",
      "no_whatsapp": "081234567890",
      "alamat_lengkap": "Jl. Merdeka No. 1, Jakarta"
    },
    "token": "1|abc123def456..."
  }
}
```

**Response 422 (Validasi Gagal):**
```json
{
  "message": "The username has already been taken.",
  "errors": {
    "username": ["The username has already been taken."]
  }
}
```

---

### POST `/auth/login`
Login dengan username atau email.

**Request Body:**
```json
{
  "login": "budi123",
  "password": "secret123"
}
```

**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Login berhasil",
  "data": {
    "user": {
      "id_user": 5,
      "username": "budi123",
      "email": "budi@email.com",
      "role": "pelanggan",
      "pelanggan": {
        "id_pelanggan": 3,
        "nama_lengkap": "Budi Santoso"
      }
    },
    "token": "2|xyz789..."
  }
}
```

**Response 422 (Salah Kredensial):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "login": ["Kredensial yang diberikan salah."]
  }
}
```

**Response 403 (Admin Login via App):**
```json
{
  "message": "Hanya pelanggan yang dapat login melalui aplikasi ini."
}
```

---

### GET `/categories`
Mengambil semua kategori aktif.

**Response 200 OK:**
```json
{
  "status": "success",
  "data": [
    {
      "id_kategori": 1,
      "nama_kategori": "Kursi",
      "slug": "kursi",
      "deskripsi": "Berbagai jenis kursi berkualitas",
      "is_active": true
    },
    {
      "id_kategori": 2,
      "nama_kategori": "Meja",
      "slug": "meja",
      "deskripsi": null,
      "is_active": true
    }
  ]
}
```

---

### GET `/categories/{id}`
**Response 200 OK:**
```json
{
  "status": "success",
  "data": {
    "id_kategori": 1,
    "nama_kategori": "Kursi",
    "slug": "kursi",
    "deskripsi": "Berbagai jenis kursi berkualitas",
    "is_active": true
  }
}
```

---

### GET `/products`
Mengambil semua produk aktif dengan paginasi.

**Query Parameters:**
| Parameter | Tipe | Default | Keterangan |
|-----------|------|---------|------------|
| `page` | int | 1 | Nomor halaman |
| `per_page` | int | 20 | Jumlah per halaman |

**Response 200 OK:**
```json
{
  "status": "success",
  "data": [
    {
      "id_produk": 1,
      "id_kategori": 1,
      "kode_produk": "KRS-001",
      "nama_produk": "Kursi Tamu Minimalis Jati",
      "deskripsi_produk": "Kursi tamu dari kayu jati pilihan...",
      "kualitas_kayu": "Jati Grade A",
      "dimensi": "60x50x80 cm",
      "berat_kg": "5.00",
      "harga": "2500000.00",
      "stok": 10,
      "gambar_produk": "products/kursi-tamu.jpg",
      "is_active": true
    }
  ]
}
```

---

### GET `/products/search?q={keyword}`
**Query Parameters:**
| Parameter | Tipe | Keterangan |
|-----------|------|------------|
| `q` | string | Keyword pencarian |

**Response 200 OK:** *(format sama dengan `/products`)*

---

### GET `/products/{id}`
**Response 200 OK:**
```json
{
  "status": "success",
  "data": {
    "id_produk": 1,
    "nama_produk": "Kursi Tamu Minimalis Jati",
    "kategori": {
      "id_kategori": 1,
      "nama_kategori": "Kursi"
    },
    "harga": "2500000.00",
    "stok": 10,
    ...
  }
}
```

---

### GET `/categories/{id}/products`
**Response 200 OK:** *(format sama dengan `/products`)*

---

## 🔐 PROTECTED ROUTES (Butuh Token)

> Semua request harus menyertakan header:  
> `Authorization: Bearer {token}`

---

### GET `/user`
Mendapatkan profil user yang sedang login.

**Response 200 OK:**
```json
{
  "status": "success",
  "data": {
    "id_user": 5,
    "username": "budi123",
    "email": "budi@email.com",
    "role": "pelanggan",
    "nama_lengkap": "Budi Santoso",
    "pelanggan": {
      "id_pelanggan": 3,
      "nama_lengkap": "Budi Santoso",
      "no_whatsapp": "081234567890",
      "alamat_lengkap": "Jl. Merdeka No. 1"
    }
  }
}
```

---

### POST `/logout`
**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Logout berhasil"
}
```

---

### GET `/cart`
**Response 200 OK:**
```json
{
  "status": "success",
  "data": [
    {
      "id_keranjang": 1,
      "id_pelanggan": 3,
      "id_produk": 1,
      "kuantitas": 2,
      "produk": {
        "id_produk": 1,
        "nama_produk": "Kursi Tamu Minimalis Jati",
        "harga": "2500000.00",
        "stok": 10,
        "gambar_url": "http://192.168.1.24:8000/storage/products/kursi.jpg"
      }
    }
  ]
}
```

---

### POST `/cart`
**Request Body:**
```json
{
  "id_produk": 1,
  "kuantitas": 2
}
```

**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Produk berhasil ditambahkan ke keranjang",
  "data": {
    "id_keranjang": 1,
    "kuantitas": 2
  }
}
```

**Response 400 (Stok tidak cukup):**
```json
{
  "status": "error",
  "message": "Stok tidak mencukupi. Sisa stok: 3"
}
```

---

### PUT `/cart/{id}`
**Request Body:**
```json
{
  "kuantitas": 5
}
```

**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Kuantitas berhasil diperbarui",
  "data": { ... }
}
```

---

### DELETE `/cart/{id}`
**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Item berhasil dihapus"
}
```

---

### POST `/checkout`
**Request Body:**
```json
{
  "alamat_pengiriman": "Jl. Merdeka No. 5, Jakarta Pusat",
  "catatan_pesanan": "Tolong bungkus dengan rapi"
}
```

**Response 201 Created:**
```json
{
  "status": "success",
  "message": "Checkout berhasil. Menunggu admin menghitung ongkos kirim.",
  "data": {
    "id_pesanan": "ORD-ABC1234567",
    "status_pesanan": "Menunggu Ongkir",
    "total_harga": "5000000.00",
    "grand_total": "5000000.00"
  }
}
```

**Response 400 (Keranjang kosong):**
```json
{
  "status": "error",
  "message": "Keranjang kosong"
}
```

---

### GET `/pesanan`
**Response 200 OK:**
```json
{
  "status": "success",
  "data": [
    {
      "id_pesanan": "ORD-ABC1234567",
      "tgl_pesanan": "2026-06-01T10:00:00.000000Z",
      "total_harga": "5000000.00",
      "ongkos_kirim": "150000.00",
      "grand_total": "5150000.00",
      "status_pesanan": "Menunggu Pembayaran",
      "status_pembayaran": "Belum Bayar",
      "detail_pesanan": [
        {
          "id_produk": 1,
          "nama_produk_snapshot": "Kursi Tamu Minimalis Jati",
          "harga_satuan": "2500000.00",
          "kuantitas": 2,
          "subtotal": "5000000.00",
          "produk": { ... }
        }
      ]
    }
  ]
}
```

---

### POST `/pesanan/{id}/bukti-transfer`
**Request:** `multipart/form-data`

| Field | Tipe | Wajib | Keterangan |
|-------|------|-------|------------|
| `tipe_pembayaran` | string | ✅ | `DP` atau `Pelunasan` |
| `nominal` | numeric | ✅ | Jumlah yang dibayar |
| `bukti_transfer` | file | ✅ | JPEG/PNG, max 2MB |

**Response 200 OK:**
```json
{
  "status": "success",
  "message": "Bukti transfer berhasil diunggah. Menunggu verifikasi admin.",
  "data": {
    "id_pembayaran": 1,
    "id_pesanan": "ORD-ABC1234567",
    "tipe_pembayaran": "DP",
    "nominal": "2575000.00",
    "status_verifikasi": "Menunggu"
  }
}
```

---

### GET `/custom-request`
**Response 200 OK:**
```json
{
  "status": "success",
  "data": [
    {
      "id_request": 1,
      "judul_request": "Lemari Pakaian Custom 3 Pintu",
      "catatan_desain": "Ingin lemari dengan 3 pintu sliding...",
      "status_revisi": "Menunggu Persetujuan",
      "estimasi_harga": null,
      "catatan_admin": null,
      "tgl_request": "2026-06-01T09:00:00.000000Z"
    }
  ]
}
```

---

### POST `/custom-request`
**Request:** `multipart/form-data`

| Field | Tipe | Wajib | Keterangan |
|-------|------|-------|------------|
| `judul_request` | string | ✅ | Judul request (max 255) |
| `catatan_desain` | string | ✅ | Deskripsi detail desain |
| `gambar_referensi` | file | ❌ | JPEG/PNG, max 2MB |

**Response 201 Created:**
```json
{
  "status": "success",
  "message": "Request custom mebel berhasil dikirim. Menunggu admin mereview.",
  "data": {
    "id_request": 2,
    "judul_request": "Lemari Pakaian Custom 3 Pintu",
    "status_revisi": "Menunggu Persetujuan",
    "tgl_request": "2026-06-03T14:00:00.000000Z"
  }
}
```

---

## HTTP Status Code Reference

| Code | Status | Keterangan |
|------|--------|-----------|
| 200 | OK | Request berhasil |
| 201 | Created | Resource berhasil dibuat |
| 400 | Bad Request | Logika bisnis gagal (stok kosong, keranjang kosong) |
| 401 | Unauthorized | Token tidak ada atau tidak valid |
| 403 | Forbidden | Tidak punya hak akses |
| 404 | Not Found | Resource tidak ditemukan |
| 422 | Unprocessable Entity | Validasi input gagal |
| 500 | Server Error | Error internal server |
