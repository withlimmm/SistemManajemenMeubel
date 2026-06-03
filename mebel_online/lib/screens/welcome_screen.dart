import 'package:flutter/material.dart';
import 'package:mebel_online/core/app_theme.dart';
import 'package:mebel_online/screens/login_screen.dart';
import 'package:mebel_online/screens/register_screen.dart';

class WelcomeScreen extends StatelessWidget {
  const WelcomeScreen({Key? key}) : super(key: key);

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.backgroundBeige,
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.symmetric(horizontal: 24.0, vertical: 48.0),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            crossAxisAlignment: CrossAxisAlignment.center,
            children: [
              const Spacer(),
              // Logo Placeholder
              Container(
                width: 140,
                height: 140,
                decoration: BoxDecoration(
                  color: AppTheme.primaryDarkGreen,
                  borderRadius: BorderRadius.circular(32),
                  boxShadow: [
                    BoxShadow(
                      color: Colors.black.withOpacity(0.1),
                      blurRadius: 20,
                      offset: const Offset(0, 10),
                    ),
                  ],
                ),
                child: const Center(
                  child: Icon(
                    Icons.home_work_rounded,
                    size: 80,
                    color: AppTheme.backgroundBeige,
                  ),
                ),
              ),
              const SizedBox(height: 40),

              // App Name
              Text(
                'UD. Barokah',
                style: Theme.of(context).textTheme.displayMedium,
              ),
              const SizedBox(height: 12),

              // Tagline
              Text(
                'Mewujudkan Alam ke dalam Rumah Anda',
                style: Theme.of(context).textTheme.titleMedium?.copyWith(
                  color: AppTheme.textLight,
                  fontWeight: FontWeight.normal,
                ),
                textAlign: TextAlign.center,
              ),

              const Spacer(),

              // Login Button
              ElevatedButton.icon(
                onPressed: () {
                  Navigator.pushReplacement(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const LoginScreen(),
                    ),
                  );
                },
                icon: const Icon(Icons.login_rounded),
                label: const Text('Masuk'),
              ),
              const SizedBox(height: 16),

              // Create Account Button
              OutlinedButton.icon(
                onPressed: () {
                  Navigator.pushReplacement(
                    context,
                    MaterialPageRoute(
                      builder: (context) => const RegisterScreen(),
                    ),
                  );
                },
                icon: const Icon(Icons.person_add_alt_1_rounded),
                label: const Text('Daftar Akun'),
              ),

              const SizedBox(height: 48),

              // Terms & Privacy
              Text.rich(
                TextSpan(
                  text: 'Dengan melanjutkan, Anda menyetujui ',
                  children: [
                    TextSpan(
                      text: 'Ketentuan',
                      style: TextStyle(
                        decoration: TextDecoration.underline,
                        color: AppTheme.textDark,
                      ),
                    ),
                    const TextSpan(text: ' & '),
                    TextSpan(
                      text: 'Privasi',
                      style: TextStyle(
                        decoration: TextDecoration.underline,
                        color: AppTheme.textDark,
                      ),
                    ),
                    const TextSpan(text: ' kami.'),
                  ],
                ),
                style: Theme.of(
                  context,
                ).textTheme.bodySmall?.copyWith(color: AppTheme.textLight),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }
}
