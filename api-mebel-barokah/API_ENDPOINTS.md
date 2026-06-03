# API Endpoints Documentation

## Base URL
```
http://10.0.2.2/api-mebel-barokah/api
```
(For Android Emulator, use `10.0.2.2` instead of `localhost`)

## Public Endpoints (No Authentication Required)

### Categories
- **GET** `/categories` - Get all active categories
  - Response: `{ "status": "success", "data": [{ "id_kategori": 1, "nama_kategori": "Meja", ... }] }`

- **GET** `/categories/{id}` - Get single category by ID
  - Response: `{ "status": "success", "data": { "id_kategori": 1, "nama_kategori": "Meja", ... } }`

### Products
- **GET** `/products?page=1&per_page=20` - Get all products with pagination
  - Query Parameters: `page`, `per_page`
  - Response: `{ "status": "success", "data": [...], "meta": { "current_page": 1, "per_page": 20, "total": 25, "last_page": 2 } }`

- **GET** `/products/{id}` - Get single product by ID
  - Response: `{ "status": "success", "data": { "id_produk": 1, "nama_produk": "Kursi Santai", ... } }`

- **GET** `/categories/{id}/products` - Get all products by category
  - Response: `{ "status": "success", "data": [{ "id_produk": 1, ... }] }`

- **GET** `/products/search?q=keyword` - Search products by keyword
  - Query Parameters: `q` (search keyword)
  - Searches in: `nama_produk`, `kode_produk`, `deskripsi_produk`
  - Response: `{ "status": "success", "data": [...] }`

## Protected Endpoints (Require Authentication)

### Authentication
- **POST** `/auth/register` - Register new user
  - Body: `{ "name": "...", "email": "...", "password": "..." }`

- **POST** `/auth/login` - Login user
  - Body: `{ "email": "...", "password": "..." }`
  - Response: `{ "status": "success", "data": { "token": "...", "user": {...} } }`

- **GET** `/user` - Get current user profile (Protected)
  - Headers: `Authorization: Bearer {token}`

- **POST** `/logout` - Logout user (Protected)
  - Headers: `Authorization: Bearer {token}`

### Cart
- **GET** `/cart` - Get user's cart (Protected)
- **POST** `/cart` - Add item to cart (Protected)
- **DELETE** `/cart/{id}` - Remove item from cart (Protected)

### Orders
- **POST** `/checkout` - Create order (Protected)
- **GET** `/pesanan` - List user's orders (Protected)
- **POST** `/pesanan/{id}/bukti-transfer` - Upload payment proof (Protected)

### Custom Requests
- **GET** `/custom-request` - List custom requests (Protected)
- **POST** `/custom-request` - Create new custom request (Protected)

## Response Format

### Success Response
```json
{
  "status": "success",
  "data": { ... }
}
```

### Error Response
```json
{
  "status": "error",
  "message": "Error description"
}
```

## HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `404` - Not Found
- `500` - Server Error

## Product Object Structure
```json
{
  "id_produk": 1,
  "id_kategori": 1,
  "kode_produk": "RTM001",
  "nama_produk": "Kursi Santai Jati",
  "deskripsi_produk": "...",
  "kualitas_kayu": "JATI",
  "dimensi": "80 x 60 x 90",
  "berat_kg": 15.5,
  "harga": 1250000,
  "stok": 5,
  "gambar_produk": "storage/...",
  "is_active": 1,
  "created_at": "2026-01-01T...",
  "updated_at": "2026-01-01T..."
}
```

## Category Object Structure
```json
{
  "id_kategori": 1,
  "nama_kategori": "Meja",
  "slug": "meja",
  "deskripsi": "Koleksi meja berkualitas...",
  "is_active": 1,
  "created_at": "2026-01-01T...",
  "updated_at": "2026-01-01T..."
}
```

## Testing with Flutter

### In Android Emulator
```dart
// Use 10.0.2.2 for localhost
const String baseUrl = 'http://10.0.2.2/api-mebel-barokah/api';
```

### In Physical Device
```dart
// Use actual server IP address
const String baseUrl = 'http://192.168.x.x/api-mebel-barokah/api';
```

## Example Usage

### Get all products
```dart
Future<List<Produk>> products = ApiService.getProduk();
```

### Get products by category
```dart
Future<List<Produk>> products = ApiService.getProdukByKategori(1);
```

### Search products
```dart
Future<List<Produk>> products = ApiService.searchProduk("meja");
```

### Get single product
```dart
Future<Produk> product = ApiService.getProdukById(1);
```
