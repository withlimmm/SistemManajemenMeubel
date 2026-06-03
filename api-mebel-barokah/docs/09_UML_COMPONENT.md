# 🏗️ UML COMPONENT & DEPLOYMENT DIAGRAM — MEBEL BAROKAH

## 1. Component Diagram

```mermaid
flowchart TB
    subgraph FLUTTER["📱 Flutter Application"]
        direction TB
        subgraph SCREENS["Screens Layer"]
            WS[WelcomeScreen]
            LS[LoginScreen]
            RS[RegisterScreen]
            HS[HomeScreen]
            PDS[ProductDetailScreen]
            CS[CartScreen]
            OS[OrdersScreen]
            CRS[CustomRequestScreen]
            PS[ProfileScreen]
            MN[MainNavigation]
        end

        subgraph SERVICES["Services Layer"]
            AS[ApiService]
            MAS[MockApiService]
        end

        subgraph MODELS_FL["Models Layer (Dart)"]
            KAT[Kategori Model]
            PRD[Produk Model]
            CI[CartItem Model]
            PES[Pesanan Model]
        end

        subgraph CORE["Core"]
            CFG[ApiConfig\nbaseUrl]
        end

        SCREENS --> SERVICES
        SERVICES --> MODELS_FL
        SERVICES --> CORE
    end

    subgraph BACKEND["⚙️ Laravel API Backend"]
        direction TB
        subgraph ROUTES["Routes Layer"]
            API_R[api.php\nRoute definitions]
        end

        subgraph MIDDLEWARE["Middleware"]
            SM[Sanctum Auth Middleware]
            CM[CORS Middleware]
        end

        subgraph CONTROLLERS["Controllers Layer"]
            ATC[AuthController]
            PRC[ProdukController]
            CRC[CartController]
            CHC[CheckoutController]
            COC[CustomOrderController]
        end

        subgraph MODELS_PHP["Models Layer (PHP/Eloquent)"]
            SU[SysUser]
            MK[MstKategori]
            MP[MstProduk]
            MPL[MstPelanggan]
            TK[TrxKeranjang]
            TP[TrxPesanan]
            TDP[TrxDetailPesanan]
            TPB[TrxPembayaran]
            TRM[TrxRequestModel]
            TS[TrxStok]
        end

        API_R --> MIDDLEWARE
        MIDDLEWARE --> CONTROLLERS
        CONTROLLERS --> MODELS_PHP
    end

    subgraph DATABASE["🗄️ SQLite / MySQL Database"]
        direction TB
        T1[(sys_users)]
        T2[(mst_kategori)]
        T3[(mst_produk)]
        T4[(mst_pelanggan)]
        T5[(trx_keranjang)]
        T6[(trx_pesanan)]
        T7[(trx_detail_pesanan)]
        T8[(trx_pembayaran)]
        T9[(trx_request_model)]
        T10[(trx_stok)]
        T11[(personal_access_tokens)]
    end

    subgraph STORAGE["📂 File Storage"]
        FS1[/products/ - Gambar produk]
        FS2[/bukti_transfer/ - Bukti bayar]
        FS3[/request_custom/ - Gambar referensi]
    end

    FLUTTER <-->|"HTTP REST API\nJSON + Bearer Token"| BACKEND
    MODELS_PHP --> DATABASE
    CONTROLLERS --> STORAGE
```

---

## 2. Deployment Diagram

```mermaid
flowchart TB
    subgraph DEVICE_MOBILE["📱 Mobile Device\n(Android / iOS)"]
        APP["Flutter App\n(APK / IPA)"]
    end

    subgraph DEVICE_WEB["💻 Web Browser"]
        WEB["Flutter Web\n(Compiled JS)"]
    end

    subgraph SERVER["🖥️ Development Server\n(Windows - Laragon)"]
        subgraph LARAGON["Laragon Stack"]
            APACHE["Apache HTTP Server\nPort: 80"]
            PHP["PHP 8.x\n+ Artisan Serve :8000"]
            MYSQL["MySQL Database\n(Production)"]
            SQLITE["SQLite File\n(Development)"]
        end

        subgraph LARAVEL_APP["Laravel Application"]
            LA["api-mebel-barokah/\npublic/index.php"]
            STORAGE2["storage/app/public/\nFile Storage"]
        end

        APACHE --> LA
        PHP --> LA
        LA --> MYSQL
        LA --> SQLITE
        LA --> STORAGE2
    end

    subgraph FLUTTER_DEV["⚙️ Flutter Development"]
        FD["Flutter SDK\nDart Compiler"]
        CHROME["Chrome Browser\n(Web Testing)"]
    end

    APP -->|"HTTP\n192.168.1.24:8000/api"| PHP
    WEB -->|"HTTP\n192.168.1.24:8000/api"| PHP
    CHROME -->|"HTTP\nlocalhost:8000/api"| PHP
    FD --> APP
    FD --> WEB
    FD --> CHROME
```

