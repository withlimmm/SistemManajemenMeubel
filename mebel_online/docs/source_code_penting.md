# Ringkasan Source Code Penting Sistem Manajemen Meubel

Dokumen ini berisi cuplikan kode sumber utama (snippets) dari sistem untuk memberikan gambaran arsitektur secara keseluruhan tanpa menampilkan kode yang terlalu panjang.

---

## 1. Backend - Routing API (Laravel)
**File:** `routes/api.php`
Mengatur semua endpoint API untuk diakses oleh aplikasi mobile.

```php
// Auth Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Kategori & Produk Routes (Public)
Route::get('/categories', [ProdukController::class, 'kategori']);
Route::get('/products', [ProdukController::class, 'index']);
Route::get('/products/{id}', [ProdukController::class, 'show']);

// Protected Routes (Membutuhkan Token Bearer)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'profile']);
    
    // Cart (Keranjang)
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'updateQuantity']);
    Route::delete('/cart/{id}', [CartController::class, 'remove']);

    // Checkout & Pesanan Custom
    Route::post('/checkout', [CheckoutController::class, 'checkout']);
    Route::get('/pesanan', [CheckoutController::class, 'listPesanan']);
    Route::post('/custom-request', [CustomOrderController::class, 'store']);
});
```

---

## 2. Backend - Controller Logika Bisnis
**File:** `app/Http/Controllers/Api/CartController.php`
Contoh implementasi controller yang menangani logika keranjang belanja (validasi stok, insert database).

```php
class CartController extends Controller
{
    public function index(Request $request)
    {
        // ... (mengambil data keranjang milik user yang sedang login dari database)
    }

    public function add(Request $request)
    {
        // ... (validasi input id_produk dan kuantitas)
        // ... (cek sisa stok produk di tabel mst_produk)
        // ... (jika item sudah ada di keranjang, tambahkan kuantitasnya)
        // ... (jika belum ada, buat record baru di tabel trx_keranjang)

        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan ke keranjang'
        ]);
    }

    public function remove(Request $request, $id_keranjang)
    {
        // ... (hapus item keranjang sesuai id dan user yang bersangkutan)
    }

    public function updateQuantity(Request $request, $id_keranjang)
    {
        // ... (update kuantitas item dengan memastikan stok masih mencukupi)
    }
}
```

---

## 3. Frontend - Layanan API Client (Flutter)
**File:** `lib/services/api_service.dart`
Mengelola semua komunikasi HTTP antara aplikasi mobile (Flutter) dan backend server (Laravel).

```dart
class ApiService {
  static String? _authToken; // Token JWT/Sanctum disimpan disini

  // HTTP Methods Utility (membungkus request http)
  static Future<dynamic> get(String endpoint) async { /* ... */ }
  static Future<dynamic> post(String endpoint, Map<String, dynamic> body) async { /* ... */ }
  
  // Endpoint Implementations (Pemanggilan fitur)
  static Future<Map<String, dynamic>> getProfile() async { /* ... */ }
  
  static Future<List<Produk>> getProduk({int page = 1, int perPage = 20}) async { /* ... */ }
  
  static Future<List<CartItem>> getCart() async { /* ... */ }
  static Future<void> addToCart(int productId, int quantity) async { /* ... */ }
  
  static Future<void> checkout(String alamat, String catatan) async { /* ... */ }
  
  static Future<void> submitCustomRequest({ /* ... */ }) async { /* ... */ }
}
```

---

## 4. Frontend - Data Model
**File:** `lib/models/produk.dart`
Struktur data untuk objek Produk yang digunakan dalam aplikasi Flutter setelah data diambil dari API.

```dart
class Produk {
  final int idProduk;
  final String namaProduk;
  final String kualitasKayu;
  final double harga;
  final int stok;
  final String? gambarProduk;
  // ... (properti lainnya)

  Produk({ /* ... */ });

  // Parsing data JSON dari Response API ke dalam bentuk Object Dart
  factory Produk.fromJson(Map<String, dynamic> json) {
    return Produk(
      idProduk: json['id_produk'] as int,
      namaProduk: json['nama_produk'] as String,
      kualitasKayu: json['kualitas_kayu'] as String,
      harga: double.parse(json['harga'].toString()),
      stok: json['stok'] as int,
      gambarProduk: ApiConfig.getImageUrl(json['gambar_produk'] as String?),
      // ...
    );
  }

  // Utility tambahan: Format harga ke Rupiah
  String get hargaFormatted {
    final formatter = NumberFormatter();
    return formatter.formatCurrency(harga);
  }
}
```

---

## 5. Frontend - User Interface (UI) Screen
**File:** `lib/screens/cart_screen.dart`
Contoh halaman keranjang yang mengintegrasikan Data Model, API Service, dan State Management Flutter.

```dart
class CartScreen extends StatefulWidget {
  @override
  State<CartScreen> createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  late Future<List<CartItem>> _cartFuture;

  @override
  void initState() {
    super.initState();
    _loadCart(); // Fetch keranjang saat layar pertama kali dibuka
  }

  void _loadCart() {
    setState(() {
      _cartFuture = ApiService.getCart();
    });
  }

  Future<void> _processCheckout() async {
    // ... (validasi kelengkapan alamat pengiriman)
    // ... (tampilkan loading indikator)
    // ... (jalankan proses API: ApiService.checkout(...))
    // ... (jika berhasil: tampilkan alert sukses & refresh keranjang)
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Keranjang')),
      body: FutureBuilder<List<CartItem>>(
        future: _cartFuture,
        builder: (context, snapshot) {
          // ... (Tampilkan spinner jika status == waiting)
          // ... (Redirect ke Halaman Login jika terjadi error Unauthenticated 401)
          // ... (Jika data ada, loop & tampilkan daftar item memanggil _buildCartItem)
          // ... (Kalkulasi total harga & tampilkan tombol 'Lanjutkan Pembayaran')
        },
      ),
    );
  }
  
  Widget _buildCartItem(CartItem item) {
    // ... (Fungsi helper yang merender gambar, nama produk, tombol + dan - qty)
  }
}
```
