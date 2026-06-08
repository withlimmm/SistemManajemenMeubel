import 'package:flutter/foundation.dart';
import 'dart:io' as io;

class ApiConfig {
  // Base URL yang mengarah ke folder www api-mebel-barokah.
  // Sesuaikan domain atau IP address dengan lingkungan backend Anda (lokal atau produksi).
  // - Android Emulator: 'http://10.0.2.2/api-mebel-barokah/api'
  // - Web/Chrome: 'http://localhost/api-mebel-barokah/api'
  // - iOS/Windows/macOS: 'http://localhost/api-mebel-barokah/api'
  // - Produksi: 'https://domain-anda.com/api-mebel-barokah/api'

  static String get baseUrl {
    // Jika di Web platform (Chrome, Firefox, Safari, etc)
    if (kIsWeb) {
      return 'http://localhost:8000/api';
    }

    // Untuk mobile dan desktop platforms
    try {
      if (io.Platform.isAndroid) {
        // Android Physical Device (HP)
        return 'http://192.168.1.13:8000/api';
      } else {
        // iOS, Windows, macOS, Linux (local development)
        return 'http://192.168.1.13:8000/api';
      }
    } catch (e) {
      // Fallback
      return 'http://192.168.1.13:8000/api';
    }
  }

  // Helper untuk mendapatkan full URL gambar
  static String getImageUrl(String? path) {
    if (path == null || path.isEmpty) return '';
    
    // Ambil base url tanpa '/api'
    final baseDomain = baseUrl.replaceAll(RegExp(r'/api$'), '');

    // Jika path sudah berupa URL penuh
    if (path.startsWith('http://') || path.startsWith('https://')) {
      // Ganti localhost atau 127.0.0.1 dengan IP address yang benar untuk emulator
      if (path.contains('localhost') || path.contains('127.0.0.1')) {
        // Ekstrak path setelah port
        final uri = Uri.parse(path);
        return '$baseDomain${uri.path}';
      }
      return path;
    }
    
    // Hilangkan slash di awal jika ada
    final cleanPath = path.startsWith('/') ? path.substring(1) : path;
    
    // Jika path sudah mengandung 'storage/', jangan tambahkan lagi
    if (cleanPath.startsWith('storage/')) {
      return '$baseDomain/$cleanPath';
    }
    
    return '$baseDomain/storage/$cleanPath';
  }

  // Endpoint lain dapat didefinisikan di sini
  static const String loginEndpoint = '/auth/login';
  static const String registerEndpoint = '/auth/register';
  static const String productsEndpoint = '/products';
  static const String customRequestEndpoint = '/custom-request';
}
