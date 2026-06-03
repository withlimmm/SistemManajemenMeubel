# 📋 Database Seeder Documentation

## Struktur Seeder UD Barokah Jatiroto

Dokumentasi lengkap untuk memahami dan maintain database seeder system yang sudah terorganisir.

---

## 📂 Organisasi File Seeder

```
database/
└── seeders/
    ├── DatabaseSeeder.php          ← Main entry point (orchestrator)
    ├── SysUserSeeder.php           ← Admin & user setup
    ├── CategorySeeder.php          ← Kategori produk
    ├── ProductSeeder.php           ← Data produk (25 items)
    ├── CustomerSeeder.php          ← Data pelanggan aktif
    ├── TransactionSeeder.php       ← Transaksi & pembayaran
    └── README.md                   ← File ini
```

---

## 🔄 Urutan Eksekusi Seeder

Seeder dijalankan dalam urutan spesifik untuk menjaga data integrity:

```
1️⃣ SysUserSeeder
   ├─ Membuat user admin
   └─ Membuat user demo untuk testing

2️⃣ CategorySeeder
   └─ Membuat 7 kategori produk

3️⃣ ProductSeeder
   ├─ Membaca kategori yang sudah di-seed
   └─ Membuat 25 produk dengan kategori

4️⃣ CustomerSeeder
   ├─ Membuat 10 user pelanggan
   └─ Membuat 10 data pelanggan (MstPelanggan)

5️⃣ TransactionSeeder
   ├─ Membaca data pelanggan & produk
   ├─ Membuat 10 transaksi (TrxPesanan)
   ├─ Membuat detail transaksi (TrxDetailPesanan)
   └─ Membuat data pembayaran (TrxPembayaran)
```

---

## 📊 Data yang Di-Seed

### 1. Kategori Produk (7 items)
```
- Ruang Tamu (Living Room)
- Ruang Tidur (Bedroom)  
- Ruang Makan (Dining Room)
- Ruang Kerja (Office)
- Luar Ruangan (Outdoor)
- Dekorasi (Decoration)
- Lainnya (Others)
```

### 2. Produk Furnitur (25 items)
Dari data asli UD Barokah Jatiroto dengan:
- Nama produk yang deskriptif
- Kode produk unique (RTM-001, RTD-001, dll)
- Tipe kayu/material
- Harga dan stok aktual
- Termasuk informasi: gebyok, kursi, meja, lemari, dipan, dll

### 3. Pelanggan Aktif (10 customers)
Dari data transaksi real dengan:
- Username dan email unik
- Nama lengkap pelanggan
- Nomor WhatsApp
- Alamat lengkap, kota, provinsi, kode pos
- Password default: `pelanggan123`

### 4. Transaksi (10 transactions)
Dari laporan transaksi periode Mei-Juni 2026:
- ID transaksi (TRX-001 s/d TRX-010)
- Tanggal pesanan
- Detail produk yang dipesan
- Total harga dan metode pembayaran
- Status pembayaran (Lunas, DP 30%, DP 50%, Belum Bayar)
- Data pembayaran otomatis di-generate sesuai status

---

## 🚀 Cara Menggunakan

### Run Semua Seeder
```bash
php artisan migrate:refresh --seed
```

### Run Hanya Database Seeder
```bash
php artisan db:seed --class=DatabaseSeeder
```

### Run Seeder Spesifik
```bash
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ProductSeeder
php artisan db:seed --class=CustomerSeeder
php artisan db:seed --class=TransactionSeeder
```

### Reset Database (hapus semua data & re-seed)
```bash
php artisan migrate:refresh --seed
```

---

## 👤 User Credentials untuk Testing

### Admin User
```
Username: admin
Email: admin@udbarokah.com
Password: admin123
Role: admin
```

### Sample Customer Users
```
Username: bpk_ahmad_subarjo
Email: ahmad.subarjo@email.com
Password: pelanggan123
Role: pelanggan
```

*Semua customer memiliki password yang sama untuk testing: `pelanggan123`*

---

## 💾 Best Practices yang Diterapkan

### 1. **Idempotent Seeding**
```php
// Menggunakan firstOrCreate untuk mencegah duplikasi
MstKategori::firstOrCreate(
    ['slug' => $category['slug']],
    $category
);
```

