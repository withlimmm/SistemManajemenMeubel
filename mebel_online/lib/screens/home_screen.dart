import 'dart:ui';
import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/main_navigation.dart';
import 'package:mebel_online/screens/product_detail_screen.dart';
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/models/kategori.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/screens/cart_screen.dart' as mebel_cart;
import 'package:mebel_online/screens/welcome_screen.dart';
import 'package:mebel_online/widgets/app_drawer.dart';
import 'package:mebel_online/screens/all_products_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({Key? key}) : super(key: key);

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  late Future<List<Kategori>> _kategoriFuture;
  late Future<List<Produk>> _produkFuture;
  late Future<Map<String, dynamic>> _profileFuture;
  String _searchQuery = '';
  int? _selectedKategoriId;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  void _loadData() {
    setState(() {
      _kategoriFuture = ApiService.getKategori();
      _profileFuture = ApiService.getProfile();
      if (_selectedKategoriId != null) {
        _produkFuture = ApiService.getProdukByKategori(_selectedKategoriId!);
      } else {
        _produkFuture = ApiService.getProduk();
      }
    });
  }

  void _onSearchChanged(String query) {
    setState(() {
      _searchQuery = query;
    });

    if (query.isNotEmpty) {
      setState(() {
        _produkFuture = ApiService.searchProduk(query);
      });
    } else {
      _loadData();
    }
  }

  void _onKategoriSelected(int? kategoriId) {
    setState(() {
      _selectedKategoriId = kategoriId;
      _searchQuery = '';
    });
    _loadData();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.backgroundBeige,
      drawer: const AppDrawer(),
      appBar: AppBar(
        leading: Builder(
          builder: (context) {
            return IconButton(
              icon: const Icon(Icons.menu_rounded),
              onPressed: () {
                Scaffold.of(context).openDrawer();
              },
            );
          }
        ),
        title: const Text('UD. Barokah'),
        centerTitle: true,
        actions: [
          IconButton(
            icon: const Icon(Icons.shopping_cart_outlined),
            onPressed: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const mebel_cart.CartScreen()),
              );
            },
          ),
          IconButton(
            icon: const Icon(Icons.notifications_none_rounded),
            onPressed: () {},
          ),
        ],
      ),
      body: SingleChildScrollView(
        physics: const BouncingScrollPhysics(),
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Greeting
            FutureBuilder<Map<String, dynamic>>(
              future: _profileFuture,
              builder: (context, snapshot) {
                String nama = 'Pelanggan';
                if (snapshot.hasData && snapshot.data != null && snapshot.data!.isNotEmpty) {
                  final data = snapshot.data!;
                  if (data['pelanggan'] != null && data['pelanggan']['nama_lengkap'] != null) {
                    nama = data['pelanggan']['nama_lengkap'];
                  } else if (data['username'] != null) {
                    nama = data['username'];
                  }
                }
                return Text(
                  'Halo, $nama!',
                  style: Theme.of(context).textTheme.displayMedium,
                );
              },
            ),
            const SizedBox(height: 8),
            Text(
              'Temukan furnitur sempurna untuk ruangan Anda.',
              style: Theme.of(
                context,
              ).textTheme.bodyLarge?.copyWith(color: AppTheme.textLight),
            ),
            const SizedBox(height: 24),

            // Search Bar
            TextField(
              onChanged: _onSearchChanged,
              decoration: InputDecoration(
                hintText: 'Cari furnitur...',
                prefixIcon: const Icon(
                  Icons.search_rounded,
                  color: AppTheme.textLight,
                ),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(16),
                  borderSide: BorderSide.none,
                ),
                filled: true,
                fillColor: AppTheme.surfaceWhite,
              ),
            ),
            const SizedBox(height: 24),

            // Categories from API
            FutureBuilder<List<Kategori>>(
              future: _kategoriFuture,
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  return const SizedBox(
                    height: 40,
                    child: Center(child: CircularProgressIndicator()),
                  );
                }

                if (snapshot.hasError) {
                  return const SizedBox(
                    height: 40,
                    child: Center(child: Text('Error loading categories')),
                  );
                }

                final kategoriList = snapshot.data ?? [];
                return ScrollConfiguration(
                  behavior: ScrollConfiguration.of(context).copyWith(
                    dragDevices: {
                      PointerDeviceKind.touch,
                      PointerDeviceKind.mouse,
                      PointerDeviceKind.trackpad,
                    },
                  ),
                  child: SingleChildScrollView(
                    scrollDirection: Axis.horizontal,
                    physics: const BouncingScrollPhysics(parent: AlwaysScrollableScrollPhysics()),
                    child: Row(
                      children: [
                      _buildCategoryChip(
                        'Semua',
                        isSelected: _selectedKategoriId == null,
                        onTap: () => _onKategoriSelected(null),
                      ),
                      ...kategoriList.map((kategori) {
                        return _buildCategoryChip(
                          kategori.namaKategori,
                          isSelected:
                              _selectedKategoriId == kategori.idKategori,
                          onTap: () => _onKategoriSelected(kategori.idKategori),
                        );
                      }).toList(),
                    ],
                  ),
                ),
              );
            },
            ),
            const SizedBox(height: 32),

            // Custom Request Banner
            Container(
              padding: const EdgeInsets.all(24),
              decoration: BoxDecoration(
                color: AppTheme.primaryDarkGreen,
                borderRadius: BorderRadius.circular(20),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Minta Desain Kustom',
                    style: Theme.of(context).textTheme.titleLarge?.copyWith(
                      color: AppTheme.surfaceWhite,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'Wujudkan visi unik Anda dengan pengrajin ahli kami.',
                    style: Theme.of(
                      context,
                    ).textTheme.bodyMedium?.copyWith(color: Colors.white70),
                  ),
                  const SizedBox(height: 20),
                  ElevatedButton.icon(
                    onPressed: () {
                      Navigator.push(
                        context,
                        MaterialPageRoute(
                          builder: (context) =>
                              const MainNavigation(initialIndex: 1),
                        ),
                      );
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppTheme.surfaceWhite,
                      foregroundColor: AppTheme.primaryDarkGreen,
                      minimumSize: const Size(160, 48),
                    ),
                    label: const Text('Mulai Permintaan'),
                    icon: const Icon(Icons.arrow_forward_rounded, size: 18),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 32),

            // Popular Selection Header
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              crossAxisAlignment: CrossAxisAlignment.end,
              children: [
                Text(
                  'Pilihan Populer',
                  style: Theme.of(context).textTheme.titleLarge,
                ),
                GestureDetector(
                  onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) => const AllProductsScreen(),
                      ),
                    );
                  },
                  child: Text(
                    'Lihat Semua',
                    style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                      color: AppTheme.primaryDarkGreen,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),

            // Products Grid from API
            FutureBuilder<List<Produk>>(
              future: _produkFuture,
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  return const Center(
                    child: Padding(
                      padding: EdgeInsets.all(40.0),
                      child: CircularProgressIndicator(),
                    ),
                  );
                }

                if (snapshot.hasError) {
                  return Center(
                    child: Padding(
                      padding: const EdgeInsets.all(40.0),
                      child: Text('Error: ${snapshot.error}'),
                    ),
                  );
                }

                final produkList = snapshot.data ?? [];

                if (produkList.isEmpty) {
                  return const Center(
                    child: Padding(
                      padding: EdgeInsets.all(40.0),
                      child: Text('Tidak ada produk tersedia'),
                    ),
                  );
                }

                double screenWidth = MediaQuery.of(context).size.width;
                int crossAxisCount = screenWidth > 800 ? 4 : (screenWidth > 600 ? 3 : 2);
                double aspectRatio = screenWidth > 600 ? 0.8 : 0.72;

                return GridView.count(
                  shrinkWrap: true,
                  physics: const NeverScrollableScrollPhysics(),
                  crossAxisCount: crossAxisCount,
                  mainAxisSpacing: 16,
                  crossAxisSpacing: 16,
                  childAspectRatio: aspectRatio,
                  children: produkList.map((produk) {
                    return _buildProductCard(context, produk: produk);
                  }).toList(),
                );
              },
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildCategoryChip(
    String label, {
    bool isSelected = false,
    VoidCallback? onTap,
  }) {
    return Container(
      margin: const EdgeInsets.only(right: 12),
      child: FilterChip(
        selected: isSelected,
        label: Text(label),
        labelStyle: TextStyle(
          color: isSelected ? AppTheme.surfaceWhite : AppTheme.textDark,
          fontWeight: isSelected ? FontWeight.bold : FontWeight.normal,
        ),
        backgroundColor: AppTheme.surfaceWhite,
        selectedColor: AppTheme.primaryDarkGreen,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(20),
          side: BorderSide(
            color: isSelected
                ? AppTheme.primaryDarkGreen
                : Colors.grey.shade300,
          ),
        ),
        onSelected: (_) => onTap?.call(),
      ),
    );
  }

  Widget _buildProductCard(BuildContext context, {required Produk produk}) {
    return GestureDetector(
      onTap: () {
        Navigator.push(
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
                        color: AppTheme.primaryDarkGreen,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Text(
                        produk.kualitasKayu.toUpperCase(),
                        style: Theme.of(context).textTheme.labelSmall?.copyWith(
                          color: AppTheme.surfaceWhite,
                        ),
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
                  const SizedBox(height: 8),
                  Row(
                    children: [
                      Text(
                        'Stok: ${produk.stok}',
                        style: Theme.of(context).textTheme.labelSmall?.copyWith(
                          color: AppTheme.textLight,
                        ),
                      ),
                    ],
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
