# ⚖️ LBH Punggawa Keadilan — Sistem Informasi & Manajemen Kantor Hukum

[![Vite](https://img.shields.io/badge/Vite-8.3-646CFF?logo=vite&logoColor=white)](https://vitejs.dev/)
[![React](https://img.shields.io/badge/React-19.2-61DAFB?logo=react&logoColor=black)](https://react.dev/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4.3-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Laravel](https://img.shields.io/badge/Laravel-13.34-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4%20%2F%208.5-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![MySQL / SQLite](https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-003B57?logo=mysql&logoColor=white)](https://www.mysql.com/)

Repository resmi untuk website profil publik dan portal manajemen kantor hukum **Lembaga Bantuan Hukum (LBH) Punggawa Keadilan** (*Pro Justitia*).

---

## 🏛️ Arsitektur Sistem

Aplikasi menggunakan arsitektur **Single-Domain Full-Stack** (Laravel 13 REST API + React 19 SPA):
1. **Frontend (`/frontend`):** Single Page Application berbasis **React 19**, **Vite 8**, **Tailwind CSS v4**, dan **`@phosphor-icons/react`**. Saat build produksi, hasil bundle otomatis ditempatkan di `backend/public/spa/`.
2. **Backend (`/backend`):** RESTful API berbasis **Laravel 13**, autentikasi token SHA-256 (`api_tokens`), CAPTCHA SVG berbasis cache server, penyimpanan berkas perkara privat di luar webroot, serta dukungan database **MySQL/MariaDB** (produksi) dan **SQLite** (dev/test).
3. **Standalone Dev Tools (`/.tools`):** Runtime PHP 8.4 dan Composer lokal terisolasi untuk pengembangan di Windows tanpa konflik versi PHP sistem.

---

## 🚀 Menjalankan di Lingkungan Pengembangan Lokal

### 1. Backend Laravel (Port `6610`)
Salin `backend/.env.example` menjadi `backend/.env` dan sesuaikan koneksi database lokal (misal `DB_CONNECTION=sqlite` dan `NGINX_HANDLES_SECURITY_HEADERS=false`), lalu jalankan:
```bash
.tools\composer.bat install --working-dir=backend
.tools\artisan.bat key:generate
.tools\artisan.bat migrate --force
.tools\artisan.bat db:seed --force
.tools\artisan.bat serve --port=6610 --host=127.0.0.1
```

### 2. Frontend React SPA (Port `6600`)
Pastikan **Node.js v20+** terpasang:
```bash
cd frontend
npm ci --ignore-scripts
npm run dev
```
Buka **`http://localhost:6600`** (Vite otomatis mem-proxy `/api` dan `/media` ke `http://127.0.0.1:6610`).

### 3. Pengujian & Build Produksi
```bash
# Build frontend ke backend/public/spa/
cd frontend && npm run lint && npm run build

# Jalankan test suite Laravel
cd ../backend && ..\.tools\php.bat artisan test
```

---

## 🌟 Fitur Utama

### A. Portal Publik
- **Profil & Layanan Hukum:** 9 bidang layanan bantuan hukum LBH Punggawa Keadilan serta informasi wilayah layanan.
- **Struktur Organisasi:** Carousel marquee Dewan Pembina, Pengurus, dan Advokat.
- **Legalitas Resmi:** Informasi Akta Notaris, SK Kemenkumham, dan legal standing dengan modal lightbox.
- **Artikel Edukasi Hukum:** Artikel hukum bertema Pidana, Penyelesaian Sengketa, Ketenagakerjaan, Bisnis, Keluarga, dan Agraria beserta modal baca penuh.
- **Galeri Dokumentasi & Kontak:** Galeri kegiatan dengan lightbox dan integrasi konsultasi WhatsApp.

### B. Portal Manajemen Kantor (RBAC: Admin, Lawyer, Client)
- **Keamanan Login:** Form login dengan toggle visibilitas password, rate limiting, dan CAPTCHA huruf/angka terverifikasi di server.
- **Manajemen Perkara & Sidang:** Pencatatan kasus, nomor perkara, pengadilan, status (`Open`, `In Progress`, `On Hold`, `Closed`), dan timeline persidangan.
- **Tugas & Jadwal:** Daftar tugas advokat dengan tingkat prioritas dan status penyelesaian.
- **Arsip Dokumen Terproteksi:** Unggah dan unduh berkas hukum (`.pdf`, `.doc/.docx`, gambar) yang disimpan di `storage/app/private/`.
- **Master Data & CMS Internal (Admin):** Pengelolaan akun pengguna, pengadilan, struktur tim, foto galeri, dan artikel hukum.

---

## 📚 Dokumentasi Teknis (`/.docs`)

Seluruh 10 dokumen blueprint proyek tersedia di direktori [/.docs/](.docs/):
- [🏛️ Arsitektur Sistem](.docs/architecture.md)
- [📡 Spesifikasi API](.docs/api-spec.md)
- [🗄️ Skema Database](.docs/database.md)
- [🗺️ Peta Rute Sistem](.docs/routes.md)
- [🎨 Design System & Tokens](.docs/design-system.md)
- [🧰 Inventaris Tech Stack](.docs/tech-stack.md)
- [🔍 Quality & Security Review](.docs/quality_review.md)
- [🛡️ Security Audit (OWASP)](.docs/security-audit.md)
- [🧩 Dependency Graph](.docs/dependency-graph.md)
- [🐛 Issue Tracker](.docs/issues.md)
- [🚀 Panduan Deployment](.docs/deployment.md)

---

## 📁 Struktur Direktori

```text
lbh-main/
├── .docs/          # 10 berkas dokumentasi arsitektur, API, database, & deployment
├── .legacy/        # Arsip terisolasi prototipe lama
├── .tools/         # Runtime mandiri PHP 8.4 & Composer (khusus dev Windows)
├── backend/        # Laravel 13 REST API, database migrations, & SPA host (public/spa)
├── frontend/       # React 19 + Tailwind CSS v4 + Vite 8
└── README.md       # Dokumentasi utama repository
```

---
&copy; 2026 **LBH Punggawa Keadilan** — *Pro Justitia*. Pembela Rakyat, Penegak Keadilan.
