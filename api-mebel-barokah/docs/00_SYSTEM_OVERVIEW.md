# 📋 SISTEM MEBEL BAROKAH — OVERVIEW DOKUMENTASI

> **Dokumen ini adalah indeks utama dokumentasi sistem Mebel Barokah. Gunakan file ini sebagai titik awal untuk memahami keseluruhan sistem.**

---

## 🏗️ Arsitektur Sistem

Sistem Mebel Barokah terdiri dari **2 layer utama**:

| Layer | Teknologi | Lokasi |
|-------|-----------|--------|
| **Backend API** | Laravel 11 + Sanctum | `c:/laragon/www/api-mebel-barokah` |
| **Mobile / Web App** | Flutter (Dart) | `f:/Kuliah/Semester 6/Joki Rendi/mebel_online` |

```
┌─────────────────────────────────────────────────────────┐
│                    FLUTTER CLIENT                        │
│           (Android / iOS / Web Browser)                  │
│                                                         │
│  Screens ──► ApiService ──► HTTP Request               │
└──────────────────────┬──────────────────────────────────┘
                       │ REST API (JSON)
                       │ Bearer Token (Sanctum)
                       │ Base URL: http://192.168.1.24:8000/api
                       │
┌──────────────────────▼──────────────────────────────────┐
│              LARAVEL 11 API SERVER                       │
│                                                         │
│  Routes ──► Middleware ──► Controller ──► Model ──► DB  │
│                                                         │
│  Auth: Laravel Sanctum (Token-based)                    │
│  Database: SQLite (dev) / MySQL (prod)                  │
└─────────────────────────────────────────────────────────┘
```

---

## 📁 Daftar Dokumen

| No | File | Deskripsi |
|----|------|-----------|
| 1 | `01_FLOWCHART.md` | Alur proses bisnis sistem (flowchart) |
| 2 | `02_ERD.md` | Entity Relationship Diagram (ERD) |
| 3 | `03_DATABASE_DESIGN.md` | Rancangan basis data lengkap (DDL + Kamus Data) |
| 4 | `04_USE_CASE_DIAGRAM.md` | Use Case Diagram semua aktor |
| 5 | `05_SEQUENCE_DIAGRAM.md` | Sequence Diagram per fitur utama |
| 6 | `06_CLASS_DIAGRAM.md` | Class Diagram (Model + Controller + Service) |
| 7 | `07_ACTIVITY_DIAGRAM.md` | Activity Diagram per proses |
| 8 | `08_API_ENDPOINTS.md` | Daftar lengkap endpoint REST API |
| 9 | `09_UML_COMPONENT.md` | Component & Deployment Diagram |

---

## 🎯 Deskripsi Sistem

**Mebel Barokah** adalah sistem e-commerce berbasis mobile untuk toko furnitur/mebel dengan fitur:

1. **Manajemen Produk** — Produk dikategorikan, ada info kayu, dimensi, stok
2. **Autentikasi** — Register/Login via token Sanctum, role: `admin` & `pelanggan`
3. **Keranjang Belanja** — Tambah, ubah kuantitas, hapus item
4. **Checkout & Pesanan** — Proses order, status pesanan, riwayat
5. **Pembayaran** — Upload bukti transfer, sistem DP & pelunasan
6. **Request Custom** — Pelanggan bisa request desain mebel kustom
7. **Manajemen Stok** — Log keluar/masuk stok otomatis

---

## 👥 Aktor Sistem

| Aktor | Role | Deskripsi |
|-------|------|-----------|
| **Pelanggan** | `pelanggan` | User yang login via aplikasi mobile, bisa browse, beli, bayar |
| **Admin** | `admin` | Pengelola sistem (web admin panel terpisah) |
| **Guest** | *(tidak login)* | Hanya bisa melihat produk & kategori |
| **Sistem** | *(otomatis)* | Proses checkout, log stok, generate ID pesanan |

---

## 🔑 Teknologi Stack

### Backend
- **Framework**: Laravel 11
- **Auth**: Laravel Sanctum (API Token)
- **Database**: SQLite (development)
- **Storage**: Laravel Storage (bukti transfer, gambar produk)
- **Language**: PHP 8.x

### Frontend (Mobile)
- **Framework**: Flutter 3.x
- **Language**: Dart
- **HTTP Client**: `http` package
- **State Management**: StatefulWidget (native)
- **Target Platform**: Android, iOS, Web

---

## 📌 Konvensi Penamaan Database

| Prefix | Deskripsi | Contoh |
|--------|-----------|--------|
| `sys_` | Tabel sistem (user, auth) | `sys_users` |
| `mst_` | Tabel master data | `mst_produk`, `mst_kategori` |
| `trx_` | Tabel transaksi | `trx_pesanan`, `trx_pembayaran` |
