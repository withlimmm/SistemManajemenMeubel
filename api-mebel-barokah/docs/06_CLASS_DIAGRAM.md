# 🏗️ CLASS DIAGRAM — MEBEL BAROKAH

> 📁 **Gambar PNG tersedia di:** `docs/images/class_diagram.png` — Lihat [`10_UML_DIAGRAMS_VISUAL.md`](10_UML_DIAGRAMS_VISUAL.md) untuk versi gambar lengkap.

## 1. Class Diagram — Backend Laravel (Models)

```mermaid
classDiagram
    class SysUser {
        +int id_user
        +string username
        +string email
        +string password
        +string role
        +bool is_active
        +datetime last_login_at
        +string nama_lengkap
        +string no_whatsapp
        +text bio
        +string foto_profil
        +datetime deleted_at
        --
        +pelanggan() HasOne
        +scopeAdmin(query) Builder
        +scopePelanggan(query) Builder
        +isAdmin() bool
    }

    class MstKategori {
        +int id_kategori
        +string nama_kategori
        +string slug
        +text deskripsi
        +bool is_active
        --
        +produk() HasMany
        +produkAktif() HasMany
        +boot() void
    }

    class MstProduk {
        +int id_produk
        +int id_kategori
        +string kode_produk
        +string nama_produk
        +text deskripsi_produk
        +string kualitas_kayu
        +string dimensi
        +decimal berat_kg
        +decimal harga
        +int stok
        +string gambar_produk
        +bool is_active
        --
        +kategori() BelongsTo
        +detailPesanan() HasMany
        +getHargaFormatAttribute() string
        +getGambarUrlAttribute() string
        +scopeAktif(query) Builder
        +scopeTersedia(query) Builder
    }

    class MstPelanggan {
        +int id_pelanggan
        +int id_user
        +string nama_lengkap
        +string no_whatsapp
        +text alamat_lengkap
        +string kota
        +string provinsi
        +string kode_pos
        +string foto_profil
        --
        +user() BelongsTo
        +pesanan() HasMany
        +requestModel() HasMany
        +getFotoUrlAttribute() string
    }

    class TrxKeranjang {
        +int id_keranjang
        +int id_pelanggan
        +int id_produk
        +int kuantitas
        --
        +pelanggan() BelongsTo
        +produk() BelongsTo
    }

    class TrxPesanan {
        +string id_pesanan
        +int id_pelanggan
        +datetime tgl_pesanan
        +decimal total_harga
        +decimal ongkos_kirim
        +decimal grand_total
        +text alamat_pengiriman
        +text catatan_pesanan
        +string status_pesanan
        +string status_pembayaran
        +decimal jumlah_dp
        +string bukti_pembayaran
        +datetime tgl_pembayaran
        --
        +pelanggan() BelongsTo
        +detailPesanan() HasMany
        +requestModel() HasOne
        +riwayatPembayaran() HasMany
        +getStatusColorAttribute() string
        +getGrandTotalFormatAttribute() string
        +generateId()$ string
    }

    class TrxDetailPesanan {
        +int id_detail
        +string id_pesanan
        +int id_produk
        +string nama_produk_snapshot
        +decimal harga_satuan
        +int kuantitas
        +decimal subtotal
        --
        +pesanan() BelongsTo
        +produk() BelongsTo
    }

    class TrxPembayaran {
        +int id_pembayaran
        +string id_pesanan
        +string tipe_pembayaran
        +decimal nominal
        +string bukti_transfer
        +datetime tgl_pembayaran
        +string status_verifikasi
        +text catatan_admin
        --
        +pesanan() BelongsTo
    }

    class TrxRequestModel {
        +int id_request
        +string id_pesanan
        +int id_pelanggan
        +string judul_request
        +text catatan_desain
        +string file_referensi
        +decimal estimasi_harga
        +string status_revisi
        +text catatan_admin
        +datetime tgl_request
        --
        +pesanan() BelongsTo
        +pelanggan() BelongsTo
        +getStatusColorAttribute() string
    }

    class TrxStok {
        +int id_stok
        +int id_produk
        +string tipe_transaksi
        +int jumlah
        +int stok_akhir
        +text keterangan
        +int id_user
        --
        +produk() BelongsTo
        +user() BelongsTo
    }

    %% ── Relasi ──
    SysUser "1" --> "0..1" MstPelanggan : hasOne
    MstKategori "1" --> "0..*" MstProduk : hasMany
    MstPelanggan "1" --> "0..*" TrxKeranjang : hasMany
    MstProduk "1" --> "0..*" TrxKeranjang : hasMany
    MstPelanggan "1" --> "0..*" TrxPesanan : hasMany
    TrxPesanan "1" --> "1..*" TrxDetailPesanan : hasMany
    MstProduk "1" --> "0..*" TrxDetailPesanan : hasMany
    TrxPesanan "1" --> "0..*" TrxPembayaran : hasMany
    TrxPesanan "1" --> "0..1" TrxRequestModel : hasOne
    MstPelanggan "1" --> "0..*" TrxRequestModel : hasMany
    MstProduk "1" --> "0..*" TrxStok : hasMany
    SysUser "1" --> "0..*" TrxStok : hasMany
```

---

