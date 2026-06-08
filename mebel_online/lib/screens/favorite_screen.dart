import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/services/favorite_service.dart';
import 'package:mebel_online/screens/product_detail_screen.dart';

class FavoriteScreen extends StatefulWidget {
  const FavoriteScreen({Key? key}) : super(key: key);

  @override
  State<FavoriteScreen> createState() => _FavoriteScreenState();
}

class _FavoriteScreenState extends State<FavoriteScreen> {
  late Future<List<Produk>> _favoriteProdukFuture;

  @override
  void initState() {
    super.initState();
    _loadFavorites();
  }

  void _loadFavorites() {
    setState(() {
      _favoriteProdukFuture = _fetchFavoriteProducts();
    });
  }

  Future<List<Produk>> _fetchFavoriteProducts() async {
    final favoriteIds = await FavoriteService.getFavorites();
    if (favoriteIds.isEmpty) {
      return [];
    }
    
    // Fetch all favorite products by ID
    final List<Produk> products = [];
    for (int id in favoriteIds) {
      try {
        final produk = await ApiService.getProdukById(id);
        products.add(produk);
      } catch (e) {
        // Abaikan jika gagal mengambil 1 produk (misal produk dihapus di server)
        debugPrint('Gagal mengambil produk favorit dengan id $id: $e');
      }
    }
    return products;
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.backgroundBeige,
      appBar: AppBar(
        title: const Text('Produk Disukai'),
        centerTitle: true,
      ),
      body: FutureBuilder<List<Produk>>(
        future: _favoriteProdukFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }

          if (snapshot.hasError) {
            return Center(
              child: Text('Terjadi kesalahan: ${snapshot.error}'),
            );
          }

          final products = snapshot.data ?? [];

          if (products.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.favorite_border_rounded, size: 80, color: Colors.grey.shade400),
                  const SizedBox(height: 16),
                  const Text(
                    'Belum ada produk yang disukai',
                    style: TextStyle(fontSize: 18, color: Colors.grey),
                  ),
                ],
              ),
            );
          }

          double screenWidth = MediaQuery.of(context).size.width;
          int crossAxisCount = screenWidth > 800 ? 4 : (screenWidth > 600 ? 3 : 2);
          double aspectRatio = screenWidth > 600 ? 0.8 : 0.72;

          return RefreshIndicator(
            onRefresh: () async {
              _loadFavorites();
            },
            child: SingleChildScrollView(
              physics: const AlwaysScrollableScrollPhysics(parent: BouncingScrollPhysics()),
              padding: const EdgeInsets.all(20.0),
              child: GridView.count(
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                crossAxisCount: crossAxisCount,
                mainAxisSpacing: 16,
                crossAxisSpacing: 16,
                childAspectRatio: aspectRatio,
                children: products.map((produk) {
                  return _buildProductCard(context, produk: produk);
                }).toList(),
              ),
            ),
          );
        },
      ),
    );
  }

  Widget _buildProductCard(BuildContext context, {required Produk produk}) {
    return GestureDetector(
      onTap: () async {
        await Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => ProductDetailScreen(
              productId: produk.idProduk,
              title: produk.namaProduk,
              price: produk.hargaFormatted,
              imageUrl: produk.gambarProduk ?? '',
            ),
          ),
        );
        // Reload favorites after returning in case the user un-liked it
        _loadFavorites();
      },
      child: Container(
        decoration: BoxDecoration(
          color: AppTheme.surfaceWhite,
          borderRadius: BorderRadius.circular(20),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.03),
              blurRadius: 10,
              offset: const Offset(0, 5),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Image
            Expanded(
              child: Stack(
                children: [
                  ClipRRect(
                    borderRadius: const BorderRadius.only(
                      topLeft: Radius.circular(20),
                      topRight: Radius.circular(20),
                    ),
                    child: Image.network(
                      produk.gambarProduk ?? '',
                      width: double.infinity,
                      fit: BoxFit.cover,
                      errorBuilder: (context, error, stackTrace) {
                        return Container(
                          color: Colors.grey[300],
                          child: const Center(
                            child: Icon(Icons.image_not_supported),
                          ),
                        );
                      },
                    ),
                  ),
                  Positioned(
                    top: 12,
                    right: 12,
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 8,
                        vertical: 4,
                      ),
                      decoration: BoxDecoration(
                        color: AppTheme.surfaceWhite.withOpacity(0.9),
                        shape: BoxShape.circle,
                        boxShadow: [
                          BoxShadow(color: Colors.black.withOpacity(0.1), blurRadius: 4),
                        ],
                      ),
                      child: const Padding(
                        padding: EdgeInsets.all(4.0),
                        child: Icon(Icons.favorite_rounded, color: Colors.red, size: 16),
                      ),
                    ),
                  ),
                ],
              ),
            ),
            // Details
            Padding(
              padding: const EdgeInsets.all(12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    produk.namaProduk,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                  const SizedBox(height: 4),
                  Text(
                    produk.hargaFormatted,
                    style: Theme.of(context).textTheme.labelLarge?.copyWith(
                      color: AppTheme.primaryDarkGreen,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
