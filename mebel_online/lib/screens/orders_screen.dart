import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/models/pesanan.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:intl/intl.dart';
import 'package:mebel_online/screens/cart_screen.dart' as mebel_cart;
import 'package:mebel_online/screens/welcome_screen.dart' as mebel_online;
import 'package:mebel_online/widgets/app_drawer.dart';

class OrdersScreen extends StatefulWidget {
  const OrdersScreen({Key? key}) : super(key: key);

  @override
  State<OrdersScreen> createState() => _OrdersScreenState();
}

class _OrdersScreenState extends State<OrdersScreen> {
  late Future<List<Pesanan>> _pesananFuture;

  @override
  void initState() {
    super.initState();
    _loadPesanan();
  }

  void _loadPesanan() {
    setState(() {
      _pesananFuture = ApiService.getPesanan();
    });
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
      body: Column(
        children: [
          // Custom Tab Bar
          Container(
            decoration: const BoxDecoration(
              border: Border(bottom: BorderSide(color: Color(0xFFEEEEEE))),
            ),
            child: Row(
              children: [
                Expanded(
                  child: Container(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    decoration: const BoxDecoration(
                      border: Border(
                        bottom: BorderSide(color: AppTheme.primaryDarkGreen, width: 2),
                      ),
                    ),
                    child: const Center(
                      child: Text(
                        'Pesanan Saya',
                        style: TextStyle(fontWeight: FontWeight.bold, color: AppTheme.textDark),
                      ),
                    ),
                  ),
                ),
                Expanded(
                  child: Container(
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    child: Row(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        const Text(
                          'Notifikasi',
                          style: TextStyle(color: AppTheme.textLight),
                        ),
                        const SizedBox(width: 6),
                        Container(
                          width: 8,
                          height: 8,
                          decoration: const BoxDecoration(
                            color: Colors.red,
                            shape: BoxShape.circle,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
          
          Expanded(
            child: FutureBuilder<List<Pesanan>>(
              future: _pesananFuture,
              builder: (context, snapshot) {
                if (snapshot.connectionState == ConnectionState.waiting) {
                  return const Center(child: CircularProgressIndicator());
                }

                if (snapshot.hasError) {
                  final errorStr = snapshot.error.toString();
                  if (errorStr.contains('401') || errorStr.toLowerCase().contains('unauthenticated')) {
                    return Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.lock_outline_rounded, size: 80, color: Colors.grey.shade400),
                          const SizedBox(height: 16),
                          const Text(
                            'Silakan masuk terlebih dahulu',
                            style: TextStyle(fontSize: 18, color: Colors.grey),
                          ),
                          const SizedBox(height: 16),
                          ElevatedButton(
                            onPressed: () {
                              Navigator.pushAndRemoveUntil(
                                context,
                                MaterialPageRoute(builder: (context) => const mebel_online.WelcomeScreen()),
                                (route) => false,
                              );
                            },
                            style: ElevatedButton.styleFrom(backgroundColor: AppTheme.primaryDarkGreen, foregroundColor: Colors.white),
                            child: const Text('Ke Halaman Login'),
                          ),
                        ],
                      ),
                    );
                  }
                  return Center(child: Text('Error: ${snapshot.error}'));
                }

                final pesananList = snapshot.data ?? [];

                if (pesananList.isEmpty) {
                  return Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(Icons.receipt_long_outlined, size: 80, color: Colors.grey.shade400),
                        const SizedBox(height: 16),
                        const Text(
                          'Belum ada pesanan',
                          style: TextStyle(fontSize: 18, color: Colors.grey),
                        ),
                      ],
                    ),
                  );
                }

                return ListView.separated(
                  padding: const EdgeInsets.all(20.0),
                  itemCount: pesananList.length,
                  separatorBuilder: (context, index) => const SizedBox(height: 20),
                  itemBuilder: (context, index) {
                    final pesanan = pesananList[index];
                    return _buildOrderCardFromModel(context, pesanan);
                  },
                );
              },
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrderCardFromModel(BuildContext context, Pesanan pesanan) {
    bool isProduction = pesanan.statusPesanan != 'Selesai' && pesanan.statusPesanan != 'Dibatalkan';
    
    // Ambil produk pertama untuk ditampilkan fotonya
    Produk? produkUtama;
    String productName = 'Pesanan Kustom';
    if (pesanan.detailPesanan.isNotEmpty) {
      produkUtama = pesanan.detailPesanan.first.produk;
      if (produkUtama != null) {
        productName = produkUtama.namaProduk;
        if (pesanan.detailPesanan.length > 1) {
          productName += ' (+${pesanan.detailPesanan.length - 1} lainnya)';
        }
      }
    }

    String imageUrl = produkUtama?.gambarProduk ?? '';
    
    // Format tanggal
    String datePlaced = pesanan.tglPesanan;
    try {
      final DateTime dt = DateTime.parse(pesanan.tglPesanan);
      datePlaced = DateFormat('dd MMM yyyy').format(dt);
    } catch (e) {
      // Abaikan jika format salah
    }

    final formatter = NumberFormatter();

    return Container(
      decoration: BoxDecoration(
        color: AppTheme.surfaceWhite,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.02),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Top accent line
          Container(
            height: 4,
            decoration: BoxDecoration(
              color: isProduction ? AppTheme.primaryDarkGreen : Colors.grey.shade300,
              borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
            ),
          ),
          Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Header
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'PESANAN ${pesanan.idPesanan}',
                      style: const TextStyle(
                        color: AppTheme.textLight,
                        fontSize: 12,
                        letterSpacing: 0.5,
                      ),
                    ),
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                      decoration: BoxDecoration(
                        color: isProduction ? AppTheme.primaryDarkGreen : Colors.grey.shade100,
                        borderRadius: BorderRadius.circular(20),
                      ),
                      child: Row(
                        mainAxisSize: MainAxisSize.min,
                        children: [
                          if (isProduction)
                            const Padding(
                              padding: EdgeInsets.only(right: 6),
                              child: Icon(Icons.handyman_rounded, size: 14, color: AppTheme.surfaceWhite),
                            ),
                          Text(
                            pesanan.statusPesanan,
                            style: TextStyle(
                              color: isProduction ? AppTheme.surfaceWhite : AppTheme.textLight,
                              fontSize: 12,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(
                  productName,
                  style: Theme.of(context).textTheme.titleLarge?.copyWith(fontSize: 18),
                ),
                const SizedBox(height: 16),

                // Details Area
                Row(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    ClipRRect(
                      borderRadius: BorderRadius.circular(8),
                      child: Image.network(
                        imageUrl,
                        width: 80,
                        height: 80,
                        fit: BoxFit.cover,
                        errorBuilder: (context, error, stackTrace) => Container(
                          width: 80,
                          height: 80,
                          color: Colors.grey.shade200,
                          child: const Icon(Icons.image_not_supported_outlined, color: Colors.grey),
                        ),
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('Dipesan: $datePlaced', style: const TextStyle(color: AppTheme.textDark)),
                          const SizedBox(height: 4),
                          Text(
                            'Total: ${formatter.formatCurrency(pesanan.grandTotal)}',
                            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 15),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            'Pembayaran: ${pesanan.statusPembayaran}',
                            style: TextStyle(color: pesanan.statusPembayaran == 'Lunas' ? AppTheme.primaryDarkGreen : Colors.orange),
                          ),
                          const SizedBox(height: 8),
                          Row(
                            children: [
                              const Text('Lihat Detail', style: TextStyle(color: AppTheme.textDark)),
                              const SizedBox(width: 4),
                              const Icon(Icons.chevron_right_rounded, size: 18),
                            ],
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
                
                if (pesanan.statusPesanan == 'Menunggu Pembayaran' || pesanan.statusPesanan == 'Menunggu Ongkir') ...[
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 16.0),
                    child: Divider(color: Color(0xFFEEEEEE)),
                  ),
                  SizedBox(
                    width: double.infinity,
                    child: OutlinedButton(
                      onPressed: () {
                        // TODO: Implementasi bayar / upload bukti transfer
                        ScaffoldMessenger.of(context).showSnackBar(
                          const SnackBar(content: Text('Fitur Upload Bukti Transfer belum diimplementasikan di UI')),
                        );
                      },
                      style: OutlinedButton.styleFrom(
                        foregroundColor: AppTheme.primaryDarkGreen,
                        side: const BorderSide(color: AppTheme.primaryDarkGreen),
                      ),
                      child: const Text('Upload Bukti Transfer'),
                    ),
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }
}
