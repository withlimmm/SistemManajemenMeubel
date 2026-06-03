import 'package:mebel_online/models/produk.dart';

class CartItem {
  final int idKeranjang;
  final int idPelanggan;
  final int idProduk;
  final int kuantitas;
  final Produk? produk;

  CartItem({
    required this.idKeranjang,
    required this.idPelanggan,
    required this.idProduk,
    required this.kuantitas,
    this.produk,
  });

  factory CartItem.fromJson(Map<String, dynamic> json) {
    return CartItem(
      idKeranjang: json['id_keranjang'] as int,
      idPelanggan: json['id_pelanggan'] as int,
      idProduk: json['id_produk'] as int,
      kuantitas: json['kuantitas'] as int,
      produk: json['produk'] != null ? Produk.fromJson(json['produk']) : null,
    );
  }
}
