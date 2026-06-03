# 🔗 ERD — ENTITY RELATIONSHIP DIAGRAM

## ERD Lengkap (Notation Crow's Foot)

```mermaid
erDiagram
    SYS_USERS {
        int id_user PK
        string username UK
        string email UK
        string password
        enum role "admin|pelanggan"
        boolean is_active
        datetime last_login_at
        string nama_lengkap
        string no_whatsapp
        text bio
        string foto_profil
        boolean pref_email_alerts
        boolean pref_push_notif
        string pref_language
        datetime deleted_at
        datetime created_at
        datetime updated_at
    }

    MST_PELANGGAN {
        int id_pelanggan PK
        int id_user FK
        string nama_lengkap
        string no_whatsapp
        text alamat_lengkap
        string kota
        string provinsi
        string kode_pos
        string foto_profil
        datetime created_at
        datetime updated_at
    }

    MST_KATEGORI {
        int id_kategori PK
        string nama_kategori
        string slug UK
        text deskripsi
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    MST_PRODUK {
        int id_produk PK
        int id_kategori FK
        string kode_produk UK
        string nama_produk
        text deskripsi_produk
        string kualitas_kayu
        string dimensi
        decimal berat_kg
        decimal harga
        int stok
        string gambar_produk
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    TRX_KERANJANG {
        int id_keranjang PK
        int id_pelanggan FK
        int id_produk FK
        int kuantitas
        datetime created_at
        datetime updated_at
    }

    TRX_PESANAN {
        string id_pesanan PK "Format: ORD-YYYYMM-NNN"
        int id_pelanggan FK
        datetime tgl_pesanan
        decimal total_harga
        decimal ongkos_kirim
        decimal grand_total
        text alamat_pengiriman
        text catatan_pesanan
        enum status_pesanan "Menunggu Ongkir|Menunggu Pembayaran|Diproses|Dikirim|Selesai|Dibatalkan"
        enum status_pembayaran "Belum Bayar|DP|Lunas"
        decimal jumlah_dp
        string bukti_pembayaran
        datetime tgl_pembayaran
        datetime created_at
        datetime updated_at
    }

    TRX_DETAIL_PESANAN {
        int id_detail PK
        string id_pesanan FK
        int id_produk FK
        string nama_produk_snapshot
        decimal harga_satuan
        int kuantitas
        decimal subtotal
    }

    TRX_PEMBAYARAN {
        int id_pembayaran PK
        string id_pesanan FK
        enum tipe_pembayaran "DP|Pelunasan"
        decimal nominal
        string bukti_transfer
        datetime tgl_pembayaran
        enum status_verifikasi "Menunggu|Diterima|Ditolak"
        text catatan_admin
        datetime created_at
        datetime updated_at
    }

    TRX_REQUEST_MODEL {
        int id_request PK
        string id_pesanan FK
        int id_pelanggan FK
        string judul_request
        text catatan_desain
        string file_referensi
        decimal estimasi_harga
        enum status_revisi "Menunggu Persetujuan|Revisi|Disetujui|Ditolak"
        text catatan_admin
        datetime tgl_request
        datetime created_at
        datetime updated_at
    }

    TRX_STOK {
        int id_stok PK
        int id_produk FK
        enum tipe_transaksi "Masuk|Keluar"
        int jumlah
        int stok_akhir
        text keterangan
        int id_user FK
        datetime created_at
        datetime updated_at
    }

    PERSONAL_ACCESS_TOKENS {
        int id PK
        string tokenable_type
        int tokenable_id
        string name
        string token UK
        text abilities
        datetime last_used_at
        datetime expires_at
        datetime created_at
        datetime updated_at
    }

    %% ── Relasi ──
    SYS_USERS ||--o| MST_PELANGGAN : "memiliki profil"
    SYS_USERS ||--o{ PERSONAL_ACCESS_TOKENS : "punya token"
    SYS_USERS ||--o{ TRX_STOK : "mencatat stok"

    MST_KATEGORI ||--o{ MST_PRODUK : "memiliki produk"

    MST_PELANGGAN ||--o{ TRX_KERANJANG : "punya keranjang"
    MST_PELANGGAN ||--o{ TRX_PESANAN : "membuat pesanan"
    MST_PELANGGAN ||--o{ TRX_REQUEST_MODEL : "mengajukan custom"

    MST_PRODUK ||--o{ TRX_KERANJANG : "ada di keranjang"
    MST_PRODUK ||--o{ TRX_DETAIL_PESANAN : "ada di detail pesanan"
    MST_PRODUK ||--o{ TRX_STOK : "dicatat stok-nya"

    TRX_PESANAN ||--o{ TRX_DETAIL_PESANAN : "berisi detail"
    TRX_PESANAN ||--o{ TRX_PEMBAYARAN : "memiliki pembayaran"
    TRX_PESANAN ||--o| TRX_REQUEST_MODEL : "terkait custom order"
```

---

## Penjelasan Relasi

| Relasi | Tipe | Keterangan |
|--------|------|------------|
| `sys_users` → `mst_pelanggan` | 1:1 | Satu user memiliki satu profil pelanggan |
| `mst_kategori` → `mst_produk` | 1:N | Satu kategori memiliki banyak produk |
| `mst_pelanggan` → `trx_keranjang` | 1:N | Satu pelanggan memiliki banyak item keranjang |
| `mst_produk` → `trx_keranjang` | 1:N | Satu produk bisa di banyak keranjang |
| `mst_pelanggan` → `trx_pesanan` | 1:N | Satu pelanggan memiliki banyak pesanan |
| `trx_pesanan` → `trx_detail_pesanan` | 1:N | Satu pesanan memiliki banyak detail item |
| `mst_produk` → `trx_detail_pesanan` | 1:N | Satu produk bisa di banyak detail pesanan |
| `trx_pesanan` → `trx_pembayaran` | 1:N | Satu pesanan bisa memiliki beberapa pembayaran (DP + Pelunasan) |
| `trx_pesanan` → `trx_request_model` | 1:1 | Satu pesanan memiliki satu custom request (opsional) |
| `mst_pelanggan` → `trx_request_model` | 1:N | Satu pelanggan bisa buat banyak custom request |
| `mst_produk` → `trx_stok` | 1:N | Satu produk memiliki banyak log stok |
| `sys_users` → `trx_stok` | 1:N | Satu user (admin) bisa catat banyak mutasi stok |

---

## Diagram Konseptual (Sederhana)

```
[sys_users] ──(1:1)──► [mst_pelanggan]
                              │
                    ┌─────────┼─────────┐
                    │         │         │
                  (1:N)     (1:N)     (1:N)
                    │         │         │
           [trx_keranjang] [trx_pesanan] [trx_request_model]
                    │         │
                  (N:1)     (1:N)
                    │         │
           [mst_produk]  [trx_detail_pesanan]
                │              │
              (1:N)          (N:1)
                │              │
           [trx_stok]    [mst_produk]

[mst_kategori] ──(1:N)──► [mst_produk]

[trx_pesanan] ──(1:N)──► [trx_pembayaran]
```
