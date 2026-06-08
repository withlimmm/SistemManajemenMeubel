import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/services/favorite_service.dart';

class ProductDetailScreen extends StatefulWidget {
  final String? title;
  final String? price;
  final String? imageUrl;
  final int? productId;

  const ProductDetailScreen({
    Key? key,
    this.title,
    this.price,
    this.imageUrl,
    this.productId,
  }) : super(key: key);

  @override
  State<ProductDetailScreen> createState() => _ProductDetailScreenState();
}

class _ProductDetailScreenState extends State<ProductDetailScreen> {
  late Future<Produk> _produkFuture;
  int _quantity = 1;
  bool _isFavorite = false;

  @override
  void initState() {
    super.initState();
    if (widget.productId != null) {
      _produkFuture = ApiService.getProdukById(widget.productId!);
      _checkFavorite();
    }
  }

  Future<void> _checkFavorite() async {
    if (widget.productId != null) {
      final isFav = await FavoriteService.isFavorite(widget.productId!);
      if (mounted) {
        setState(() {
          _isFavorite = isFav;
        });
      }
    }
  }

  Future<void> _toggleFavorite() async {
    if (widget.productId != null) {
      await FavoriteService.toggleFavorite(widget.productId!);
      if (mounted) {
        setState(() {
          _isFavorite = !_isFavorite;
        });
        
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(_isFavorite ? 'Ditambahkan ke Produk Disukai' : 'Dihapus dari Produk Disukai'),
            duration: const Duration(seconds: 1),
            behavior: SnackBarBehavior.floating,
          ),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (widget.productId != null) {
      return FutureBuilder<Produk>(
        future: _produkFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return Scaffold(
              backgroundColor: AppTheme.backgroundBeige,
              body: const Center(child: CircularProgressIndicator()),
            );
          }

          if (snapshot.hasError) {
            return Scaffold(
              backgroundColor: AppTheme.backgroundBeige,
              appBar: AppBar(title: const Text('Error')),
              body: Center(child: Text('Error: ${snapshot.error}')),
            );
          }

          if (!snapshot.hasData) {
            return Scaffold(
              backgroundColor: AppTheme.backgroundBeige,
              appBar: AppBar(title: const Text('Produk Tidak Ditemukan')),
              body: const Center(child: Text('Produk tidak ditemukan')),
            );
          }

          return _buildDetailScreen(context, snapshot.data!);
        },
      );
    } else {
      // Fallback untuk data dari constructor (legacy)
      return _buildLegacyDetailScreen(context);
    }
  }

  Widget _buildDetailScreen(BuildContext context, Produk produk) {
    return _buildDetailScreenContent(
      context,
      title: produk.namaProduk,
      price: produk.hargaFormatted,
      imageUrl: produk.gambarProduk ?? '',
      deskripsi: produk.deskripsiProduk ?? 'Tidak ada deskripsi.',
      dimensi: produk.dimensi ?? 'Tidak tersedia',
      berat: produk.beratKg ?? 0,
    );
  }

  Widget _buildLegacyDetailScreen(BuildContext context) {
    return _buildDetailScreenContent(
      context,
      title: widget.title ?? 'Produk',
      price: widget.price ?? 'Rp 0',
      imageUrl: widget.imageUrl ?? '',
      deskripsi: 'Tidak ada deskripsi.',
      dimensi: '-',
      berat: 0,
    );
  }

  Widget _buildDetailScreenContent(
    BuildContext context, {
    required String title,
    required String price,
    required String imageUrl,
    required String deskripsi,
    required String dimensi,
    required double berat,
  }) {
    return Scaffold(
      backgroundColor: AppTheme.backgroundBeige,
      body: Stack(
        children: [
          // Content
          SingleChildScrollView(
            physics: const BouncingScrollPhysics(),
            padding: const EdgeInsets.only(bottom: 120),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Product Image
                SizedBox(
                  height: MediaQuery.of(context).size.height * 0.45,
                  width: double.infinity,
                  child: Image.network(
                    imageUrl,
                    fit: BoxFit.cover,
                    errorBuilder: (context, error, stackTrace) => Container(
                      color: Colors.grey.shade300,
                      child: const Icon(
                        Icons.image_not_supported_outlined,
                        color: Colors.grey,
                        size: 50,
                      ),
                    ),
                  ),
                ),

                // Details Area
                Container(
                  transform: Matrix4.translationValues(0.0, -30.0, 0.0),
                  decoration: const BoxDecoration(
                    color: AppTheme.backgroundBeige,
                    borderRadius: BorderRadius.vertical(
                      top: Radius.circular(30),
                    ),
                  ),
                  padding: const EdgeInsets.all(24.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Title & Status
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Expanded(
                            child: Text(
                              title,
                              style: Theme.of(
                                context,
                              ).textTheme.displayMedium?.copyWith(fontSize: 28),
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 6,
                            ),
                            decoration: BoxDecoration(
                              color: Colors.green.shade50,
                              borderRadius: BorderRadius.circular(20),
                              border: Border.all(color: Colors.green.shade200),
                            ),
                            child: Text(
                              'Tersedia',
                              style: TextStyle(
                                color: Colors.green.shade700,
                                fontSize: 12,
                                fontWeight: FontWeight.bold,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      // Price
                      Text(
                        price,
                        style: Theme.of(context).textTheme.displayLarge
                            ?.copyWith(
                              color: AppTheme.primaryDarkGreen,
                              fontSize: 24,
                            ),
                      ),
                      const SizedBox(height: 32),

                      // Features Grid
                      Row(
                        children: [
                          Expanded(
                            child: _buildFeatureCard(
                              'Material',
                              'Jati Solid',
                              Icons.forest_outlined,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: _buildFeatureCard(
                              'Ukuran (cm)',
                              dimensi,
                              Icons.straighten_outlined,
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: _buildFeatureCard(
                              'Berat (kg)',
                              berat.toStringAsFixed(1),
                              Icons.scale_outlined,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 32),

                      // Description
                      Text(
                        'Deskripsi',
                        style: Theme.of(context).textTheme.titleLarge,
                      ),
                      const SizedBox(height: 12),
                      Text(
                        deskripsi,
                        style: TextStyle(
                          color: AppTheme.textLight,
                          fontSize: 15,
                          height: 1.6,
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
          ),

          // Custom App Bar Elements (Overlay)
          Positioned(
            top: MediaQuery.of(context).padding.top + 10,
            left: 20,
            child: _buildCircleButton(
              Icons.arrow_back_rounded,
              () => Navigator.pop(context),
            ),
          ),
          Positioned(
            top: MediaQuery.of(context).padding.top + 10,
            right: 20,
            child: Row(
              children: [
                _buildCircleButton(
                  _isFavorite ? Icons.favorite_rounded : Icons.favorite_border_rounded, 
                  _toggleFavorite,
                  iconColor: _isFavorite ? Colors.red : null,
                ),
                const SizedBox(width: 12),
                _buildCircleButton(Icons.share_outlined, () {}),
              ],
            ),
          ),

          // Bottom Bar (Add to Cart)
          Positioned(
            bottom: 0,
            left: 0,
            right: 0,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 20),
              decoration: BoxDecoration(
                color: AppTheme.surfaceWhite,
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withOpacity(0.05),
                    blurRadius: 20,
                    offset: const Offset(0, -5),
                  ),
                ],
              ),
              child: SafeArea(
                child: Row(
                  children: [
                    // Quantity
                    Container(
                      height: 56,
                      decoration: BoxDecoration(
                        color: AppTheme.backgroundBeige,
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Row(
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove),
                            onPressed: () {
                              setState(() {
                                if (_quantity > 1) _quantity--;
                              });
                            },
                          ),
                          Padding(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 8.0,
                            ),
                            child: Text(
                              '$_quantity',
                              style: const TextStyle(
                                fontWeight: FontWeight.bold,
                                fontSize: 18,
                              ),
                            ),
                          ),
                          IconButton(
                            icon: const Icon(Icons.add),
                            onPressed: () {
                              setState(() {
                                _quantity++;
                              });
                            },
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(width: 16),
                    // Add to Cart Button
                    Expanded(
                      child: ElevatedButton.icon(
                        onPressed: () async {
                          if (widget.productId == null) return;
                          
                          // Tampilkan loading dialog
                          showDialog(
                            context: context,
                            barrierDismissible: false,
                            builder: (context) => const Center(
                              child: CircularProgressIndicator(),
                            ),
                          );

                          try {
                            await ApiService.addToCart(
                                widget.productId!, _quantity);
                            // Tutup loading
                            if (mounted) Navigator.pop(context);
                            
                            if (mounted) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(
                                  content: Text(
                                    '$_quantity item ditambahkan ke keranjang',
                                  ),
                                  backgroundColor: AppTheme.primaryDarkGreen,
                                  duration: const Duration(seconds: 2),
                                ),
                              );
                            }
                          } catch (e) {
                            // Tutup loading
                            if (mounted) Navigator.pop(context);
                            
                            if (mounted) {
                              ScaffoldMessenger.of(context).showSnackBar(
                                SnackBar(
                                  content: Text(e.toString().replaceAll('Exception: ', '')),
                                  backgroundColor: Colors.red,
                                  duration: const Duration(seconds: 3),
                                ),
                              );
                            }
                          }
                        },
                        icon: const Icon(Icons.shopping_cart_outlined),
                        label: const Text('Tambahkan ke Keranjang'),
                        style: ElevatedButton.styleFrom(
                          minimumSize: const Size(double.infinity, 56),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCircleButton(IconData icon, VoidCallback onPressed, {Color? iconColor}) {
    return Container(
      decoration: BoxDecoration(
        color: AppTheme.surfaceWhite.withOpacity(0.9),
        shape: BoxShape.circle,
        boxShadow: [
          BoxShadow(color: Colors.black.withOpacity(0.1), blurRadius: 8),
        ],
      ),
      child: IconButton(
        icon: Icon(icon, color: iconColor ?? AppTheme.textDark),
        onPressed: onPressed,
      ),
    );
  }

  Widget _buildFeatureCard(String title, String value, IconData icon) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 16, horizontal: 4),
      decoration: BoxDecoration(
        color: AppTheme.surfaceWhite,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Column(
        children: [
          Icon(icon, color: AppTheme.accentBrown, size: 28),
          const SizedBox(height: 12),
          Text(
            title,
            style: const TextStyle(fontSize: 11, color: AppTheme.textLight),
            textAlign: TextAlign.center,
            maxLines: 1,
            overflow: TextOverflow.ellipsis,
          ),
          const SizedBox(height: 4),
          Text(
            value,
            style: const TextStyle(fontSize: 12, fontWeight: FontWeight.bold),
            textAlign: TextAlign.center,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
          ),
        ],
      ),
    );
  }
}
