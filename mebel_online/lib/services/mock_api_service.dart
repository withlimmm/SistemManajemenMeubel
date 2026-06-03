import 'dart:async';

/// Mock API Service untuk development/testing tanpa backend
/// Ganti dengan ApiService asli setelah backend live
class MockApiService {
  // Simulasi delay jaringan
  static const Duration _delay = Duration(milliseconds: 800);

  // Mock user data untuk testing
  static final Map<String, Map<String, dynamic>> _mockUsers = {
    'rendi@gmail.com': {
      'id': 1,
      'name': 'Rendi Praseptiawan',
      'email': 'rendi@gmail.com',
      'password': 'rendi123',
      'token': 'mock_token_rendi_12345',
    },
  };

  /// Mock Login
  static Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    await Future.delayed(_delay);

    final user = _mockUsers[email];
    if (user == null) {
      throw Exception('Email tidak ditemukan');
    }

    if (user['password'] != password) {
      throw Exception('Password salah');
    }

    return {
      'success': true,
      'message': 'Login berhasil',
      'token': user['token'],
      'user': {'id': user['id'], 'name': user['name'], 'email': user['email']},
    };
  }

  /// Mock Register
  static Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
  }) async {
    await Future.delayed(_delay);

    if (_mockUsers.containsKey(email)) {
      throw Exception('Email sudah terdaftar');
    }

    final newUser = {
      'id': _mockUsers.length + 1,
      'name': name,
      'email': email,
      'password': password,
      'token': 'mock_token_${email}_${DateTime.now().millisecondsSinceEpoch}',
    };

    _mockUsers[email] = newUser;

    return {
      'success': true,
      'message': 'Pendaftaran berhasil',
      'token': newUser['token'],
      'user': {
        'id': newUser['id'],
        'name': newUser['name'],
        'email': newUser['email'],
      },
    };
  }

  /// Mock Get Products
  static Future<List<Map<String, dynamic>>> getProducts() async {
    await Future.delayed(_delay);

    return [
      {
        'id': 1,
        'name': 'Meja Kayu Jati',
        'price': 1500000,
        'image': 'https://via.placeholder.com/300x200?text=Meja+Kayu',
      },
      {
        'id': 2,
        'name': 'Kursi Minimalis',
        'price': 800000,
        'image': 'https://via.placeholder.com/300x200?text=Kursi',
      },
    ];
  }
}
