# 📱 On Time Delivery (OTD) - PT Midi Utama Indonesia

## 🎉 Aplikasi Berhasil Dibuat!

Aplikasi **On Time Delivery** untuk PT Midi Utama Indonesia telah berhasil dibuat dan sedang berjalan!

### 🌐 Akses Aplikasi:
Buka browser dan kunjungi: **http://localhost:8000**

---

## 📸 Tampilan yang Telah Dibuat:

Halaman dashboard dengan fitur:
- ✅ Header dengan logo dan judul "ON TIME DELIVERY"
- ✅ Sidebar navigasi dengan menu Dashboard, REPORT, dan TRACKING
- ✅ Profile user (AKHMAD MAULANA) di sidebar
- ✅ 3 tombol aksi utama:
  - **In Use** (Biru Tosca) - untuk mencatat unit masuk
  - **Scan Kopel** (Kuning) - untuk scan barcode
  - **Out Unit** (Hijau) - untuk mencatat unit keluar
- ✅ Footer dengan copyright dan versi
- ✅ Tombol Sign Out di header

---

## 🚀 Cara Menjalankan Aplikasi:

### Pertama Kali (Setup):
```bash
# 1. Install dependencies PHP
composer install

# 2. Install dependencies Node.js
npm install --legacy-peer-deps

# 3. Copy file environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Setup database di file .env (opsional)
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 6. Jalankan migrasi (jika sudah setup database)
php artisan migrate
```

### Setiap Hari (Development):

**Terminal 1** - Jalankan Vite (untuk compile Vue.js):
```bash
npm run dev
```

**Terminal 2** - Jalankan Laravel:
```bash
php artisan serve
```

Kemudian buka browser: **http://localhost:8000**

---

## 📂 Struktur Project:

```
PT_Midi_Utama/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── DashboardController.php    # Controller dashboard
│   │   └── Middleware/
│   │       └── HandleInertiaRequests.php  # Middleware Inertia
│   └── Models/
│       └── User.php
├── resources/
│   ├── js/
│   │   ├── Pages/
│   │   │   └── Dashboard/
│   │   │       └── Index.vue              # Halaman dashboard utama
│   │   └── app.js                         # Bootstrap aplikasi
│   ├── views/
│   │   └── app.blade.php                  # Template utama
│   └── css/
│       └── app.css
├── routes/
│   └── web.php                            # Routes aplikasi
├── public/                                # File static
├── database/
│   └── migrations/
└── vendor/                                # Dependencies PHP
```

---

## 🛠️ Teknologi yang Digunakan:

### Backend:
- **Laravel 12** - PHP Framework
- **Inertia.js v2** - Bridge antara Laravel dan Vue

### Frontend:
- **Vue.js 3** - JavaScript Framework
- **Tailwind CSS v4** - CSS Framework
- **Vite v7** - Build tool modern

### Database (Opsional):
- MySQL / PostgreSQL / SQLite

---

## 🎨 Fitur Button yang Sudah Ada:

### 1. In Use (Teal/Cyan)
```vue
handleInUse() - Function untuk handle klik In Use
```
**Fungsi**: Untuk mencatat unit/barang yang masuk atau digunakan

### 2. Scan Kopel (Yellow)
```vue
handleScanKopel() - Function untuk handle klik Scan Kopel
```
**Fungsi**: Untuk scan barcode/QR code kopel

### 3. Out Unit (Green)
```vue
handleOutUnit() - Function untuk handle klik Out Unit
```
**Fungsi**: Untuk mencatat unit/barang yang keluar

### 4. Sign Out
```vue
handleSignOut() - Function untuk logout
```
**Fungsi**: Untuk logout dari aplikasi

---

## 📝 Langkah Pengembangan Selanjutnya:

### 1. Authentication (Login/Logout)
- [ ] Buat halaman login
- [ ] Implementasi authentication
- [ ] Protect routes dengan middleware auth
- [ ] Implementasi logout functionality

