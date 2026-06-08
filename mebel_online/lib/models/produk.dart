import 'package:mebel_online/core/api_config.dart';

/// Model untuk Produk Furnitur
class Produk {
  final int idProduk;
  final int idKategori;
  final String kodeProduk;
  final String namaProduk;
  final String? deskripsiProduk;
  final String kualitasKayu;
  final String? dimensi;
  final double? beratKg;
  final double harga;
  final int stok;
  final String? gambarProduk;
  final bool isActive;
  final String? createdAt;
  final String? updatedAt;

  Produk({
    required this.idProduk,
    required this.idKategori,
    required this.kodeProduk,
    required this.namaProduk,
    this.deskripsiProduk,
    required this.kualitasKayu,
    this.dimensi,
    this.beratKg,
    required this.harga,
    required this.stok,
    this.gambarProduk,
    required this.isActive,
    this.createdAt,
    this.updatedAt,
  });

  /// Factory untuk membuat instance dari JSON API response
  factory Produk.fromJson(Map<String, dynamic> json) {
    return Produk(
      idProduk: json['id_produk'] as int,
      idKategori: json['id_kategori'] as int,
      kodeProduk: json['kode_produk'] as String,
      namaProduk: json['nama_produk'] as String,
      deskripsiProduk: json['deskripsi_produk'] as String?,
      kualitasKayu: json['kualitas_kayu'] as String,
      dimensi: json['dimensi'] as String?,
      beratKg: json['berat_kg'] != null
          ? double.parse(json['berat_kg'].toString())
          : null,
      harga: double.parse(json['harga'].toString()),
      stok: json['stok'] as int,
      gambarProduk: ApiConfig.getImageUrl(json['gambar_produk'] as String?),
      isActive: json['is_active'] == 1 || json['is_active'] == true,
      createdAt: json['created_at'] as String?,
      updatedAt: json['updated_at'] as String?,
    );
  }

  /// Convert ke JSON untuk request
  Map<String, dynamic> toJson() {
    return {
      'id_produk': idProduk,
      'id_kategori': idKategori,
      'kode_produk': kodeProduk,
      'nama_produk': namaProduk,
      'deskripsi_produk': deskripsiProduk,
      'kualitas_kayu': kualitasKayu,
      'dimensi': dimensi,
      'berat_kg': beratKg,
      'harga': harga,
      'stok': stok,
      'gambar_produk': gambarProduk,
      'is_active': isActive ? 1 : 0,
    };
  }

  /// Format harga ke format Rp
  String get hargaFormatted {
    final formatter = NumberFormatter();
    return formatter.formatCurrency(harga);
  }
}

/// Helper class untuk format angka
class NumberFormatter {
  String formatCurrency(double amount) {
    final parts = amount.toStringAsFixed(0).split('');
    String result = '';
    int count = 0;

    for (int i = parts.length - 1; i >= 0; i--) {
      if (count > 0 && count % 3 == 0) {
        result = '.' + result;
      }
      result = parts[i] + result;
      count++;
    }

    return 'Rp $result';
  }
}
