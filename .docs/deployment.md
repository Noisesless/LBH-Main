# 🚀 Panduan Deployment — LBH Punggawa Keadilan

Dokumen ini memandu langkah deployment arsitektur single-domain **Laravel + React 19 SPA** pada **CloudPanel (PHP Site — Template Laravel)**.

---

## 1. Target Deployment (CloudPanel Single-Domain)

| Komponen | Konfigurasi CloudPanel | Detail |
|---|---|---|
| **Site Type** | `PHP Site` | Vhost Template: `Laravel` |
| **Domain** | `https://lbhpunggawa.sistemdata.id` | SSL Let's Encrypt aktif |
| **PHP Version** | `PHP 8.3` / `PHP 8.4` | Sesuai `backend/composer.json` (`^8.3`) |
| **Document Root** | `<site-root>/backend/public` | Menyajikan Laravel API + React SPA (`/spa`) |
| **Database** | `MySQL / MariaDB` | Buat database & user di menu **Databases** CloudPanel |

---

## 2. Langkah Deploy di Server CloudPanel

1. **Clone repository ke folder site CloudPanel:**
   ```bash
   git clone https://github.com/Noisesless/LBH-Main.git .
   cd backend
   ```
2. **Install dependensi PHP produksi:**
   ```bash
   composer install --no-dev --optimize-autoloader --no-scripts
   ```
3. **Siapkan environment `.env` (salin dari `backend/.env.example`):**
   Isi kredensial langsung di server (jangan pernah commit `.env` ke Git):
   ```ini
   APP_NAME="LBH Punggawa Keadilan"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://lbhpunggawa.sistemdata.id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=<db-name>
   DB_USERNAME=<db-username>
   DB_PASSWORD=<db-password>

   CORS_ALLOWED_ORIGINS=https://lbhpunggawa.sistemdata.id

   SEED_ADMIN_USERNAME=admin
   SEED_ADMIN_EMAIL=admin@lbhpunggawa.sistemdata.id
   SEED_ADMIN_PASSWORD=<strong-admin-password>
   ```
4. **Generate key, migrasi, seed awal, & cache produksi:**
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
5. **Permission folder storage & cache:**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```
6. **(Opsional jika mengubah frontend di server):**
   Bundle produksi React sudah ter-build di `backend/public/spa/`. Jika ingin rebuild ulang:
   ```bash
   cd ../frontend && npm ci --ignore-scripts && npm run build
   ```

---

## 3. Rollback Plan

| Skenario Insiden | Tindakan Cepat |
|---|---|
| Error migrasi database | Jalankan `php artisan migrate:rollback --step=1` |
| API 500 Internal Error | Periksa log di `backend/storage/logs/laravel.log` dan jalankan `php artisan optimize:clear` |
| Revert rilis kode | `git checkout <commit-sebelumnya>` lalu jalankan `php artisan optimize:clear` |
