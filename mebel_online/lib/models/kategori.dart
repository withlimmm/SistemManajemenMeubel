/// Model untuk Kategori Produk
class Kategori {
  final int idKategori;
  final String namaKategori;
  final String slug;
  final String? deskripsi;
  final bool isActive;

  Kategori({
    required this.idKategori,
    required this.namaKategori,
    required this.slug,
    this.deskripsi,
    required this.isActive,
  });

  /// Factory untuk membuat instance dari JSON API response
  factory Kategori.fromJson(Map<String, dynamic> json) {
    return Kategori(
      idKategori: json['id_kategori'] as int,
      namaKategori: json['nama_kategori'] as String,
      slug: json['slug'] as String,
      deskripsi: json['deskripsi'] as String?,
      isActive: json['is_active'] == 1 || json['is_active'] == true,
    );
  }

  /// Convert ke JSON untuk request
  Map<String, dynamic> toJson() {
    return {
      'id_kategori': idKategori,
      'nama_kategori': namaKategori,
      'slug': slug,
      'deskripsi': deskripsi,
      'is_active': isActive ? 1 : 0,
    };
  }
}
