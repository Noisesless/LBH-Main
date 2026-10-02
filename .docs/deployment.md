# 🚀 Panduan Deployment — LBH Punggawa Keadilan

Dokumen ini memandu langkah deployment arsitektur decoupled (Frontend React 19 + Backend Laravel 12).

---

## 1. Target Deployment

| Komponen | Platform Rekomendasi | Tipe Hosting | Port / Domain |
|---|---|---|---|
| **Frontend SPA** | Netlify / Vercel / Cloudflare Pages | Global Edge CDN | `https://lbhpunggawakeadilan.org` |
| **Backend API** | VPS (Ubuntu 24.04) / Railway / cPanel | PHP 8.4 + SQLite / MySQL | `https://api.lbhpunggawakeadilan.org` |

---

## 2. Langkah Deploy Frontend (Netlify / Vercel)

1. **Konfigurasi Build:**
   - Base directory: `frontend`
   - Build command: `npm run build`
   - Publish directory: `frontend/dist`
2. **Redirects SPA (Netlify):**
   File `netlify.toml` sudah terpasang di root:
   ```toml
   [build]
     base = "frontend"
     command = "npm run build"
     publish = "dist"

   [[redirects]]
     from = "/*"
     to = "/index.html"
     status = 200
   ```
3. **Environment Variable:**
   Tambahkan `VITE_API_URL=https://api.lbhpunggawakeadilan.org/api` di dashboard Netlify/Vercel.

---

## 3. Langkah Deploy Backend (VPS Nginx + PHP 8.4)

1. Clone repository ke `/var/www/lbh-backend`:
   ```bash
   git clone https://github.com/Noisesless/LBH-Main.git /var/www/lbh-backend
   cd /var/www/lbh-backend/backend
   ```
2. Install dependensi produksi:
   ```bash
   composer install --no-dev --optimize-autoloader
   ```
3. Set environment `.env`:
   ```ini
   APP_NAME="LBH Punggawa Keadilan"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://api.lbhpunggawakeadilan.org

   DB_CONNECTION=sqlite
   # Atau jika menggunakan MySQL:
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=lbh_prod
   # DB_USERNAME=lbh_user
   # DB_PASSWORD=secret
   ```
4. Generate key & migrasi:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   ```
5. Permission storage:
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```
6. Setup Nginx VirtualHost mengarah ke `/var/www/lbh-backend/backend/public`.

---

## 4. Rollback Plan

| Skenario Insiden | Tindakan Cepat |
|---|---|
| Build frontend gagal | Rollback ke deployment ID sebelumnya di Netlify/Vercel dalam 1 klik |
| Error migrasi database | Jalankan `php artisan migrate:rollback --step=1` |
| API 500 Internal Error | Periksa log di `backend/storage/logs/laravel.log` |
