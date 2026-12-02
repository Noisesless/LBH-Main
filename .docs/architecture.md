# 🏛️ Arsitektur Sistem — LBH Punggawa Keadilan

Dokumen ini menjelaskan rancangan arsitektur teknologi, pemisahan tanggung jawab (*separation of concerns*), aliran data, dan integrasi antar komponen pada sistem informasi **LBH Punggawa Keadilan**.

---

## 1. Diagram Arsitektur Tingkat Tinggi

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           LAPISAN KLIEN (PRESENTATION)                          │
│                                                                                 │
│   Website Publik (Hero, Layanan, Tim, Legalitas, Artikel, Galeri)               │
│   Portal Manajemen (Dashboard Kasus, Tugas, Dokumen, Master Data, CMS)          │
│                                                                                 │
│   React 19.2 + Tailwind CSS v4.3 + Vite 8.3                                     │
│   - Dev: http://localhost:6600 (proxy /api & /media -> 127.0.0.1:6610)          │
│   - Prod: static bundle di backend/public/spa/ (https://lbhpunggawa.sistemdata.id)
└──────────────────────────────────────┬──────────────────────────────────────────┘
                                       │
                         REST API / JSON / Multipart
                         Bearer Token (`api_tokens`)
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            LAPISAN SERVER & API (LOGIC)                         │
│                                                                                 │
│   Laravel 13 (v13.34) — PHP 8.4 (lokal .tools) / PHP 8.5 (CloudPanel)           │
│                                                                                 │
│   - CaptchaController  : SVG CAPTCHA 5-karakter alfanumerik (single-use cache)  │
│   - AuthController     : Rate-limited login, SHA-256 Bearer token, logout       │
│   - DashboardController: Payload dashboard terpadu sesuai role RBAC             │
│   - CaseController     : Perkara hukum, status, & timeline persidangan          │
│   - TaskController     : Agenda kerja & jadwal sidang                           │
│   - DocumentController : Upload validasi MIME + download privat terautentikasi  │
│   - AdminController    : Master User/Pengadilan & CMS Tim/Galeri/Artikel        │
│   - PublicContentCtrl  : API publik + media guard traversal                     │
│   - SecurityHeaders    : HSTS, Permissions-Policy, & header keamanan            │
└──────────────────────────────────────┬──────────────────────────────────────────┘
                                       │
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            LAPISAN DATA (PERSISTENCE)                           │
│                                                                                 │
│   Database: MySQL/MariaDB (Production) / SQLite (Dev & PHPUnit)                 │
│   Storage Privat : backend/storage/app/private/documents/ (di luar webroot)     │
│   Storage Publik : backend/storage/app/public/uploads/ (symlink public/media)   │
└─────────────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Rincian Komponen

### A. Frontend Layer (Single Page Application)
- **Framework:** React 19.2 + Vite 8.3 + Tailwind CSS v4.3 + `@phosphor-icons/react`
- **Dev Server:** Port `6600` (`frontend/vite.config.js` mem-proxy `/api` dan `/media` ke backend `127.0.0.1:6610`)
- **Production Build:** `npm run build` meng-output bundle SPA langsung ke `backend/public/spa/` sehingga domain tunggal CloudPanel (`backend/public`) menyajikan frontend dan backend tanpa server Node terpisah.

### B. Backend Layer (REST API & SPA Host)
- **Framework:** Laravel 13 (`laravel/framework ^13.17`)
- **Autentikasi:** Token acak 64-hex disimpan sebagai hash SHA-256 di tabel `api_tokens` (`ApiTokenAuth` middleware) + CAPTCHA SVG berbasis cache server (`CaptchaController`).
- **RBAC:** Tiga peran (`admin`, `lawyer`, `client`) yang ditegakkan di middleware `role.admin` dan level controller.
- **Keamanan Berkas:** Dokumen perkara disimpan pada disk `local` (`storage/app/private`) dan hanya bisa diunduh lewat endpoint `GET /api/documents/{document}/download` setelah verifikasi Bearer token dan hak akses perkara.
