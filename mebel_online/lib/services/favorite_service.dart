import 'package:shared_preferences/shared_preferences.dart';

class FavoriteService {
  static const String _favoriteKey = 'favorite_products';

  // Mendapatkan daftar ID produk yang disukai
  static Future<List<int>> getFavorites() async {
    final prefs = await SharedPreferences.getInstance();
    final List<String> favoritesStr = prefs.getStringList(_favoriteKey) ?? [];
    return favoritesStr.map((id) => int.parse(id)).toList();
  }

  // Cek apakah produk tertentu disukai
  static Future<bool> isFavorite(int productId) async {
    final favorites = await getFavorites();
    return favorites.contains(productId);
  }

  // Menambah atau menghapus dari favorit
  static Future<void> toggleFavorite(int productId) async {
    final prefs = await SharedPreferences.getInstance();
    final List<String> favoritesStr = prefs.getStringList(_favoriteKey) ?? [];
    
    final String idStr = productId.toString();
    if (favoritesStr.contains(idStr)) {
      favoritesStr.remove(idStr);
    } else {
      favoritesStr.add(idStr);
    }
    
    await prefs.setStringList(_favoriteKey, favoritesStr);
  }
}