---

## 3. Package Diagram (Laravel)

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/                    ← API Controllers (Pelanggan)
│   │   │   ├── AuthController      ← Register, Login, Logout, Profile
│   │   │   ├── ProdukController    ← Browse produk & kategori
│   │   │   ├── CartController      ← Kelola keranjang
│   │   │   ├── CheckoutController  ← Checkout & riwayat pesanan
│   │   │   └── CustomOrderController ← Request custom mebel
│   │   ├── Admin/                  ← Admin Controllers (panel terpisah)
│   │   └── Auth/
│   │       └── AuthController      ← Web auth (admin login)
│   └── Middleware/
│
├── Models/
│   ├── SysUser.php                 ← Authenticatable + SoftDeletes + Sanctum
│   ├── MstKategori.php             ← Auto-slug, relasi produk
│   ├── MstProduk.php               ← Produk mebel, scopes, accessors
│   ├── MstPelanggan.php            ← Profil pelanggan
│   ├── TrxKeranjang.php            ← Keranjang belanja
│   ├── TrxPesanan.php              ← Header pesanan, generate ID
│   ├── TrxDetailPesanan.php        ← Detail item pesanan
│   ├── TrxPembayaran.php           ← Riwayat pembayaran
│   ├── TrxRequestModel.php         ← Custom order request
│   └── TrxStok.php                 ← Log mutasi stok
│
database/
├── migrations/                     ← 17 file migration
├── seeders/                        ← Data awal (kategori, produk, admin)
└── factories/

routes/
├── api.php                         ← Semua route API
└── web.php                         ← Route admin panel (jika ada)
```

---

## 4. Package Diagram (Flutter)

```
lib/
├── main.dart                       ← Entry point, routing app
│
├── core/
│   └── api_config.dart             ← Base URL konfigurasi
│
├── models/                         ← Data models (Dart classes)
│   ├── kategori.dart               ← fromJson/toJson
│   ├── produk.dart                 ← fromJson/toJson
│   ├── cart_item.dart              ← fromJson/toJson
│   └── pesanan.dart                ← fromJson/toJson
│
├── services/                       ← API communication layer
│   ├── api_service.dart            ← HTTP client (get, post, put, delete)
│   └── mock_api_service.dart       ← Mock untuk testing tanpa server
│
└── screens/                        ← UI Layer
    ├── welcome_screen.dart         ← Splash/landing page
    ├── login_screen.dart           ← Form login
    ├── register_screen.dart        ← Form registrasi
    ├── main_navigation.dart        ← Bottom navigation bar
    ├── home_screen.dart            ← Beranda + kategori + produk
    ├── product_detail_screen.dart  ← Detail produk + add to cart
    ├── cart_screen.dart            ← Keranjang + checkout
    ├── orders_screen.dart          ← Riwayat pesanan
    ├── custom_request_screen.dart  ← Form request custom mebel
    └── profile_screen.dart         ← Profil pengguna
```

---

## 5. State Machine Diagram — Status Pesanan

```mermaid
stateDiagram-v2
    [*] --> MenungguOngkir : Checkout berhasil

    MenungguOngkir --> MenungguPembayaran : Admin input ongkir
    MenungguOngkir --> Dibatalkan : Admin/Pelanggan batalkan

    MenungguPembayaran --> Diproses : Pembayaran terverifikasi (Lunas)
    MenungguPembayaran --> Dibatalkan : Admin batalkan

    Diproses --> Dikirim : Admin update status
    Dikirim --> Selesai : Pelanggan terima barang

    Selesai --> [*]
    Dibatalkan --> [*]
```

---

## 6. State Machine Diagram — Status Pembayaran

```mermaid
stateDiagram-v2
    [*] --> BelumBayar : Pesanan dibuat

    BelumBayar --> DP : Upload bukti DP\n+ Admin verifikasi

    DP --> Lunas : Upload bukti Pelunasan\n+ Admin verifikasi

    Lunas --> [*]
```

---

## 7. State Machine Diagram — Status Request Custom

```mermaid
stateDiagram-v2
    [*] --> MenungguPersetujuan : Submit request

    MenungguPersetujuan --> Revisi : Admin minta revisi
    MenungguPersetujuan --> Disetujui : Admin setuju
    MenungguPersetujuan --> Ditolak : Admin tolak

    Revisi --> MenungguPersetujuan : Pelanggan submit ulang
    Revisi --> Ditolak : Admin tolak setelah revisi

    Disetujui --> [*]
    Ditolak --> [*]
```

---

## 8. State Machine Diagram — Status Verifikasi Pembayaran

```mermaid
stateDiagram-v2
    [*] --> Menunggu : Upload bukti transfer

    Menunggu --> Diterima : Admin verifikasi OK
    Menunggu --> Ditolak : Admin tolak

    Diterima --> [*]
    Ditolak --> Menunggu : Pelanggan upload ulang
```
