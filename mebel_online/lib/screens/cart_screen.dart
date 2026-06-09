import 'package:flutter/material.dart';
import 'package:geolocator/geolocator.dart';
import 'package:geocoding/geocoding.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/models/cart_item.dart';
import 'package:mebel_online/models/produk.dart';
import 'package:mebel_online/screens/welcome_screen.dart' as mebel_online;
import 'package:mebel_online/widgets/app_drawer.dart';

class CartScreen extends StatefulWidget {
  const CartScreen({Key? key}) : super(key: key);

  @override
  State<CartScreen> createState() => _CartScreenState();
}

class _CartScreenState extends State<CartScreen> {
  late Future<List<CartItem>> _cartFuture;
  final TextEditingController _alamatController = TextEditingController();
  final TextEditingController _catatanController = TextEditingController();

  @override
  void initState() {
    super.initState();
    _loadCart();
  }

  void _loadCart() {
    setState(() {
      _cartFuture = ApiService.getCart();
    });
  }

  Future<void> _removeItem(int cartId) async {
    try {
      await ApiService.removeFromCart(cartId);
      _loadCart();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Item dihapus dari keranjang')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text(e.toString().replaceAll('Exception: ', ''))),
        );
      }
    }
  }

  Future<void> _updateQuantity(int cartId, int newQuantity) async {
    if (newQuantity < 1) return;
    
    // Tampilkan loading dialog
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => const Center(child: CircularProgressIndicator()),
    );

    try {
      await ApiService.updateCartQuantity(cartId, newQuantity);
      if (mounted) Navigator.pop(context); // Tutup loading
      _loadCart(); // Reload cart untuk update total harga
    } catch (e) {
      if (mounted) Navigator.pop(context); // Tutup loading
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.toString().replaceAll('Exception: ', '')),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  Future<void> _processCheckout() async {
    if (_alamatController.text.trim().isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Alamat pengiriman wajib diisi!')),
      );
      return;
    }

    Navigator.pop(context); // Tutup dialog alamat

    // Tampilkan loading dialog
    showDialog(
      context: context,
      barrierDismissible: false,
      builder: (context) => const Center(child: CircularProgressIndicator()),
    );

    try {
      await ApiService.checkout(
        _alamatController.text.trim(),
        _catatanController.text.trim(),
      );
      
      if (mounted) Navigator.pop(context); // Tutup loading

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Checkout berhasil! Menunggu konfirmasi admin.'),
            backgroundColor: AppTheme.primaryDarkGreen,
            duration: Duration(seconds: 3),
          ),
        );
      }
      
      _loadCart(); // Refresh keranjang (seharusnya kosong)
      
    } catch (e) {
      if (mounted) Navigator.pop(context); // Tutup loading
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.toString().replaceAll('Exception: ', '')),
            backgroundColor: Colors.red,
          ),
        );
      }
    }
  }

  void _showModernCheckoutSheet() {
    bool isFetchingLocation = false;
    bool isFetchingProfile = true;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (BuildContext context) {
        return StatefulBuilder(
          builder: (BuildContext context, StateSetter setModalState) {
            
            // Auto-fetch profile data once when sheet opens
            if (isFetchingProfile) {
              ApiService.getProfile().then((profile) {
                if (profile.isNotEmpty && profile['pelanggan'] != null) {
                  final String savedAddress = profile['pelanggan']['alamat_lengkap'] ?? '';
                  if (savedAddress.isNotEmpty && _alamatController.text.isEmpty) {
                    _alamatController.text = savedAddress;
                  }
                }
                setModalState(() {
                  isFetchingProfile = false;
                });
              }).catchError((_) {
                setModalState(() {
                  isFetchingProfile = false;
                });
              });
            }

            Future<void> handleGetLocation() async {
              setModalState(() => isFetchingLocation = true);
              try {
                bool serviceEnabled = await Geolocator.isLocationServiceEnabled();
                if (!serviceEnabled) throw 'Layanan lokasi tidak aktif. Harap nyalakan GPS.';
                
                LocationPermission permission = await Geolocator.checkPermission();
                if (permission == LocationPermission.denied) {
                  permission = await Geolocator.requestPermission();
                  if (permission == LocationPermission.denied) throw 'Izin lokasi ditolak.';
                }
                if (permission == LocationPermission.deniedForever) throw 'Izin lokasi ditolak permanen.';
                
                Position position = await Geolocator.getCurrentPosition();
                List<Placemark> placemarks = await placemarkFromCoordinates(position.latitude, position.longitude);
                if (placemarks.isNotEmpty) {
                  Placemark place = placemarks[0];
                  String address = '';
                  if (place.street != null && place.street!.isNotEmpty) address += '${place.street}, ';
                  if (place.subLocality != null && place.subLocality!.isNotEmpty) address += '${place.subLocality}, ';
                  if (place.locality != null && place.locality!.isNotEmpty) address += '${place.locality}, ';
                  if (place.subAdministrativeArea != null && place.subAdministrativeArea!.isNotEmpty) address += '${place.subAdministrativeArea}, ';
                  if (place.postalCode != null && place.postalCode!.isNotEmpty) address += '${place.postalCode}';
                  
                  _alamatController.text = address;
                }
              } catch (e) {
                ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
              } finally {
                setModalState(() => isFetchingLocation = false);
              }
            }

            return Container(
              padding: EdgeInsets.only(
                bottom: MediaQuery.of(context).viewInsets.bottom,
              ),
              decoration: const BoxDecoration(
                color: AppTheme.surfaceWhite,
                borderRadius: BorderRadius.vertical(top: Radius.circular(30)),
              ),
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(24.0),
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Header with Close Button
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Detail Pengiriman',
                          style: Theme.of(context).textTheme.displayMedium?.copyWith(fontSize: 22),
                        ),
                        IconButton(
                          icon: const Icon(Icons.close_rounded, color: Colors.grey),
                          onPressed: () => Navigator.pop(context),
                          style: IconButton.styleFrom(
                            backgroundColor: Colors.grey.shade100,
                            padding: const EdgeInsets.all(8),
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'Pastikan alamat sudah benar agar pesanan sampai tepat waktu.',
                      style: Theme.of(context).textTheme.bodyMedium?.copyWith(color: AppTheme.textLight),
                    ),
                    const SizedBox(height: 24),

                    // Address Field
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Text(
                          'Alamat Lengkap',
                          style: Theme.of(context).textTheme.bodyLarge?.copyWith(fontWeight: FontWeight.bold),
                        ),
                        if (isFetchingProfile)
                          const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2)),
                      ],
                    ),
                    const SizedBox(height: 8),
                    TextField(
                      controller: _alamatController,
                      maxLines: 3,
                      decoration: InputDecoration(
                        hintText: 'Jalan, RT/RW, Desa, Kecamatan, Kota',
                        filled: true,
                        fillColor: Colors.grey.shade50,
                      ),
                    ),
                    const SizedBox(height: 12),

                    // GPS Button
                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        onPressed: isFetchingLocation ? null : handleGetLocation,
                        icon: isFetchingLocation
                            ? const SizedBox(width: 16, height: 16, child: CircularProgressIndicator(strokeWidth: 2))
                            : const Icon(Icons.my_location_rounded, size: 18),
                        label: Text(isFetchingLocation ? 'Melacak...' : 'Gunakan Lokasi Saat Ini (GPS)'),
                        style: OutlinedButton.styleFrom(
                          foregroundColor: AppTheme.primaryDarkGreen,
                          side: const BorderSide(color: AppTheme.primaryDarkGreen),
                          padding: const EdgeInsets.symmetric(vertical: 12),
                        ),
                      ),
                    ),
                    const SizedBox(height: 24),

                    // Notes Field
                    Text(
                      'Catatan (Opsional)',
                      style: Theme.of(context).textTheme.bodyLarge?.copyWith(fontWeight: FontWeight.bold),
                    ),
                    const SizedBox(height: 8),
                    TextField(
                      controller: _catatanController,
                      maxLines: 2,
                      decoration: InputDecoration(
                        hintText: 'Misal: Titip di pos satpam atau warna rumah',
                        filled: true,
                        fillColor: Colors.grey.shade50,
                      ),
                    ),
                    const SizedBox(height: 32),

                    // Submit Button
                    SizedBox(
                      width: double.infinity,
                      child: ElevatedButton.icon(
                        onPressed: _processCheckout,
                        icon: const Icon(Icons.check_circle_outline_rounded),
                        label: const Text('Konfirmasi & Bayar'),
                        style: ElevatedButton.styleFrom(
                          padding: const EdgeInsets.symmetric(vertical: 16),
                          textStyle: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                        ),
                      ),
                    ),
                    const SizedBox(height: 16),
                  ],
                ),
              ),
            );
          }
        );
      },
    );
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
            icon: const Icon(Icons.notifications_none_rounded),
            onPressed: () {},
          ),
        ],
      ),
      body: FutureBuilder<List<CartItem>>(
        future: _cartFuture,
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
                        // Kembali ke welcome screen (login)
                        Navigator.pushAndRemoveUntil(
                          context,
                          MaterialPageRoute(builder: (context) => const mebel_online.WelcomeScreen()), // Pastikan WelcomeScreen di-import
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
            return Center(
              child: Text('Error: ${snapshot.error}'),
            );
          }

          final cartItems = snapshot.data ?? [];

          if (cartItems.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Icon(Icons.shopping_cart_outlined, size: 80, color: Colors.grey.shade400),
                  const SizedBox(height: 16),
                  const Text(
                    'Keranjang masih kosong',
                    style: TextStyle(fontSize: 18, color: Colors.grey),
                  ),
                ],
              ),
            );
          }

          // Hitung total
          double subtotal = 0;
          for (var item in cartItems) {
            if (item.produk != null) {
              subtotal += item.produk!.harga * item.kuantitas;
            }
          }

          final formatter = NumberFormatter();
          final String subtotalFormatted = formatter.formatCurrency(subtotal);

          return SingleChildScrollView(
            physics: const BouncingScrollPhysics(),
            padding: const EdgeInsets.all(20.0),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Keranjang Anda',
                  style: Theme.of(context).textTheme.displayMedium?.copyWith(
                    fontSize: 26,
                  ),
                ),
                const SizedBox(height: 8),
                Text(
                  'Tinjau barang Anda dan lanjutkan ke pembayaran.',
                  style: Theme.of(context).textTheme.bodyLarge?.copyWith(
                    color: AppTheme.textLight,
                  ),
                ),
                const SizedBox(height: 24),

                // Daftar Keranjang
                ...cartItems.map((item) => _buildCartItem(item)).toList(),

                const SizedBox(height: 32),

                // Summary
                Container(
                  padding: const EdgeInsets.all(24),
                  decoration: BoxDecoration(
                    color: AppTheme.surfaceWhite,
                    borderRadius: BorderRadius.circular(20),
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
                      Text(
                        'Ringkasan',
                        style: Theme.of(context).textTheme.titleLarge,
                      ),
                      const SizedBox(height: 20),
                      _buildSummaryRow('Subtotal (${cartItems.length} item)', subtotalFormatted),
                      const SizedBox(height: 12),
                      _buildSummaryRow('Pengiriman', 'Dihitung admin nanti'),
                      const Padding(
                        padding: EdgeInsets.symmetric(vertical: 16.0),
                        child: Divider(color: Color(0xFFEEEEEE)),
                      ),
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Expanded(
                            child: Text(
                              'Estimasi Total',
                              style: Theme.of(context).textTheme.titleLarge?.copyWith(fontWeight: FontWeight.bold),
                            ),
                          ),
                          const SizedBox(width: 8),
                          Flexible(
                            child: Text(
                              subtotalFormatted,
                              style: Theme.of(context).textTheme.displayMedium?.copyWith(
                                color: AppTheme.primaryDarkGreen,
                                fontSize: 24,
                              ),
                              textAlign: TextAlign.right,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 32),

                // Proceed Button
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    onPressed: _showModernCheckoutSheet,
                    icon: const Icon(Icons.lock_outline_rounded, size: 20),
                    label: const Text('LANJUTKAN PEMBAYARAN'),
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 18),
                      textStyle: const TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                      elevation: 4,
                    ),
                  ),
                ),
                const SizedBox(height: 32),
              ],
            ),
          );
        },
      ),
    );
  }

  Widget _buildCartItem(CartItem item) {
    final produk = item.produk;
    if (produk == null) return const SizedBox();

    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      padding: const EdgeInsets.all(12),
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
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Item Image
          ClipRRect(
            borderRadius: BorderRadius.circular(12),
            child: Image.network(
              produk.gambarProduk ?? '',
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
          // Item Details
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Text(
                        produk.namaProduk,
                        style: const TextStyle(
                          fontWeight: FontWeight.bold,
                          fontSize: 16,
                        ),
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                      ),
                    ),
                    IconButton(
                      icon: const Icon(Icons.close_rounded, color: Colors.grey, size: 20),
                      onPressed: () => _removeItem(item.idKeranjang),
                      padding: EdgeInsets.zero,
                      constraints: const BoxConstraints(),
                    ),
                  ],
                ),
                const SizedBox(height: 4),
                Text(
                  'Material: ${produk.kualitasKayu}',
                  style: TextStyle(
                    color: Colors.grey.shade600,
                    fontSize: 12,
                  ),
                ),
                const SizedBox(height: 12),
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      produk.hargaFormatted,
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 16,
                        color: AppTheme.primaryDarkGreen,
                      ),
                    ),
                    // Kuantitas Dinamis
                    Container(
                      decoration: BoxDecoration(
                        color: AppTheme.backgroundBeige,
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Row(
                        children: [
                          IconButton(
                            icon: const Icon(Icons.remove, size: 16),
                            onPressed: () => _updateQuantity(item.idKeranjang, item.kuantitas - 1),
                            padding: EdgeInsets.zero,
                            constraints: const BoxConstraints(minWidth: 32, minHeight: 32),
                          ),
                          Text('${item.kuantitas}', style: const TextStyle(fontWeight: FontWeight.bold)),
                          IconButton(
                            icon: const Icon(Icons.add, size: 16),
                            onPressed: () => _updateQuantity(item.idKeranjang, item.kuantitas + 1),
                            padding: EdgeInsets.zero,
                            constraints: const BoxConstraints(minWidth: 32, minHeight: 32),
                          ),
                        ],
                      ),
                    )
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSummaryRow(String title, String value) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Expanded(
          child: Text(
            title,
            style: const TextStyle(color: AppTheme.textLight, fontSize: 14),
          ),
        ),
        const SizedBox(width: 16),
        Flexible(
          child: Text(
            value,
            style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
            textAlign: TextAlign.right,
          ),
        ),
      ],
    );
  }
}
