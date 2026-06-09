class CustomRequest {
  final int idRequest;
  final String judulRequest;
  final String catatanDesain;
  final String? fileReferensi;
  final String statusRevisi;
  final String? statusProduksi;
  final double? estimasiHarga;
  final String? catatanAdmin;
  final String tglRequest;
  final String? gambarUrl;

  CustomRequest({
    required this.idRequest,
    required this.judulRequest,
    required this.catatanDesain,
    this.fileReferensi,
    required this.statusRevisi,
    this.statusProduksi,
    this.estimasiHarga,
    this.catatanAdmin,
    required this.tglRequest,
    this.gambarUrl,
  });

  factory CustomRequest.fromJson(Map<String, dynamic> json) {
    return CustomRequest(
      idRequest: json['id_request'],
      judulRequest: json['judul_request'],
      catatanDesain: json['catatan_desain'],
      fileReferensi: json['file_referensi'],
      statusRevisi: json['status_revisi'],
      statusProduksi: json['status_produksi'],
      estimasiHarga: json['estimasi_harga'] != null ? double.parse(json['estimasi_harga'].toString()) : null,
      catatanAdmin: json['catatan_admin'],
      tglRequest: json['tgl_request'],
      gambarUrl: json['gambar_url'],
    );
  }
}
