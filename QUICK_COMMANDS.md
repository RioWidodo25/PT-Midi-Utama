# 🚀 Quick Commands - PT Midi Utama OTD

## Perintah Cepat untuk Development

### ⚡ Start Development (Setiap Hari)
```bash
# Terminal 1 - Vite Dev Server
npm run dev

# Terminal 2 - Laravel Server  
php artisan serve
```
Lalu buka: http://localhost:8000

---

### 🔧 Setup Awal (Sekali Saja)
```bash
composer install
npm install --legacy-peer-deps
copy .env.example .env
php artisan key:generate
php artisan migrate
```

---

### 🧹 Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

### 📦 Build Production
```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

### 🗄️ Database
```bash
# Buat migration baru
php artisan make:migration create_table_name

# Jalankan migration
php artisan migrate

# Rollback migration
php artisan migrate:rollback

# Fresh migration (hati-hati: hapus semua data!)
php artisan migrate:fresh

# Seed database
php artisan db:seed
```

---

### 🎨 Generate Files
```bash
# Controller
php artisan make:controller NamaController

# Model
php artisan make:model NamaModel

# Model + Migration
php artisan make:model NamaModel -m

# Middleware
php artisan make:middleware NamaMiddleware

# Seeder
php artisan make:seeder NamaSeeder

# Factory
php artisan make:factory NamaFactory
```

---

### 🐛 Debugging
```bash
# Cek routes
php artisan route:list

# Tinker (Laravel console)
php artisan tinker

# Check logs
# Lihat file: storage/logs/laravel.log
```

---

### 📝 Vue Component Template
```vue
<template>
  <div>
    <!-- Your HTML here -->
  </div>
</template>

<script setup>
import { ref } from 'vue';

// Your logic here
const data = ref('');
</script>
```

---

### 🔄 Git Commands (Opsional)
```bash
# Initialize git
git init

# Add all files
git add .

# Commit
git commit -m "Your message"

# Push to remote
git push origin main
```

---

### 🧪 Testing
```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter TestName
```

---

### 📊 Monitoring
```bash
# Install Telescope (optional)
composer require laravel/telescope
php artisan telescope:install
php artisan migrate
```

---

### 🔐 Security
```bash
# Generate new APP_KEY
php artisan key:generate

# Create storage link
php artisan storage:link
```

---

## 🎯 Workflow Pengembangan Fitur Baru

1. **Buat Migration & Model**
   ```bash
   php artisan make:model NamaModel -m
   ```

2. **Edit Migration File**
   ```php
   // database/migrations/xxxx_create_nama_table.php
   Schema::create('nama_table', function (Blueprint $table) {
       $table->id();
       $table->string('field_name');
       $table->timestamps();
   });
   ```

3. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

4. **Buat Controller**
   ```bash
   php artisan make:controller NamaController
   ```

5. **Buat Vue Component**
   - Buat file: `resources/js/Pages/NamaFolder/NamaPage.vue`

6. **Tambahkan Route**
   ```php
   // routes/web.php
   Route::get('/path', [NamaController::class, 'method']);
   ```

7. **Test & Debug**
   - Cek di browser
   - Lihat Vue DevTools
   - Cek Laravel logs

---

## 🎨 Tailwind CSS Classes Sering Dipakai

```css
/* Layout */
flex, grid, container, mx-auto

/* Spacing */
p-4, px-6, py-8, m-4, space-x-4, space-y-2

/* Colors */
bg-blue-500, text-white, text-gray-600

/* Size */
w-full, h-screen, max-w-7xl

/* Effects */
hover:bg-blue-600, transition-colors, shadow-lg

/* Rounded */
rounded, rounded-lg, rounded-full
```

---

## 📱 NPM Scripts

```bash
# Development
npm run dev

# Build untuk production
npm run build

# Lint/Format (jika ada ESLint)
npm run lint
```

---

## ⚠️ Common Issues & Fixes

### Issue: Blank page
```bash
npm run dev
php artisan serve
```

### Issue: 419 CSRF Error
- Pastikan @csrf ada di form
- Clear cache

### Issue: 500 Server Error
```bash
php artisan config:clear
# Cek storage/logs/laravel.log
```

### Issue: Vue not updating
- Hard refresh browser (Ctrl + Shift + R)
- Clear browser cache
- Restart Vite

---

## 🎓 Tips Produktivitas

1. **Gunakan 2 Monitor** jika memungkinkan
2. **VS Code Extensions**:
   - Laravel Extension Pack
   - Vue VSCode Snippets
   - Tailwind CSS IntelliSense
   - GitLens
   
3. **Keyboard Shortcuts**:
   - Ctrl + ` (Toggle terminal)
   - Ctrl + P (Quick open file)
   - Ctrl + Shift + P (Command palette)
   - F12 (Go to definition)

4. **Laravel Shortcuts**:
   - `dd()` untuk debug
   - `logger()` untuk log
   - `request()` untuk get request data

---

**Simpan file ini dan gunakan sebagai referensi cepat!** 📌
