# 🔄 SEQUENCE DIAGRAM — MEBEL BAROKAH

> Sequence diagram menggambarkan interaksi antar objek dalam urutan waktu untuk setiap skenario utama.

> 📁 **Gambar PNG tersedia di:** `docs/images/` — Lihat [`10_UML_DIAGRAMS_VISUAL.md`](10_UML_DIAGRAMS_VISUAL.md) untuk semua diagram dalam format gambar.

| No | Kode | Diagram | File Gambar |
|----|------|---------|-------------|
| 1 | SD01 | Registrasi Akun | `images/sequence_registrasi.png` |
| 2 | SD02 | Login | `images/sequence_login.png` |
| 3 | SD03 | Browse & Lihat Produk | `images/sequence_browse_produk.png` |
| 4 | SD04 | Tambah ke Keranjang | `images/sequence_tambah_keranjang.png` |
| 5 | SD05 | Checkout Pesanan | `images/sequence_checkout.png` |
| 6 | SD06 | Upload Bukti Transfer | `images/sequence_upload_bukti.png` |
| 7 | SD07 | Request Custom Mebel | `images/sequence_request_custom.png` |
| 8 | SD08 | Autentikasi Token Sanctum | `images/sequence_sanctum_auth.png` |

---

## SD01 — Registrasi Akun

```mermaid
sequenceDiagram
    actor Guest as 👤 Guest
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant DB as 🗄️ Database

    Guest->>App: Buka halaman Register
    App->>Guest: Tampilkan form register

    Guest->>App: Isi username, email, password, nama, WA, alamat
    Guest->>App: Tap "Daftar"

    App->>App: Validasi input lokal
    App->>API: POST /api/auth/register {username, email, password, ...}

    API->>API: Validasi request (unique username/email)
    
    alt Validasi Gagal
        API-->>App: 422 Unprocessable {errors}
        App-->>Guest: Tampilkan pesan error
    else Validasi Berhasil
        API->>DB: INSERT INTO sys_users (username, email, password, role='pelanggan')
        DB-->>API: user.id_user
        
        API->>DB: INSERT INTO mst_pelanggan (id_user, nama_lengkap, no_whatsapp, alamat)
        DB-->>API: pelanggan.id_pelanggan
        
        API->>DB: INSERT INTO personal_access_tokens
        DB-->>API: token string
        
        API-->>App: 201 Created {user, pelanggan, token}
        App->>App: Simpan token ke storage
        App-->>Guest: Redirect ke Home ✅
    end
```

---

## SD02 — Login

```mermaid
sequenceDiagram
    actor Pelanggan as 👤 Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant DB as 🗄️ Database

    Pelanggan->>App: Buka halaman Login
    Pelanggan->>App: Isi username/email + password
    Pelanggan->>App: Tap "Masuk"

    App->>API: POST /api/auth/login {login, password}

    API->>DB: SELECT * FROM sys_users WHERE username=? OR email=?
    DB-->>API: user record

    alt User tidak ditemukan atau password salah
        API-->>App: 422 {errors: "Kredensial salah"}
        App-->>Pelanggan: Tampilkan error
    else Role bukan pelanggan
        API-->>App: 403 {message: "Hanya pelanggan..."}
        App-->>Pelanggan: Tampilkan error 403
    else Login Berhasil
        API->>DB: INSERT INTO personal_access_tokens
        DB-->>API: token
        API->>DB: Load mst_pelanggan (eager load)
        DB-->>API: pelanggan data
        API-->>App: 200 OK {user, token}
        App->>App: Simpan token
        App-->>Pelanggan: Redirect ke Home ✅
    end
```

---

## SD03 — Browse & Lihat Produk

```mermaid
sequenceDiagram
    actor Guest as 👤 Guest/Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant DB as 🗄️ Database

    Guest->>App: Buka Home Screen
    App->>API: GET /api/categories

    API->>DB: SELECT * FROM mst_kategori WHERE is_active=1
    DB-->>API: List kategori
    API-->>App: 200 {data: [kategori...]}
    App-->>Guest: Tampilkan grid kategori

    Guest->>App: Klik kategori "Kursi"
    App->>API: GET /api/categories/1/products

    API->>DB: SELECT * FROM mst_produk WHERE id_kategori=1 AND is_active=1
    DB-->>API: List produk
    API-->>App: 200 {data: [produk...]}
    App-->>Guest: Tampilkan daftar produk

    Guest->>App: Klik produk
    App->>API: GET /api/products/{id}

    API->>DB: SELECT * FROM mst_produk p JOIN mst_kategori k ON ...
    DB-->>API: Detail produk
    API-->>App: 200 {data: produk}
    App-->>Guest: Tampilkan halaman detail produk
```

