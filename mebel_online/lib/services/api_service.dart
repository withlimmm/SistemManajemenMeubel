import 'dart:io';
import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:mebel_online/core/api_config.dart';
import 'package:mebel_online/models/kategori.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/models/cart_item.dart';
import 'package:mebel_online/models/pesanan.dart';
class ApiService {
  // Anda dapat menambahkan token otorisasi di sini nantinya (mis. dari SharedPreferences)
  static String? _authToken;

  static void setAuthToken(String token) {
    _authToken = token;
  }

  static Map<String, String> get _headers {
    final headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
    };
    if (_authToken != null) {
      headers['Authorization'] = 'Bearer $_authToken';
    }
    return headers;
  }

  // GET Request
  static Future<dynamic> get(String endpoint) async {
    final url = Uri.parse('${ApiConfig.baseUrl}$endpoint');
    try {
      final response = await http.get(url, headers: _headers);
      return _processResponse(response);
    } catch (e) {
      throw Exception('Gagal terhubung ke server: $e');
    }
  }

  // POST Request
  static Future<dynamic> post(
    String endpoint,
    Map<String, dynamic> body,
  ) async {
    final url = Uri.parse('${ApiConfig.baseUrl}$endpoint');
    try {
      final response = await http.post(
        url,
        headers: _headers,
        body: jsonEncode(body),
      );
      return _processResponse(response);
    } catch (e) {
      throw Exception('Gagal terhubung ke server: $e');
    }
  }

  // PUT Request
  static Future<dynamic> put(String endpoint, Map<String, dynamic> body) async {
    final url = Uri.parse('${ApiConfig.baseUrl}$endpoint');
    try {
      final response = await http.put(
        url,
        headers: _headers,
        body: jsonEncode(body),
      );
      return _processResponse(response);
    } catch (e) {
      throw Exception('Gagal terhubung ke server: $e');
    }
  }

  // DELETE Request
  static Future<dynamic> delete(String endpoint) async {
    final url = Uri.parse('${ApiConfig.baseUrl}$endpoint');
    try {
      final response = await http.delete(url, headers: _headers);
      return _processResponse(response);
    } catch (e) {
      throw Exception('Gagal terhubung ke server: $e');
    }
  }

  // Helper untuk memproses response API
  static dynamic _processResponse(http.Response response) {
    final int statusCode = response.statusCode;
    if (statusCode >= 200 && statusCode < 300) {
      // Jika response kosong
      if (response.body.isEmpty) return null;
      return jsonDecode(response.body);
    } else {
      // Menangani error berdasarkan status code
      String errorMessage = 'Terjadi kesalahan pada server.';
      try {
        final errorBody = jsonDecode(response.body);
        if (errorBody['message'] != null) {
          errorMessage = errorBody['message'];
        }
      } catch (_) {}

      throw Exception('Error $statusCode: $errorMessage');
    }
  }

  // ==================== PROFILE ENDPOINTS ====================

  /// Get profil user yang sedang login
  static Future<Map<String, dynamic>> getProfile() async {
    try {
      final response = await get('/user');
      if (response != null && response['data'] != null) {
        return response['data'];
      }
      return {};
    } catch (e) {
      throw Exception('Gagal mengambil profil: $e');
    }
  }

  /// Update Profile Data
  static Future<void> updateProfile(Map<String, dynamic> data) async {
    try {
      await post('/user/update-profile', data);
    } catch (e) {
      throw Exception('Gagal memperbarui profil: $e');
    }
  }

  /// Change Password
  static Future<void> changePassword(String oldPassword, String newPassword) async {
    try {
      await post('/user/change-password', {
        'password_lama': oldPassword,
        'password_baru': newPassword,
      });
    } catch (e) {
      throw Exception('Gagal mengubah password: $e');
    }
  }

  /// Update Profile Picture (Multipart)
  static Future<String> updateProfilePicture(File image) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/user/update-profile-picture');
    try {
      var request = http.MultipartRequest('POST', url);
      
      if (_authToken != null) {
        request.headers['Authorization'] = 'Bearer $_authToken';
      }
      request.headers['Accept'] = 'application/json';

      var multipartFile = await http.MultipartFile.fromPath('foto_profil', image.path);
      request.files.add(multipartFile);

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);
      var result = _processResponse(response);
      return result['data']['foto_profil_url'];
    } catch (e) {
      throw Exception('Gagal memperbarui foto profil: $e');
    }
  }

  // ==================== KATEGORI ENDPOINTS ====================


  /// Get semua kategori produk
  static Future<List<Kategori>> getKategori() async {
    try {
      final response = await get('/categories');

      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => Kategori.fromJson(json)).toList();
      }

      return [];
    } catch (e) {
      throw Exception('Gagal mengambil data kategori: $e');
    }
  }

  /// Get kategori berdasarkan ID
  static Future<Kategori> getKategoriById(int id) async {
    try {
      final response = await get('/categories/$id');
      return Kategori.fromJson(response['data']);
    } catch (e) {
      throw Exception('Gagal mengambil data kategori: $e');
    }
  }

  // ==================== PRODUK ENDPOINTS ====================

  /// Get semua produk
  static Future<List<Produk>> getProduk({
    int page = 1,
    int perPage = 20,
  }) async {
    try {
      final response = await get('/products?page=$page&per_page=$perPage');

      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => Produk.fromJson(json)).toList();
      }

      return [];
    } catch (e) {
      throw Exception('Gagal mengambil data produk: $e');
    }
  }

  /// Get produk berdasarkan kategori
  static Future<List<Produk>> getProdukByKategori(int idKategori) async {
    try {
      final response = await get('/categories/$idKategori/products');

      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => Produk.fromJson(json)).toList();
      }

      return [];
    } catch (e) {
      throw Exception('Gagal mengambil data produk: $e');
    }
  }

  /// Get produk berdasarkan ID
  static Future<Produk> getProdukById(int id) async {
    try {
      final response = await get('/products/$id');
      return Produk.fromJson(response['data']);
    } catch (e) {
      throw Exception('Gagal mengambil data produk: $e');
    }
  }

  /// Cari produk berdasarkan keyword
  static Future<List<Produk>> searchProduk(String keyword) async {
    try {
      final response = await get('/products/search?q=$keyword');

      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => Produk.fromJson(json)).toList();
      }

      return [];
    } catch (e) {
      throw Exception('Gagal mencari produk: $e');
    }
  }

  // ==================== KERANJANG (CART) ENDPOINTS ====================

  /// Ambil isi keranjang
  static Future<List<CartItem>> getCart() async {
    try {
      final response = await get('/cart');
      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => CartItem.fromJson(json)).toList();
      }
      return [];
    } catch (e) {
      throw Exception('Gagal mengambil keranjang: $e');
    }
  }

  /// Tambah ke keranjang
  static Future<void> addToCart(int productId, int quantity) async {
    try {
      await post('/cart', {
        'id_produk': productId,
        'kuantitas': quantity,
      });
    } catch (e) {
      throw Exception('Gagal menambahkan ke keranjang: $e');
    }
  }

  /// Hapus dari keranjang
  static Future<void> removeFromCart(int cartId) async {
    try {
      await delete('/cart/$cartId');
    } catch (e) {
      throw Exception('Gagal menghapus dari keranjang: $e');
    }
  }

  /// Update Kuantitas Keranjang
  static Future<void> updateCartQuantity(int cartId, int quantity) async {
    try {
      await put('/cart/$cartId', {
        'kuantitas': quantity,
      });
    } catch (e) {
      throw Exception('Gagal mengupdate kuantitas keranjang: $e');
    }
  }

  // ==================== CHECKOUT & PESANAN ====================

  /// Proses Checkout
  static Future<void> checkout(String alamat, String catatan) async {
    try {
      await post('/checkout', {
        'alamat_pengiriman': alamat,
        'catatan_pesanan': catatan,
      });
    } catch (e) {
      throw Exception('Gagal melakukan checkout: $e');
    }
  }

  /// Ambil Riwayat Pesanan
  static Future<List<Pesanan>> getPesanan() async {
    try {
      final response = await get('/pesanan');
      if (response is Map<String, dynamic>) {
        final List<dynamic> data = response['data'] ?? [];
        return data.map((json) => Pesanan.fromJson(json)).toList();
      }
      return [];
    } catch (e) {
      throw Exception('Gagal mengambil riwayat pesanan: $e');
    }
  }

  // ==================== PESANAN KUSTOM ====================

  /// Ambil Riwayat Request Kustom
  static Future<List<dynamic>> getCustomRequests() async {
    try {
      final response = await get('/custom-request');
      if (response != null && response['data'] != null) {
        return response['data'];
      }
      return [];
    } catch (e) {
      throw Exception('Gagal mengambil riwayat request kustom: $e');
    }
  }

  /// Kirim Permintaan Kustom (Multipart form-data)
  static Future<void> submitCustomRequest({
    required String namaProyek,
    required String panjang,
    required String lebar,
    required String tinggi,
    required String catatan,
    File? gambar,
  }) async {
    final url = Uri.parse('${ApiConfig.baseUrl}/custom-request');
    try {
      var request = http.MultipartRequest('POST', url);
      
      // Add Headers
      if (_authToken != null) {
        request.headers['Authorization'] = 'Bearer $_authToken';
      }
      request.headers['Accept'] = 'application/json';

      // Map to backend fields
      request.fields['judul_request'] = namaProyek;
      
      String combinedNotes = "";
      if (panjang.isNotEmpty || lebar.isNotEmpty || tinggi.isNotEmpty) {
        combinedNotes += "Dimensi: P ${panjang}cm x L ${lebar}cm x T ${tinggi}cm\n\n";
      }
      combinedNotes += catatan;
      
      request.fields['catatan_desain'] = combinedNotes;

      // Add File if exists
      if (gambar != null) {
        var multipartFile = await http.MultipartFile.fromPath(
          'gambar_referensi',
          gambar.path,
        );
        request.files.add(multipartFile);
      }

      var streamedResponse = await request.send();
      var response = await http.Response.fromStream(streamedResponse);

      _processResponse(response);
    } catch (e) {
      throw Exception('Gagal mengirim permintaan kustom: $e');
    }
  }
}
