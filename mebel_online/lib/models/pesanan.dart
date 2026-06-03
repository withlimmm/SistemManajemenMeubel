import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/models/produk.dart'; // Just in case, ensure it's available for NumberFormatter or use a generic one.

class Pesanan {
  final String idPesanan;
  final int idPelanggan;
  final String tglPesanan;
  final double totalHarga;
  final double ongkosKirim;
  final double grandTotal;
  final String statusPesanan;
  final String statusPembayaran;
  final String? alamatPengiriman;
  final String? catatanPesanan;
  final List<DetailPesanan> detailPesanan;

  Pesanan({
    required this.idPesanan,
    required this.idPelanggan,
    required this.tglPesanan,
    required this.totalHarga,
    required this.ongkosKirim,
    required this.grandTotal,
    required this.statusPesanan,
    required this.statusPembayaran,
    this.alamatPengiriman,
    this.catatanPesanan,
    this.detailPesanan = const [],
  });

  factory Pesanan.fromJson(Map<String, dynamic> json) {
    var detailList = json['detail_pesanan'] as List? ?? [];
    return Pesanan(
      idPesanan: json['id_pesanan'] as String,
      idPelanggan: json['id_pelanggan'] as int,
      tglPesanan: json['tgl_pesanan'] as String,
      totalHarga: double.parse(json['total_harga'].toString()),
      ongkosKirim: double.parse(json['ongkos_kirim'].toString()),
      grandTotal: double.parse(json['grand_total'].toString()),
      statusPesanan: json['status_pesanan'] as String,
      statusPembayaran: json['status_pembayaran'] as String,
      alamatPengiriman: json['alamat_pengiriman'] as String?,
      catatanPesanan: json['catatan_pesanan'] as String?,
      detailPesanan: detailList.map((e) => DetailPesanan.fromJson(e)).toList(),
    );
  }
}

class DetailPesanan {
  final int idProduk;
  final int kuantitas;
  final double hargaSatuan;
  final double subtotal;
  final Produk? produk;

  DetailPesanan({
    required this.idProduk,
    required this.kuantitas,
    required this.hargaSatuan,
    required this.subtotal,
    this.produk,
  });

  factory DetailPesanan.fromJson(Map<String, dynamic> json) {
    return DetailPesanan(
      idProduk: json['id_produk'] as int,
      kuantitas: json['kuantitas'] as int,
      hargaSatuan: double.parse(json['harga_satuan'].toString()),
      subtotal: double.parse(json['subtotal'].toString()),
      produk: json['produk'] != null ? Produk.fromJson(json['produk']) : null,
    );
  }
}
