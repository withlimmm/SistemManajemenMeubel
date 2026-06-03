# Frontend-Backend Integration Testing Guide

## Setup Requirements

### Backend (Laravel)
1. Ensure `php artisan migrate:refresh --seed` has been run
2. Start Laravel development server:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```
3. Or use Laragon (if available)

### Frontend (Flutter)
1. Ensure `pubspec.yaml` has dependencies:
   ```yaml
   dependencies:
     http: ^1.1.0
     connectivity_plus: ^5.0.0
   ```
2. Run `flutter pub get`

## Testing Checklist

### 1. API Configuration
- [ ] Update `lib/core/api_config.dart` with correct base URL
  - For Emulator: `http://10.0.2.2/api-mebel-barokah/api`
  - For Physical Device: `http://<MACHINE_IP>/api-mebel-barokah/api`

### 2. Home Screen - Category Loading
```dart
// Test: Categories load from API
// Expected: Should see 7 categories (Meja, Kursi, Lemari, Sofa, Buffet, Rak, Dekorasi)
// Action: Open HomeScreen and verify category chips appear
```

**Manual Test Steps:**
1. Run Flutter app: `flutter run`
2. Open app and navigate to Home tab
3. Wait for categories to load
4. Verify all 7 category chips appear below search bar
5. Check console for errors

**Debug Output Expected:**
```
I: HomeScreen loading categories from API...
I: Successfully loaded 7 categories
```

### 3. Home Screen - Product Loading
```dart
// Test: Products load from API
// Expected: Should see 25 products in 2x grid
// Action: Scroll down and verify all products appear
```

**Manual Test Steps:**
1. After categories load, verify products appear in grid
2. Should see 2-column grid layout
3. Each product card shows: name, price (formatted as Rp), stock, rating
4. Verify product count reaches 25
5. Try scrolling to load more if pagination enabled

### 4. Category Filter
```dart
// Test: Click category filter
// Expected: Products list updates to show only products in that category
// Action: Click on "Meja" category
```

**Manual Test Steps:**
1. Click on "Meja" category chip
2. Wait for products to reload
3. Verify only "Meja" products appear
4. Verify "Meja" chip is highlighted
5. Repeat for other categories

### 5. Search Functionality
```dart
// Test: Type in search box
// Expected: Product list filters as you type
// Action: Type "kursi" in search bar
```

**Manual Test Steps:**
1. Tap search bar at top of Home screen
2. Type "kursi"
3. Wait for results to update
4. Verify only products containing "kursi" appear
5. Clear search and verify all products return
6. Try searching for product code (e.g., "RTM", "RTD")

### 6. Product Detail Screen
```dart
// Test: Click on product card
// Expected: Navigate to ProductDetailScreen with full product details
// Action: Click any product card
```

**Manual Test Steps:**
1. Click on any product card in the grid
2. Verify ProductDetailScreen opens
3. Check that all data displays correctly:
   - Product name
   - Price (formatted)
   - Dimensions
   - Weight
   - Description
   - Available stock

### 7. Quantity Controls
```dart
// Test: Quantity increment/decrement
// Expected: Quantity buttons work in ProductDetailScreen
// Action: Click + and - buttons
```

**Manual Test Steps:**
1. On ProductDetailScreen, find quantity control (- 1 +)
2. Click + button (should increase to 2, 3, etc.)
3. Click - button (should decrease back)
4. Verify quantity doesn't go below 1
5. Verify "Add to Cart" button shows correct quantity

### 8. Error Handling - No Network
```dart
// Test: Disable network and load HomeScreen
// Expected: Error message should display
// Action: Turn off WiFi and reload app
```

**Manual Test Steps:**
1. Disable WiFi/Mobile network
2. Restart app
3. Verify error message appears
4. Re-enable network
5. Verify data loads successfully

### 9. Error Handling - Invalid Endpoint
```dart
// Test: Verify graceful error handling
// Expected: App doesn't crash on API errors
// Action: Observe console for errors
```

**Manual Test Steps:**
1. Temporarily change API base URL to incorrect value
2. Try to load HomeScreen
3. Verify "Error loading categories" message appears
4. Restore correct API URL
5. Verify app recovers and loads data

### 10. API Response Validation
```dart
// Test: Verify correct data types and formats
// Expected: All fields correctly parsed from JSON
// Action: Check console output
```

**Debug Verification:**
1. Enable network logging (can add interceptor to http)
2. Open HomeScreen and check console
3. Verify response structure:
   ```json
   {
     "status": "success",
     "data": [...]
   }
   ```
4. Verify each Produk has all required fields

## Debugging Tips

### Check API Response in Browser
```
http://10.0.2.2/api-mebel-barokah/api/categories
http://10.0.2.2/api-mebel-barokah/api/products
http://10.0.2.2/api-mebel-barokah/api/products/1
```

### Enable HTTP Logging
Add to `api_service.dart`:
```dart
static dynamic _processResponse(http.Response response) {
  print('Response Status: ${response.statusCode}');
  print('Response Body: ${response.body}');
  // ... rest of method
}
```

### Test with Postman/curl
```bash
# Get categories
curl http://localhost:8000/api/categories

# Get products
curl http://localhost:8000/api/products?page=1&per_page=20

# Search products
curl http://localhost:8000/api/products/search?q=meja
```

## Expected Test Results

### HomeScreen Load Time
- Categories: < 1 second
- Products: < 2 seconds (depends on network)
- Category filter change: < 1 second
- Search: < 2 seconds

### Data Counts
- Categories: 7
- Products: 25
- Products per category (examples):
  - Meja: 3
  - Kursi: 4
  - Lemari: 3
  - Sofa: 3
  - Buffet: 3
  - Rak: 3
  - Dekorasi: 3

### Price Formatting Examples
- 1250000 → "Rp 1.250.000"
- 14500000 → "Rp 14.500.000"
- 350000 → "Rp 350.000"

## Troubleshooting

### Categories show "Error loading categories"
1. Verify backend is running
2. Check API base URL in `api_config.dart`
3. Verify `/categories` endpoint returns JSON
4. Check if firewall blocking port 8000/8001

### Products show empty list
1. Verify database has data: `php artisan tinker` → `MstProduk::count()`
2. Verify `is_active` is true for all products
3. Check `/products` endpoint in browser
4. Verify pagination parameters are correct

### Images not loading
1. Verify `gambar_produk` field has values in database
2. Check file storage path: `storage/app/public/...`
3. Verify symbolic link exists: `php artisan storage:link`
4. Check fallback image URL in `produk.dart` model

### Search not working
1. Test endpoint: `http://localhost:8000/api/products/search?q=test`
2. Verify keyword parameter is being sent
3. Check `is_active` filter in search query
4. Verify search columns: `nama_produk`, `kode_produk`, `deskripsi_produk`

## Performance Optimization Ideas

- [ ] Implement image caching with `cached_network_image`
- [ ] Add pagination in HomeScreen product grid
- [ ] Implement debouncing for search input
- [ ] Cache API responses for 5 minutes
- [ ] Add pull-to-refresh functionality
- [ ] Lazy load product images as they scroll into view

## Next Phase Tasks

1. **Cart Integration**
   - Implement cart endpoints
   - Store cart items locally and sync with backend

2. **Authentication**
   - Implement login/register screens
   - Store auth token with SharedPreferences
   - Add auth header to protected endpoints

3. **Order History**
   - Fetch user's previous orders
   - Display order status and details

4. **Payment Integration**
   - Implement bank transfer proof upload
   - Add payment status tracking

5. **Custom Orders**
   - Create custom order request screen
   - Add file upload for design sketches