---

## SD04 — Tambah ke Keranjang

```mermaid
sequenceDiagram
    actor Pelanggan as 👤 Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant DB as 🗄️ Database

    Pelanggan->>App: Di halaman detail produk, pilih qty=2
    Pelanggan->>App: Tap "Tambah ke Keranjang"

    App->>API: POST /api/cart {id_produk: 5, kuantitas: 2}
    Note over App,API: Header: Authorization: Bearer {token}

    API->>API: Sanctum middleware validasi token
    API->>DB: Load user + pelanggan

    alt Pelanggan tidak ditemukan
        API-->>App: 404 {message: "Profil pelanggan tidak ditemukan"}
    else
        API->>DB: SELECT * FROM mst_produk WHERE id_produk=5
        DB-->>API: produk (stok=10)

        alt Stok tidak cukup (stok < kuantitas)
            API-->>App: 400 {error: "Stok tidak mencukupi. Sisa: 10"}
            App-->>Pelanggan: Tampilkan error stok
        else
            API->>DB: SELECT * FROM trx_keranjang WHERE id_pelanggan=? AND id_produk=5
            DB-->>API: existing cart item (atau null)

            alt Item sudah ada di keranjang
                API->>DB: UPDATE trx_keranjang SET kuantitas = kuantitas + 2
            else Item baru
                API->>DB: INSERT INTO trx_keranjang (id_pelanggan, id_produk, kuantitas=2)
            end

            DB-->>API: cart item updated/created
            API-->>App: 200 {status: "success", data: cartItem}
            App-->>Pelanggan: ✅ "Produk berhasil ditambahkan ke keranjang"
        end
    end
```

---

## SD05 — Checkout Pesanan

```mermaid
sequenceDiagram
    actor Pelanggan as 👤 Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant DB as 🗄️ Database

    Pelanggan->>App: Buka Keranjang
    App->>API: GET /api/cart
    API->>DB: SELECT keranjang + produk WHERE id_pelanggan=?
    DB-->>API: cart items
    API-->>App: {data: [items...]}
    App-->>Pelanggan: Tampilkan isi keranjang

    Pelanggan->>App: Tap "Checkout"
    App-->>Pelanggan: Form alamat pengiriman
    Pelanggan->>App: Isi alamat + catatan
    Pelanggan->>App: Konfirmasi checkout

    App->>API: POST /api/checkout {alamat_pengiriman, catatan_pesanan}

    API->>DB: BEGIN TRANSACTION

    API->>DB: SELECT keranjang + produk WHERE id_pelanggan=?
    DB-->>API: cart items

    alt Keranjang kosong
        API-->>App: 400 {error: "Keranjang kosong"}
        API->>DB: ROLLBACK
    else
        API->>DB: INSERT trx_pesanan (id_pesanan='ORD-...', status='Menunggu Ongkir')
        DB-->>API: pesanan created

        loop Untuk setiap item di keranjang
            API->>DB: SELECT stok FROM mst_produk WHERE id_produk=?
            DB-->>API: stok saat ini

            alt Stok tidak cukup
                API->>DB: ROLLBACK
                API-->>App: 400 {error: "Stok {produk} tidak mencukupi"}
            else
                API->>DB: INSERT trx_detail_pesanan (id_pesanan, id_produk, qty, harga, subtotal)
                API->>DB: UPDATE mst_produk SET stok = stok - qty
                API->>DB: INSERT trx_stok (tipe='Keluar', jumlah=qty, stok_akhir=newStok)
            end
        end

        API->>DB: UPDATE trx_pesanan SET total_harga=?, grand_total=?
        API->>DB: DELETE FROM trx_keranjang WHERE id_pelanggan=?
        API->>DB: COMMIT

        API-->>App: 201 {status: "success", data: pesanan}
        App-->>Pelanggan: ✅ "Checkout berhasil! Menunggu admin menghitung ongkir."
    end
```

