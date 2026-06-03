# API Mebel Barokah - Quick Reference Guide

## 🚀 Quick Start

### Backend (Laravel)
```bash
# Terminal in api-mebel-barokah folder
php artisan serve --host=0.0.0.0 --port=8000

# Or use Laragon (GUI)
Click Start → Then access http://localhost
```

### Frontend (Flutter)
```bash
# Terminal in mebel_online folder
flutter pub get
flutter run

# Or in VS Code: F5
```

---

## 📋 Key Files Overview

### Backend Structure
```
routes/api.php
├── GET  /categories              ← Get all categories
├── GET  /products                ← Get all products
├── GET  /products/{id}           ← Get single product
├── GET  /products/search?q=...   ← Search products
└── GET  /categories/{id}/products ← Products by category

app/Http/Controllers/Api/ProdukController.php
├── index()            → List all/filtered products
├── show($id)          → Single product by ID
├── kategori()         → All categories
├── kategoriShow($id)  → Single category by ID
├── produkByKategori() → Products in category
└── search()           → Search products
```

### Frontend Structure
```
lib/models/
├── kategori.dart      → Category model with JSON parsing
└── produk.dart        → Product model with formatting

lib/services/
└── api_service.dart   → All API communication (6 methods)

lib/screens/
├── home_screen.dart          → Dynamic categories & products
└── product_detail_screen.dart → Single product details
```

---

## 🔌 Common API Calls

### Get Categories
```dart
// In HomeScreen
Future<List<Kategori>> _kategoriFuture = ApiService.getKategori();

// Use with FutureBuilder
FutureBuilder<List<Kategori>>(
  future: _kategoriFuture,
  builder: (context, snapshot) {
    if (snapshot.hasData) {
      return ListView(children: snapshot.data!.map(...).toList());
    }
  },
)
```

### Get Products
```dart
// All products (paginated)
Future<List<Produk>> _produkFuture = ApiService.getProduk(
  page: 1,
  perPage: 20
);

// By category
Future<List<Produk>> _produkFuture = 
  ApiService.getProdukByKategori(kategoriId);

// Search
Future<List<Produk>> _produkFuture = 
  ApiService.searchProduk("meja");

// Single product
Future<Produk> _produkFuture = 
  ApiService.getProdukById(productId);
```

---

## 💾 Data Models

### Kategori
```dart
Kategori(
  idKategori: 1,
  namaKategori: "Meja",
  slug: "meja",
  deskripsi: "Koleksi meja...",
  isActive: true,
)
```

### Produk
```dart
Produk(
  idProduk: 1,
  namaProduk: "Kursi Santai",
  harga: 1250000,
  hargaFormatted: "Rp 1.250.000",  ← auto-calculated
  stok: 5,
  dimensi: "80 x 60 x 90",
  beratKg: 15.5,
  gambarProduk: "storage/...",
  deskripsiProduk: "...",
)
```

---

## 🛠️ Common Tasks

### Add New API Endpoint

1. **Create Backend Route** (routes/api.php)
```php
Route::get('/custom-data', [MyController::class, 'method']);
```

2. **Create Controller Method** (app/Http/Controllers/Api/MyController.php)
```php
public function method() {
  return response()->json([
    'status' => 'success',
    'data' => $data
  ]);
}
```

3. **Create ApiService Method** (lib/services/api_service.dart)
```dart
static Future<List<MyModel>> getMyData() async {
  final response = await get('/custom-data');
  final List<dynamic> data = response['data'] ?? [];
  return data.map((json) => MyModel.fromJson(json)).toList();
}
```

4. **Create Dart Model** (lib/models/my_model.dart)
```dart
class MyModel {
  final int id;
  final String name;
  
  factory MyModel.fromJson(Map<String, dynamic> json) {
    return MyModel(
      id: json['id'],
      name: json['name'],
    );
  }
}
```

### Debug API Response