## 2. Class Diagram — Backend Controllers

```mermaid
classDiagram
    class Controller {
        <<abstract>>
    }

    class AuthController {
        +register(Request) JsonResponse
        +login(Request) JsonResponse
        +logout(Request) JsonResponse
        +profile(Request) JsonResponse
    }

    class ProdukController {
        +index(Request) JsonResponse
        +show(int id) JsonResponse
        +search(Request) JsonResponse
        +kategori() JsonResponse
        +kategoriShow(int id) JsonResponse
        +produkByKategori(int id) JsonResponse
    }

    class CartController {
        +index(Request) JsonResponse
        +add(Request) JsonResponse
        +remove(Request, int id) JsonResponse
        +updateQuantity(Request, int id) JsonResponse
    }

    class CheckoutController {
        +checkout(Request) JsonResponse
        +listPesanan(Request) JsonResponse
        +uploadBuktiTransfer(Request, string id) JsonResponse
    }

    class CustomOrderController {
        +index(Request) JsonResponse
        +store(Request) JsonResponse
    }

    Controller <|-- AuthController
    Controller <|-- ProdukController
    Controller <|-- CartController
    Controller <|-- CheckoutController
    Controller <|-- CustomOrderController

    AuthController ..> SysUser : uses
    AuthController ..> MstPelanggan : uses
    CartController ..> TrxKeranjang : uses
    CartController ..> MstProduk : uses
    CheckoutController ..> TrxPesanan : uses
    CheckoutController ..> TrxDetailPesanan : uses
    CheckoutController ..> TrxKeranjang : uses
    CheckoutController ..> TrxPembayaran : uses
    CheckoutController ..> TrxStok : uses
    CustomOrderController ..> TrxRequestModel : uses
```

---

## 3. Class Diagram — Flutter (Client Side)

```mermaid
classDiagram
    class ApiConfig {
        +String baseUrl$
    }

    class ApiService {
        -String _authToken$
        +setAuthToken(String token)$
        -Map headers$
        +get(String endpoint)$ dynamic
        +post(String endpoint, Map body)$ dynamic
        +put(String endpoint, Map body)$ dynamic
        +delete(String endpoint)$ dynamic
        -_processResponse(Response)$ dynamic
        +getProfile()$ Map
        +getKategori()$ List~Kategori~
        +getKategoriById(int id)$ Kategori
        +getProduk()$ List~Produk~
        +getProdukByKategori(int id)$ List~Produk~
        +getProdukById(int id)$ Produk
        +searchProduk(String kw)$ List~Produk~
        +getCart()$ List~CartItem~
        +addToCart(int productId, int qty)$ void
        +removeFromCart(int cartId)$ void
        +updateCartQuantity(int cartId, int qty)$ void
        +checkout(String alamat, String catatan)$ void
        +getPesanan()$ List~Pesanan~
    }

    class Kategori {
        +int idKategori
        +String namaKategori
        +String slug
        +String deskripsi
        +bool isActive
        --
        +fromJson(Map json)$ Kategori
        +toJson() Map
    }

    class Produk {
        +int idProduk
        +int idKategori
        +String kodeProduk
        +String namaProduk
        +String deskripsiProduk
        +String kualitasKayu
        +String dimensi
        +double beratKg
        +double harga
        +int stok
        +String gambarProduk
        +bool isActive
        --
        +fromJson(Map json)$ Produk
        +toJson() Map
    }

    class CartItem {
        +int idKeranjang
        +int idPelanggan
        +int idProduk
        +int kuantitas
        +Produk produk
        --
        +fromJson(Map json)$ CartItem
        +toJson() Map
    }

    class Pesanan {
        +String idPesanan
        +int idPelanggan
        +DateTime tglPesanan
        +double totalHarga
        +double ongkosKirim
        +double grandTotal
        +String alamatPengiriman
        +String statusPesanan
        +String statusPembayaran
        +List~TrxDetailPesanan~ detailPesanan
        --
        +fromJson(Map json)$ Pesanan
        +toJson() Map
    }

    class HomeScreen {
        -List~Kategori~ _kategori
        -List~Produk~ _produk
        -bool _loading
        --
        +initState() void
        +_loadData() Future
        +build(BuildContext) Widget
    }

    class CartScreen {
        -List~CartItem~ _cartItems
        -bool _loading
        --
        +initState() void
        +_loadCart() Future
        +_removeItem(int id) Future
        +_checkout() Future
        +build(BuildContext) Widget
    }

    class LoginScreen {
        -TextEditingController _loginCtrl
        -TextEditingController _passCtrl
        --
        +_doLogin() Future
        +build(BuildContext) Widget
    }

    class OrdersScreen {
        -List~Pesanan~ _pesanan
        --
        +initState() void
        +_loadPesanan() Future
        +build(BuildContext) Widget
    }

    ApiService ..> ApiConfig : uses
    ApiService ..> Kategori : returns
    ApiService ..> Produk : returns
    ApiService ..> CartItem : returns
    ApiService ..> Pesanan : returns

    HomeScreen ..> ApiService : calls
    CartScreen ..> ApiService : calls
    LoginScreen ..> ApiService : calls
    OrdersScreen ..> ApiService : calls

    CartItem --> Produk : contains
```
