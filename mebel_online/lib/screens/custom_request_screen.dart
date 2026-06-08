import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/cart_screen.dart' as mebel_cart;
import 'package:mebel_online/widgets/app_drawer.dart';

class CustomRequestScreen extends StatelessWidget {
  const CustomRequestScreen({Key? key}) : super(key: key);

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
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              'Permintaan Kustom Baru',
              style: Theme.of(context).textTheme.displayMedium?.copyWith(
                fontSize: 26,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              'Berikan detail furnitur kustom Anda untuk menerima estimasi harga yang akurat.',
              style: Theme.of(context).textTheme.bodyLarge?.copyWith(
                color: AppTheme.textLight,
              ),
            ),
            const SizedBox(height: 24),

            // Step 1: Project Basics
            _buildSectionCard(
              context,
              step: '1',
              title: 'Informasi Dasar',
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Nama Proyek',
                    style: Theme.of(context).textTheme.bodyMedium?.copyWith(
                      color: AppTheme.textDark,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                  const SizedBox(height: 8),
                  const TextField(
                    decoration: InputDecoration(
                      hintText: 'mis. Lemari Pakaian Minimalis',
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(height: 16),

            // Step 2: Design Reference
            _buildSectionCard(
              context,
              step: '2',
              title: 'Referensi Desain',
              child: Container(
                width: double.infinity,
                padding: const EdgeInsets.all(32),
                decoration: BoxDecoration(
                  color: AppTheme.surfaceWhite,
                  borderRadius: BorderRadius.circular(16),
                  border: Border.all(
                    color: Colors.grey.shade300,
                    style: BorderStyle.solid, // Using solid border instead of dashed for simplicity, can be customized later
                  ),
                ),
                child: Column(
                  children: [
                    const Icon(Icons.camera_alt_outlined, size: 40, color: AppTheme.primaryDarkGreen),
                    const SizedBox(height: 16),
                    Text(
                      'Unggah Gambar Referensi',
                      style: Theme.of(context).textTheme.titleMedium,
                    ),
                    const SizedBox(height: 4),
                    Text(
                      'Ketuk untuk menelusuri atau mengambil foto',
                      style: Theme.of(context).textTheme.bodyMedium,
                    ),
                  ],
                ),
              ),
            ),
            const SizedBox(height: 16),

            // Step 3: Dimensions
            _buildSectionCard(
              context,
              step: '3',
              title: 'Dimensi (cm)',
              child: Row(
                children: [
                  Expanded(child: _buildDimensionInput(context, 'Panjang')),
                  const SizedBox(width: 12),
                  Expanded(child: _buildDimensionInput(context, 'Lebar')),
                  const SizedBox(width: 12),
                  Expanded(child: _buildDimensionInput(context, 'Tinggi')),
                ],
              ),
            ),
            const SizedBox(height: 16),

            // Step 4: Additional Notes
            _buildSectionCard(
              context,
              step: '4',
              title: 'Catatan Tambahan',
              child: TextField(
                maxLines: 4,
                decoration: InputDecoration(
                  hintText: 'Jelaskan material khusus, finishing, atau kebutuhan fungsional (mis., \'Gunakan kayu jati solid dengan finishing clear matte, tambahkan dua laci soft-close...\').',
                  hintStyle: TextStyle(color: Colors.grey.shade400, fontSize: 14),
                ),
              ),
            ),
            const SizedBox(height: 32),

            // Submit Button
            ElevatedButton.icon(
              onPressed: () {},
              icon: const Icon(Icons.send_rounded),
              label: const Text('Kirim Permintaan'),
            ),
            const SizedBox(height: 32),
          ],
        ),
      ),
    );
  }

  Widget _buildSectionCard(BuildContext context, {required String step, required String title, required Widget child}) {
    return Container(
      padding: const EdgeInsets.all(20),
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
          Row(
            children: [
              CircleAvatar(
                radius: 14,
                backgroundColor: AppTheme.highlightOrange,
                child: Text(
                  step,
                  style: const TextStyle(
                    color: AppTheme.accentBrown,
                    fontWeight: FontWeight.bold,
                    fontSize: 14,
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Text(
                title,
                style: Theme.of(context).textTheme.titleLarge?.copyWith(fontSize: 18),
              ),
            ],
          ),
          const SizedBox(height: 20),
          child,
        ],
      ),
    );
  }

  Widget _buildDimensionInput(BuildContext context, String label) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          label,
          style: Theme.of(context).textTheme.bodyMedium?.copyWith(
            color: AppTheme.textDark,
            fontWeight: FontWeight.w600,
          ),
        ),
        const SizedBox(height: 8),
        const TextField(
          keyboardType: TextInputType.number,
          textAlign: TextAlign.center,
          decoration: InputDecoration(
            hintText: '0',
          ),
        ),
      ],
    );
  }
}