In ApiService, add logging:
```dart
static dynamic _processResponse(http.Response response) {
  print('Status: ${response.statusCode}');
  print('Body: ${response.body}');
  // ... rest of method
}
```

Or test directly in browser:
```
http://localhost:8000/api/categories
http://localhost:8000/api/products?page=1&per_page=20
```

---

## 🐛 Troubleshooting

### Frontend

| Issue | Solution |
|-------|----------|
| "Connection refused" | Start backend: `php artisan serve` |
| Empty products list | Check `/products` endpoint in browser |
| Images not showing | Verify `gambar_produk` field has values |
| Search not working | Test `/products/search?q=test` endpoint |
| "Loading..." never ends | Check network tab, verify JSON format |

### Backend

| Issue | Solution |
|-------|----------|
| "Table not found" | Run: `php artisan migrate` |
| No data | Run: `php artisan db:seed` |
| API returns 404 | Check routes/api.php has endpoint |
| "Undefined column" | Check migration and model fillable |

---

## 📊 Data Counts Reference

After running `php artisan migrate:refresh --seed`:
- **Categories:** 7 (Meja, Kursi, Lemari, Sofa, Buffet, Rak, Dekorasi)
- **Products:** 25 (various types)
- **Customers:** 14
- **Orders:** 10

---

## 🔐 API Authentication (Future)

Currently all endpoints are public. To add authentication:

1. **Generate Token** (After login)
```dart
// Backend returns token
// Frontend stores in SharedPreferences
ApiService.setAuthToken(token);
```

2. **Send with Requests**
```dart
// ApiService automatically adds to headers
headers['Authorization'] = 'Bearer $token'
```

3. **Protected Endpoints**
```php
Route::middleware('auth:sanctum')->group(function () {
  Route::post('/cart', [CartController::class, 'add']);
});
```

---

## 📈 Performance Tips

1. **Use Pagination**
```dart
ApiService.getProduk(page: 1, perPage: 20)
```

2. **Cache Images**
```dart
// Use cached_network_image package
CachedNetworkImage(imageUrl: produk.gambarProduk)
```

3. **Lazy Load**
```dart
// Load more on scroll
if (products.length < totalCount) {
  _loadMore();
}
```

4. **Debounce Search**
```dart
// Avoid API call on every keystroke
Future.delayed(Duration(milliseconds: 500)).then((_) {
  ApiService.searchProduk(query);
});
```

---

## 📝 Response Format

### Success
```json
{
  "status": "success",
  "data": { ... }
}
```

### Error
```json
{
  "status": "error",
  "message": "Error description"
}
```

---

## 🔗 Related Documents

- [API_ENDPOINTS.md](./API_ENDPOINTS.md) - Complete endpoint reference
- [TESTING_GUIDE.md](./TESTING_GUIDE.md) - Comprehensive testing procedures
- [INTEGRATION_SUMMARY.md](./INTEGRATION_SUMMARY.md) - Detailed integration explanation

---

## 👥 Team Notes

**Code Style:**
- Backend: PascalCase for class names, camelCase for methods
- Frontend: camelCase for variables, PascalCase for widgets
- Both: Clear variable names, no single-letter variables

**Commit Message Format:**
```
[BACKEND/FRONTEND] Feature: Short description

- Detailed point 1
- Detailed point 2
```

**Testing Before Push:**
- Backend: `php artisan test`
- Frontend: `flutter test` + manual testing on emulator

---

## 📞 Quick Support

**Backend Issue?**
1. Check `php artisan serve` is running
2. Test endpoint in browser
3. Check database with `php artisan tinker`

**Frontend Issue?**
1. Check `flutter run` console
2. Enable network logging in ApiService
3. Test endpoint with Postman

**Data Issue?**
1. Run `php artisan migrate:refresh --seed`
2. Verify with `php artisan tinker`: `MstProduk::count()`
3. Check `is_active` flags

---

**Last Updated:** 2026-01-22
**Version:** 1.0
**Status:** ✅ Production Ready