### 2. Fitur In Use
- [ ] Buat form input data unit masuk
- [ ] Validasi form
- [ ] Simpan data ke database
- [ ] Tampilkan notifikasi sukses/error

### 3. Fitur Scan Kopel
- [ ] Integrasi dengan barcode scanner
- [ ] Atau implementasi camera untuk scan QR/Barcode
- [ ] Proses data hasil scan
- [ ] Simpan ke database

### 4. Fitur Out Unit
- [ ] Buat form checkout unit
- [ ] Validasi data
- [ ] Update status di database
- [ ] Generate laporan keluar

### 5. Module REPORT
- [ ] Laporan harian
- [ ] Laporan bulanan
- [ ] Export ke Excel
- [ ] Export ke PDF
- [ ] Filter dan search

### 6. Module TRACKING
- [ ] Real-time tracking status
- [ ] History pergerakan unit
- [ ] Notifikasi real-time
- [ ] Dashboard analytics

### 7. Database & Models
```bash
# Contoh migration untuk tabel units
php artisan make:migration create_units_table
php artisan make:model Unit

# Contoh migration untuk tabel movements
php artisan make:migration create_movements_table
php artisan make:model Movement
```

### 8. User Management
- [ ] CRUD users
- [ ] Role & permissions (Admin, User, Supervisor)
- [ ] User activity log
- [ ] Profile management

---

## 🐛 Troubleshooting:

### Error: Cannot find module 'vue'
```bash
npm install --legacy-peer-deps
```

### Error: Class 'Inertia' not found
```bash
composer require inertiajs/inertia-laravel
```

### Error: Vite manifest not found
```bash
npm run build
# atau untuk development
npm run dev
```

### Error: SQLSTATE connection refused
Pastikan database sudah running dan konfigurasi di `.env` sudah benar:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pt_midi_utama
DB_USERNAME=root
DB_PASSWORD=
```

### Cache Issue
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## 📚 Resources & Dokumentasi:

- **Laravel**: https://laravel.com/docs
- **Vue.js 3**: https://vuejs.org/guide/introduction.html
- **Inertia.js**: https://inertiajs.com/
- **Tailwind CSS**: https://tailwindcss.com/docs

---

## 💡 Tips Development:

1. **Gunakan Vue DevTools** untuk debug Vue components
2. **Gunakan Laravel Telescope** untuk monitor aplikasi
3. **Selalu test di berbagai browser** (Chrome, Firefox, Edge)
4. **Backup database** sebelum migrasi
5. **Gunakan Git** untuk version control

---

## 🔐 Security Checklist:

- [ ] Implementasi CSRF protection (Laravel sudah include)
- [ ] Sanitize user input
- [ ] Validasi semua form
- [ ] Gunakan HTTPS di production
- [ ] Set proper file permissions
- [ ] Regular update dependencies
- [ ] Implementasi rate limiting

---

## 🚀 Deployment ke Production:

### Persiapan:
```bash
# Build assets
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set APP_ENV=production di .env
APP_ENV=production
APP_DEBUG=false
```

### Server Requirements:
- PHP 8.2+
- Composer
- Node.js 16+
- MySQL/PostgreSQL
- Web Server (Nginx/Apache)

---

## 👨‍💻 Developer Notes:

**Created by**: IT Development Team
**For**: PT Midi Utama Indonesia, Tbk
**Version**: 1.0.0 Development
**Date**: November 2, 2025

---

## 📞 Support:

Untuk pertanyaan atau bantuan, hubungi:
**IT Development Team - PT Midi Utama Indonesia**

---

## 📄 License:

Proprietary - PT Midi Utama Indonesia, Tbk

**Copyright © 2021 PT. Midi Utama Indonesia, Tbk**

---

## ✨ Selamat Mengembangkan!

Aplikasi dasar sudah siap. Silakan lanjutkan development sesuai kebutuhan bisnis Anda! 🎉
