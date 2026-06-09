import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/splash_screen.dart';
import 'package:mebel_online/screens/main_navigation.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'UD. Barokah',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.lightTheme,
      home: const SplashScreen(),
      routes: {'/main': (context) => const MainNavigation()},
    );
  }
}
