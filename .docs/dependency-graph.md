# 🧩 Dependency Graph — LBH Punggawa Keadilan

Peta ketergantungan antar file inti (*critical*), modul fitur (*high-impact*), dan komponen pendukung (*leaf*) di repository `lbh-main`.

---

## 1. Critical Core Files (Perubahan Berdampak Sistem Luas)

| File | Peran | Bergantung Pada / Dipanggil Oleh |
|---|---|---|
| `backend/bootstrap/app.php` | Bootstrap routing (`web.php`, `api.php`), middleware alias (`auth.api`, `role.admin`), & `SecurityHeaders` | Seluruh endpoint HTTP & API |
| `backend/routes/api.php` | Definisi seluruh kontrak REST API `/api/*` | Frontend `api.js` & PHPUnit `LbhApiTest` |
| `backend/routes/web.php` | Host SPA `public/spa/index.html`, `/media/{path}`, & guard 404 `/api/*` | Nginx CloudPanel & browser |
| `backend/app/Http/Middleware/ApiTokenAuth.php` | Validasi Bearer token `api_tokens` | Seluruh rute terproteksi |
| `backend/database/migrations/2026_12_02_000001_add_lbh_columns_and_tables.php` | Skema tabel `users`, `api_tokens`, `cases`, `case_timelines`, `tasks`, `documents`, `courts`, `articles`, `teams`, `galleries` | Seluruh Eloquent Model & Seeder |
| `frontend/src/lib/api.js` | HTTP client, session token helper, `resolveMediaUrl`, & `downloadProtectedFile` | `App.jsx`, `LoginModal.jsx`, `Dashboard.jsx`, `Team.jsx`, `Galeri.jsx`, `Artikel.jsx` |
| `frontend/vite.config.js` | Konfigurasi dev proxy (`/api`, `/media`) & production build output ke `backend/public/spa` | Workflow build & dev server |

---

## 2. High-Impact Feature Modules

| File | Modul |
|---|---|
| `backend/app/Http/Controllers/Api/CaptchaController.php` | Generator & verifier SVG CAPTCHA |
| `backend/app/Http/Controllers/Api/AuthController.php` | Login, `/api/me`, & logout |
| `backend/app/Http/Controllers/Api/DashboardController.php` | Agregasi data portal sesuai role |
| `backend/app/Http/Controllers/Api/CaseController.php` | Manajemen kasus & timeline |
| `backend/app/Http/Controllers/Api/TaskController.php` | Manajemen tugas & jadwal sidang |
| `backend/app/Http/Controllers/Api/DocumentController.php` | Upload privat & unduhan terautentikasi |
| `backend/app/Http/Controllers/Api/AdminController.php` | Master User/Pengadilan & CMS Tim/Galeri/Artikel |
| `frontend/src/components/Dashboard.jsx` | Portal UI multi-tab (Admin, Lawyer, Client) |
| `frontend/src/components/LoginModal.jsx` | Form login dengan toggle password & CAPTCHA |

---

## 3. Leaf & Public Presentation Components

- `frontend/src/components/Header.jsx`, `Hero.jsx`, `Services.jsx`, `Legalitas.jsx`, `Sections.jsx`
- `frontend/src/components/Team.jsx`, `Artikel.jsx`, `Galeri.jsx`
- `backend/app/Models/*` (`User`, `ApiToken`, `Court`, `LegalCase`, `CaseTimeline`, `TaskItem`, `Document`, `Article`, `Team`, `Gallery`)
- `backend/database/seeders/DatabaseSeeder.php` & `backend/tests/Feature/LbhApiTest.php`