---

## SD06 — Upload Bukti Transfer

```mermaid
sequenceDiagram
    actor Pelanggan as 👤 Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant Storage as 📂 File Storage
    participant DB as 🗄️ Database

    Pelanggan->>App: Buka halaman Riwayat Pesanan
    App->>API: GET /api/pesanan
    API->>DB: SELECT pesanan + detail WHERE id_pelanggan=?
    DB-->>API: list pesanan
    API-->>App: {data: [pesanan...]}
    App-->>Pelanggan: Tampilkan list pesanan

    Pelanggan->>App: Klik pesanan status "Menunggu Pembayaran"
    Pelanggan->>App: Tap "Upload Bukti Transfer"
    App-->>Pelanggan: Form upload

    Pelanggan->>App: Pilih foto dari galeri
    Pelanggan->>App: Isi tipe (DP/Pelunasan) dan nominal
    Pelanggan->>App: Tap "Kirim"

    App->>API: POST /api/pesanan/{id}/bukti-transfer (multipart/form-data)
    Note over App,API: Fields: tipe_pembayaran, nominal, bukti_transfer (file)

    API->>API: Validasi: tipe, nominal, image max 2MB
    API->>DB: Cek pesanan milik pelanggan ini
    DB-->>API: pesanan ditemukan

    API->>Storage: Store file di disk 'public' / folder 'bukti_transfer'
    Storage-->>API: path file tersimpan

    API->>DB: INSERT trx_pembayaran (id_pesanan, tipe, nominal, bukti=path, status='Menunggu')
    DB-->>API: pembayaran record

    API-->>App: 200 {status: "success", data: pembayaran}
    App-->>Pelanggan: ✅ "Bukti transfer diunggah. Menunggu verifikasi admin."
```

---

## SD07 — Request Custom Mebel

```mermaid
sequenceDiagram
    actor Pelanggan as 👤 Pelanggan
    participant App as 📱 Flutter App
    participant API as ⚙️ Laravel API
    participant Storage as 📂 File Storage
    participant DB as 🗄️ Database

    Pelanggan->>App: Buka menu "Request Custom"
    App->>API: GET /api/custom-request
    API->>DB: SELECT * FROM trx_request_model WHERE id_pelanggan=?
    DB-->>API: list request
    API-->>App: {data: [requests...]}
    App-->>Pelanggan: Tampilkan riwayat request

    Pelanggan->>App: Tap "Buat Request Baru"
    App-->>Pelanggan: Form request custom

    Pelanggan->>App: Isi judul + catatan desain
    Pelanggan->>App: (Opsional) Upload gambar referensi
    Pelanggan->>App: Tap "Kirim"

    App->>API: POST /api/custom-request (multipart/form-data)

    API->>API: Validasi: judul (required), catatan (required), gambar (opsional, max 2MB)

    alt Ada gambar referensi
        API->>Storage: Store gambar di folder 'request_custom'
        Storage-->>API: path gambar
    end

    API->>DB: INSERT trx_request_model (id_pelanggan, judul, catatan, file, status='Menunggu Persetujuan')
    DB-->>API: request created

    API-->>App: 201 {status: "success", data: requestModel}
    App-->>Pelanggan: ✅ "Request berhasil dikirim. Admin sedang review."
```

---

## SD08 — Autentikasi Sanctum (Token Flow)

```mermaid
sequenceDiagram
    participant App as 📱 Flutter App
    participant Middleware as 🔐 Sanctum Middleware
    participant Controller as ⚙️ Controller
    participant DB as 🗄️ Database

    App->>Middleware: Request + Header "Authorization: Bearer {token}"
    
    Middleware->>DB: SELECT * FROM personal_access_tokens WHERE token=hash(token)
    DB-->>Middleware: token record (dengan tokenable_type, tokenable_id)

    alt Token tidak ditemukan / expired
        Middleware-->>App: 401 Unauthenticated
    else Token valid
        Middleware->>DB: SELECT * FROM sys_users WHERE id_user=tokenable_id
        DB-->>Middleware: user record (SysUser)
        Middleware->>Controller: Request dilanjutkan + auth()->user() = SysUser

        Controller->>DB: DB query...
        DB-->>Controller: data
        Controller-->>App: 200 Response
    end
```
