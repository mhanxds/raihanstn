# Setup Fitur Denda & Dashboard Charts

## 📋 Fitur yang Ditambahkan

### 1. **Dashboard Charts**
   - 📊 Grafik Peminjaman Per Bulan (Line Chart)
   - 🍩 Persentase Status Peminjaman (Doughnut Chart)  
   - 📈 Top 5 Buku Paling Dipinjam (Bar Chart)
   - Menggunakan Chart.js v3.9.1

### 2. **Sistem Denda**
   - 💰 Perhitungan denda otomatis (Rp 5.000/hari terlambat)
   - 📊 Dashboard denda per member
   - 🔔 Notifikasi keterlambatan
   - 💳 Halaman pembayaran denda
   - 📈 Stat card denda di dashboard utama

### 3. **Notifikasi**
   - ⏰ Notifikasi keterlambatan otomatis
   - 📢 Tracking denda belum lunas vs lunas

## 🔧 Instalasi

### Step 1: Import Database Migration
```sql
-- Jalankan file migration_denda.sql di phpMyAdmin atau MySQL CLI:
mysql -u root -p perpustakaan < migration_denda.sql
```

### Step 2: Verify Files Created
Pastikan file-file berikut sudah ada:
- ✅ `config/denda.php` - Helper functions
- ✅ `pages/denda/index.php` - Halaman kelola denda
- ✅ `pages/denda/bayar.php` - Form pembayaran
- ✅ `pages/denda/hapus.php` - Delete denda
- ✅ `index.php` - Dashboard dengan charts (sudah update)
- ✅ `layouts/header.php` - Sidebar dengan menu denda (sudah update)
- ✅ `migration_denda.sql` - Database schema

### Step 3: Clear Browser Cache
```bash
# Bersihkan cache browser untuk memastikan Chart.js ter-load dengan baik
# Tekan: Ctrl+Shift+Delete (Windows) atau Cmd+Shift+Delete (Mac)
```

## 📊 Cara Kerja

### Dashboard Charts
- Otomatis menampilkan data dari database
- Update realtime saat ada peminjaman baru
- Responsive design untuk mobile & desktop
- Dark mode support

### Perhitungan Denda
```
Denda = Hari Terlambat × Rp 5.000/hari

Contoh:
- Jatuh Tempo: 20 Mei 2026
- Tanggal Return: 25 Mei 2026 (5 hari terlambat)
- Denda = 5 × 5.000 = Rp 25.000
```

### Notifikasi Otomatis
- Setiap kali user login/refresh, sistem otomatis:
  1. Check semua peminjaman yang status "dipinjam"
  2. Cek apakah terlambat (tanggal_jatuh_tempo < hari ini)
  3. Generate fine record dan notifikasi jika belum ada

## 🎯 Menu Navigasi

### Sidebar - Keuangan
```
Perpustakaan
├── Dashboard
├── Master Data
│   ├── Member
│   ├── Penulis
│   └── Penerbit
├── Perpustakaan
│   ├── Buku
│   └── Peminjaman
├── Keuangan
│   └── Kelola Denda ← NEW!
└── Akun
    └── Logout
```

### Quick Links di Dashboard
- Kelola Member
- Kelola Buku
- Kelola Peminjaman
- Kelola Denda ← NEW!

## 💡 Tips Penggunaan

### Pembayaran Denda
1. Buka **Keuangan → Kelola Denda**
2. Filter member atau cari berdasarkan status
3. Klik tombol 💚 (Bayar Denda) untuk member yang belum lunas
4. Isi jumlah pembayaran (bisa partial atau full)
5. Klik "Konfirmasi Pembayaran"
6. Status akan otomatis berubah jadi "Lunas" jika bayar penuh

### Laporan Analytics
- Dashboard charts auto-update setiap kali halaman di-refresh
- Data charts untuk tahun berjalan (2026)
- Statistik real-time dari database

## 🐛 Troubleshooting

### Charts tidak muncul?
- Pastikan internet connection aktif (untuk CDN Chart.js)
- Clear browser cache (Ctrl+Shift+Delete)
- Buka Developer Tools (F12) cek console untuk errors

### Denda tidak muncul otomatis?
- Pastikan migration SQL sudah di-run
- Refresh dashboard setelah ada peminjaman yang terlambat
- Check database tables: `fines`, `notifications`, `loans`

### Dark mode charts tidak terlihat?
- Sudah di-handle otomatis
- Warna text dan grid menyesuaikan tema

## 📱 Responsive Design
- ✅ Desktop (1920px, 1440px)
- ✅ Tablet (768px)
- ✅ Mobile (480px, 320px)
- Charts responsive dan menyesuaikan ukuran

## 🔐 Security
- ✅ Session check di setiap halaman
- ✅ Input validation & SQL injection prevention (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ CSRF-safe (form-based)

## 📞 Support
Jika ada error atau bug, cek:
1. Error log di browser (F12 → Console)
2. Database connection (config/koneksi.php)
3. File permissions (migration_denda.sql)

---
**Last Updated**: 21 May 2026
