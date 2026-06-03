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
        return 'http://192.168.1.24:8000/api';
      } else {
        // iOS, Windows, macOS, Linux (local development)
        return 'http://192.168.1.24:8000/api';
      }
    } catch (e) {
      // Fallback
      return 'http://192.168.1.24:8000/api';
    }
  }

  // Endpoint lain dapat didefinisikan di sini
  static const String loginEndpoint = '/auth/login';
  static const String registerEndpoint = '/auth/register';
  static const String productsEndpoint = '/products';
  static const String customRequestEndpoint = '/custom-request';
}