### 2. **Dependency Management**
- Seeder hanya berjalan sesuai urutan dependencies
- Setiap seeder membaca data dari seeder sebelumnya
- Menggunakan relationships untuk data integrity

### 3. **Clean Code Structure**
- Setiap seeder memiliki single responsibility
- Komentar yang jelas menjelaskan purpose
- Variable naming yang konsisten dan deskriptif
- Helper methods untuk logic yang repeated

### 4. **Data Validation**
```php
// Cek apakah data dependency exist sebelum create
if (!$pelanggan) {
    continue;
}
```

### 5. **Relationship Handling**
- Foreign keys di-define dalam migration
- Seeder menghormati relationships
- Mencegah orphaned records

---

## 🔧 Modifikasi & Maintenance

### Menambah Kategori Baru
Edit `database/seeders/CategorySeeder.php`:
```php
'nama_kategori' => 'Kategori Baru',
'slug' => 'kategori-baru',
'deskripsi' => 'Deskripsi kategori',
```

### Menambah Produk Baru
Edit `database/seeders/ProductSeeder.php`:
```php
[
    'id_kategori' => $categories['ruang-tamu']->id_kategori,
    'kode_produk' => 'RTM-999',
    'nama_produk' => 'Produk Baru',
    'kualitas_kayu' => 'Kayu Jati',
    'harga' => 1_000_000,
    'stok' => 5,
],
```

### Menambah Pelanggan Baru
Edit `database/seeders/CustomerSeeder.php`:
```php
[
    'username' => 'customer_username',
    'email' => 'customer@email.com',
    'nama_lengkap' => 'Nama Lengkap',
    'no_whatsapp' => '08xxxxxxxxxx',
    'alamat_lengkap' => 'Alamat...',
    'kota' => 'Kota',
    'provinsi' => 'Provinsi',
    'kode_pos' => '62261',
],
```

---

## ⚠️ Troubleshooting

### Error: "Column not found"
**Solusi:** Pastikan migration sudah di-run sebelum seeder
```bash
php artisan migrate
php artisan db:seed
```

### Error: "Foreign key constraint fails"
**Solusi:** Pastikan seeder dependencies dijalankan dalam urutan yang benar
- Check `DatabaseSeeder.php` untuk urutan $this->call()

### Data tidak ter-seed
**Solusi:** 
1. Clear cache: `php artisan cache:clear`
2. Run full reset: `php artisan migrate:refresh --seed`
3. Check logs: `storage/logs/laravel.log`

---

## 📈 Data Summary

| Entity | Count | Status |
|--------|-------|--------|
| Admin Users | 1 | ✅ Active |
| Kategori | 7 | ✅ Ready |
| Produk | 25 | ✅ Seeded |
| Pelanggan | 10 | ✅ Registered |
| Transaksi | 10 | ✅ Completed |
| Detail Pesanan | 10 | ✅ Created |
| Pembayaran | 8-10 | ✅ Recorded |

---

## 🤝 Developer Guidelines

### Sebelum Modifikasi Seeder:

1. **Backup database saat ini:**
   ```bash
   php artisan backup:run
   ```

2. **Test seeder di local:**
   ```bash
   php artisan migrate:refresh --seed --env=local
   ```

3. **Pastikan idempotent:**
   - Gunakan `firstOrCreate()` bukan `create()`
   - Avoid duplicate entries

4. **Update dokumentasi:**
   - Update file ini jika ada perubahan struktur
   - Tambahkan komentar untuk logic yang kompleks

5. **Test relationships:**
   ```bash
   php artisan tinker
   > App\Models\MstProduk::with('kategori')->first()
   ```

---

## 📝 Changelog

- **2026-06-02**: Initial seeder structure created
  - CategorySeeder: 7 kategori
  - ProductSeeder: 25 produk dari data asli
  - CustomerSeeder: 10 pelanggan aktif
  - TransactionSeeder: 10 transaksi real

---

## 📞 Support & Questions

Untuk pertanyaan atau issue terkait seeder:
1. Check dokumentasi ini terlebih dahulu
2. Check `app/Models` untuk understand relationships
3. Review `database/migrations` untuk schema
4. Check log file di `storage/logs/`

---

**Last Updated:** 2026-06-02 19:10 UTC  
**Status:** ✅ Ready for Production
