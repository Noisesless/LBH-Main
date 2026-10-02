# ⚖️ LBH Punggawa Keadilan — Sistem Informasi & Manajemen Kantor Hukum

[![Vite](https://img.shields.io/badge/Vite-8.3-646CFF?logo=vite&logoColor=white)](https://vitejs.dev/)
[![React](https://img.shields.io/badge/React-19.2-61DAFB?logo=react&logoColor=black)](https://react.dev/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4.3-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.4_Standalone-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![SQLite](https://img.shields.io/badge/SQLite-Zero--Config-003B57?logo=sqlite&logoColor=white)](https://www.sqlite.org/)

Repository ini berisi kode sumber untuk website profil publik dan sistem informasi manajemen kantor hukum **Lembaga Bantuan Hukum (LBH) Punggawa Keadilan** (*Pro Justitia*), dengan kantor wilayah di Purbalingga (Jawa Tengah) dan Lampung/Sumatera Selatan (Korwil II OKU Raya).

---

## 🏛️ Arsitektur Proyek (Decoupled Architecture)

Proyek ini dibangun menggunakan arsitektur modern terpisah (*decoupled*):
1. **Frontend (`/frontend`)**: Single Page Application (SPA) berbasis **React 19**, **Vite 8**, dan **Tailwind CSS v4** dengan performa tinggi (*build time < 500ms*).
2. **Backend (`/backend`)**: RESTful API berbasis **Laravel 12** didukung oleh **PHP 8.4 Standalone** di folder [/.tools/](file:///e:/Project/lbh-main/.tools) dan database **SQLite** mandiri (*zero-configuration*).
3. **Standalone Tools (`/.tools`)**: Runtime PHP 8.4.26 dan Composer 2.11 yang terisolasi sehingga pengembang lokal tidak perlu mengubah versi PHP XAMPP yang terpasang.

---

## 🚀 Panduan Menjalankan Project (Lokal)

### 1. Menjalankan Frontend
Pastikan **Node.js** (rekomendasi v20+) sudah terpasang.
```bash
# Masuk ke direktori frontend
cd frontend

# Pasang dependensi (hanya saat pertama kali)
npm install

# Jalankan server frontend development (Port 6600)
npm run dev
```
Buka browser: **[http://localhost:6600](http://localhost:6600)**

---

### 2. Menjalankan Backend Laravel (Menggunakan PHP 8.4 Mandiri)
Anda dapat langsung menggunakan wrapper script yang telah disediakan di folder root:
```bash
# Menjalankan backend server Laravel 12 (Port 6610)
.tools\artisan.bat serve --port=6610 --host=127.0.0.1
```
API Backend aktif di: **[http://127.0.0.1:6610](http://127.0.0.1:6610)**

#### Perintah Tambahan CLI:
- Menjalankan composer: `.tools\composer.bat <perintah>`
- Menjalankan artisan: `.tools\artisan.bat <perintah>`
- Menjalankan PHP CLI: `.tools\php.bat <file.php>`

---

## 🔐 Kredensial Demo Portal

Untuk mengakses dashboard manajemen kantor hukum, klik tombol **"Masuk Portal"** di header navigasi:

| Peran (Role) | Username | Password | Hak Akses Utama |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Akses penuh: manajemen pengacara, klien, master pengadilan, CMS artikel, galeri, & tim |
| **Lawyer (Pengacara)** | `lawyer1` | `password123` | Manajemen perkara yang ditangani, to-do list sidang, dan unggah berkas perkara |
| **Client (Klien)** | `client1` | `client123` | Pemantauan transparansi status perkara hukum yang diajukan |

---

## 🌟 Fitur Utama Sistem

### A. Portal Publik & Akses Keadilan
- **Desain Mewah & Bermartabat**: Sesuai dengan [Design System](file:///e:/Project/lbh-main/.docs/design-system.md), mengusung kontras warna *Slate 950* dan *Amber Gold* (*Pro Justitia*).
- **Struktur Organisasi Dinamis**: Carousel marquee profil Dewan Pembina, Advokat, dan Paralegal.
- **Transparansi Legalitas**: Menampilkan legal standing UU Bantuan Hukum, Akta Notaris, dan SK Kemenkumham dilengkapi fitur *Modal Lightbox* untuk perbesaran dokumen.
- **Edukasi Hukum**: Publikasi artikel wawasan hukum (pidana, perdata, ketenagakerjaan, agraria).
- **Konsultasi Cepat**: Integrasi langsung ke WhatsApp darurat LBH.

### B. Sistem Manajemen Kantor Pengacara
- **Manajemen Kasus & Sidang**: Pencatatan nomor perkara, status perkara (*Open, On Hold, Closed*), dan timeline persidangan.
- **To-Do List Advokat**: Penjadwalan agenda kerja berdasarkan tingkat prioritas (Tinggi, Sedang, Rendah).
- **Arsip Berkas Hukum (Document Vault)**: Pengarsipan surat kuasa, somasi, gugatan, dan akta per perkara.
- **Pusat Konten Mandiri (Internal CMS)**: Pengelolaan artikel, galeri dokumentasi, dan susunan tim tanpa menyentuh kode program.

---

## 📚 Dokumentasi Lengkap (`/.docs`)

Dokumentasi teknis menyeluruh tersimpan di direktori [/.docs/](file:///e:/Project/lbh-main/.docs):
- [🎨 Design System & Visual Tokens](file:///e:/Project/lbh-main/.docs/design-system.md)
- [🏛️ Arsitektur Sistem](file:///e:/Project/lbh-main/.docs/architecture.md)
- [📡 Spesifikasi REST API](file:///e:/Project/lbh-main/.docs/api-spec.md)
- [🗄️ Skema Database & Relasi](file:///e:/Project/lbh-main/.docs/database.md)
- [🗺️ Peta Rute Frontend & Backend](file:///e:/Project/lbh-main/.docs/routes.md)
- [🚀 Panduan Deployment Produksi](file:///e:/Project/lbh-main/.docs/deployment.md)

---

## 📁 Struktur Direktori

```
lbh-main/
├── .docs/                 # Dokumentasi blueprint arsitektur, API, & design system
├── .legacy/               # Arsip terisolasi kode prototipe lama (index.php, api.php)
├── .tools/                # Runtime mandiri PHP 8.4.26, Composer 2.11, & CLI wrappers
├── backend/               # Backend API Framework Laravel 12 (SQLite)
├── frontend/              # Frontend SPA React 19 + Tailwind CSS v4 + Vite 8
├── instructions.txt       # Spesifikasi kebutuhan fungsional kantor pengacara
├── netlify.toml           # Konfigurasi deployment edge frontend
└── README.md              # Dokumentasi utama proyek
```

---
&copy; 2026 **LBH Punggawa Keadilan** — *Pro Justitia*. Pembela Rakyat, Penegak Keadilan.
