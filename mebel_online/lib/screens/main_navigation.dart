import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/home_screen.dart';
import 'package:mebel_online/screens/custom_request_screen.dart';
import 'package:mebel_online/screens/cart_screen.dart';
import 'package:mebel_online/screens/orders_screen.dart';
import 'package:mebel_online/screens/profile_screen.dart';

class MainNavigation extends StatefulWidget {
  final int initialIndex;
  
  const MainNavigation({Key? key, this.initialIndex = 0}) : super(key: key);

  @override
  State<MainNavigation> createState() => _MainNavigationState();
}

class _MainNavigationState extends State<MainNavigation> {
  late int _currentIndex;

  final List<Widget> _screens = [
    const HomeScreen(),
    const CustomRequestScreen(),
    const OrdersScreen(),
    const ProfileScreen(),
  ];

  @override
  void initState() {
    super.initState();
    _currentIndex = widget.initialIndex;
    // Adjust index if it was pointing to cart (index 2) or beyond, now that cart is removed
    if (_currentIndex > 1 && widget.initialIndex == 2) {
      _currentIndex = 0; // Default to home if cart was requested as initial
    } else if (_currentIndex > 2) {
      _currentIndex = _currentIndex - 1; // Shift others down
    }
  }

  void _onItemTapped(int index) {
    setState(() {
      _currentIndex = index;
    });
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: IndexedStack(
        index: _currentIndex,
        children: _screens,
      ),
      bottomNavigationBar: BottomNavigationBar(
        type: BottomNavigationBarType.fixed,
        backgroundColor: AppTheme.backgroundBeige,
        selectedItemColor: AppTheme.primaryDarkGreen,
        unselectedItemColor: AppTheme.textLight,
        selectedFontSize: 12,
        unselectedFontSize: 12,
        currentIndex: _currentIndex,
        onTap: _onItemTapped,
        items: [
          const BottomNavigationBarItem(icon: Icon(Icons.home_outlined), activeIcon: Icon(Icons.home_filled), label: 'Beranda'),
          BottomNavigationBarItem(icon: const Icon(Icons.handyman_outlined), activeIcon: const Icon(Icons.handyman_rounded, color: AppTheme.primaryDarkGreen), label: 'Kustom'),
          const BottomNavigationBarItem(icon: Icon(Icons.receipt_long_outlined), activeIcon: Icon(Icons.receipt_long), label: 'Pesanan'),
          const BottomNavigationBarItem(icon: Icon(Icons.person_outline_rounded), activeIcon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}
