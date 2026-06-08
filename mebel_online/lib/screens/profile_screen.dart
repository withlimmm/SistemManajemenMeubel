import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/welcome_screen.dart';
import 'package:mebel_online/screens/cart_screen.dart' as mebel_cart;
import 'package:mebel_online/services/api_service.dart';
import 'package:mebel_online/widgets/app_drawer.dart';
import 'package:mebel_online/screens/favorite_screen.dart';

class ProfileScreen extends StatefulWidget {
  const ProfileScreen({Key? key}) : super(key: key);

  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  late Future<Map<String, dynamic>> _profileFuture;

  @override
  void initState() {
    super.initState();
    _profileFuture = ApiService.getProfile();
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
        title: const Text('Akun'),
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
            icon: const Icon(Icons.settings_outlined),
            onPressed: () {},
          ),
        ],
      ),
      body: SingleChildScrollView(
        physics: const BouncingScrollPhysics(),
        padding: const EdgeInsets.all(20.0),
        child: Column(
          children: [
            // Profile Header
            FutureBuilder<Map<String, dynamic>>(
              future: _profileFuture,
              builder: (context, snapshot) {
                String nama = 'Loading...';
                String email = 'Loading...';

                if (snapshot.hasData && snapshot.data != null && snapshot.data!.isNotEmpty) {
                  final data = snapshot.data!;
                  if (data['pelanggan'] != null && data['pelanggan']['nama_lengkap'] != null) {
                    nama = data['pelanggan']['nama_lengkap'];
                  } else if (data['username'] != null) {
                    nama = data['username'];
                  }
                  
                  if (data['email'] != null) {
                    email = data['email'];
                  }
                } else if (snapshot.hasError) {
                  nama = 'Gagal memuat';
                  email = '-';
                }

                return Container(
                  width: double.infinity,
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
                    children: [
                      Stack(
                        alignment: Alignment.bottomRight,
                        children: [
                          Container(
                            width: 100,
                            height: 100,
                            decoration: BoxDecoration(
                              shape: BoxShape.circle,
                              border: Border.all(color: AppTheme.highlightOrange, width: 3),
                              image: const DecorationImage(
                                image: NetworkImage('https://ui-avatars.com/api/?name=User&background=random'),
                                fit: BoxFit.cover,
                              ),
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.all(6),
                            decoration: const BoxDecoration(
                              color: AppTheme.primaryDarkGreen,
                              shape: BoxShape.circle,
                            ),
                            child: const Icon(Icons.edit, color: AppTheme.surfaceWhite, size: 16),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),
                      Text(
                        nama,
                        style: Theme.of(context).textTheme.displayMedium?.copyWith(fontSize: 24),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        email,
                        style: const TextStyle(color: AppTheme.textLight),
                      ),
                      const SizedBox(height: 12),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
                        decoration: BoxDecoration(
                          color: Colors.grey.shade200,
                          borderRadius: BorderRadius.circular(20),
                        ),
                        child: Row(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.verified_user_rounded, size: 16, color: AppTheme.primaryDarkGreen),
                            const SizedBox(width: 6),
                            Text(
                              'Member Terverifikasi',
                              style: TextStyle(
                                color: Colors.grey.shade800,
                                fontWeight: FontWeight.bold,
                                fontSize: 12,
                              ),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ),
                );
              }
            ),
            const SizedBox(height: 24),

            // Menu Section 1
            Container(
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
                children: [
                  _buildMenuItem(Icons.person_outline, 'Akun Saya'),
                  _buildDivider(),
                  _buildMenuItem(Icons.location_on_outlined, 'Alamat Pengiriman'),
                  _buildDivider(),
                  _buildMenuItem(Icons.credit_card_outlined, 'Metode Pembayaran'),
                  _buildDivider(),
                  _buildMenuItem(Icons.history_rounded, 'Riwayat Pesanan'),
                  _buildDivider(),
                  _buildMenuItem(Icons.favorite_outline_rounded, 'Produk Disukai', onTap: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(builder: (context) => const FavoriteScreen()),
                    );
                  }),
                  _buildDivider(),
                  _buildMenuItem(Icons.help_outline_rounded, 'Pusat Bantuan', showBottomBorder: false),
                ],
              ),
            ),
            const SizedBox(height: 24),

            // Menu Section 2 - Settings
            const Align(
              alignment: Alignment.centerLeft,
              child: Text(
                'PENGATURAN AKUN',
                style: TextStyle(
                  color: AppTheme.textLight,
                  fontWeight: FontWeight.bold,
                  letterSpacing: 0.5,
                  fontSize: 12,
                ),
              ),
            ),
            const SizedBox(height: 12),
            Container(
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
                children: [
                  _buildMenuItem(null, 'Edit Profil'),
                  _buildDivider(),
                  _buildMenuItem(null, 'Ubah Kata Sandi', showBottomBorder: false),
                ],
              ),
            ),
            const SizedBox(height: 32),

            // Logout Button
            OutlinedButton.icon(
              onPressed: () {
                Navigator.pushReplacement(
                  context,
                  MaterialPageRoute(builder: (context) => const WelcomeScreen()),
                );
              },
              style: OutlinedButton.styleFrom(
                foregroundColor: Colors.red.shade700,
                side: BorderSide(color: Colors.red.shade200, width: 1.5),
                backgroundColor: Colors.red.shade50,
              ),
              icon: const Icon(Icons.logout_rounded),
              label: const Text('Keluar'),
            ),
            const SizedBox(height: 32),
          ],
        ),
      ),
    );
  }

  Widget _buildDivider() {
    return const Divider(height: 1, thickness: 1, color: Color(0xFFEEEEEE));
  }

  Widget _buildMenuItem(IconData? icon, String title, {bool showBottomBorder = true, VoidCallback? onTap}) {
    return InkWell(
      onTap: onTap ?? () {},
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
        child: Row(
          children: [
            if (icon != null) ...[
              Container(
                padding: const EdgeInsets.all(8),
                decoration: BoxDecoration(
                  color: AppTheme.backgroundBeige,
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, color: AppTheme.textDark, size: 20),
              ),
              const SizedBox(width: 16),
            ],
            Expanded(
              child: Text(
                title,
                style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 15),
              ),
            ),
            const Icon(Icons.chevron_right_rounded, color: AppTheme.textLight),
          ],
        ),
      ),
    );
  }
}
