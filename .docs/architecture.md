# 🏛️ Arsitektur Sistem — LBH Punggawa Keadilan

Dokumen ini menjelaskan rancangan arsitektur teknologi, pemisahan tanggung jawab (*separation of concerns*), aliran data, dan integrasi antar komponen pada sistem informasi LBH Punggawa Keadilan.

---

## 1. Diagram Arsitektur Tingkat Tinggi (High-Level Architecture)

```
┌─────────────────────────────────────────────────────────────────────────────────┐
│                           LAPISAN KLIEN (PRESENTATION)                          │
│                                                                                 │
│   ┌──────────────────────────────────┐      ┌───────────────────────────────┐   │
│   │   Website Publik & Edukasi       │      │   Portal Kantor Pengacara     │   │
│   │   - Beranda & Profil LBH         │      │   - Dashboard Perkara         │   │
│   │   - 9 Layanan Bantuan Hukum      │      │   - Manajemen Tugas & Sidang  │   │
│   │   - Galeri & Legalitas Resmi     │      │   - Arsip Berkas Dokumen      │   │
│   │   - Artikel Hukum & Wawasan      │      │   - CMS Tim, Artikel & Galeri │   │
│   └──────────────────────────────────┘      └───────────────────────────────┘   │
│                                      ▲                                          │
│                                      │ (React 19 + Tailwind v4 + Vite)          │
│                                      ▼                                          │
│                           Port Dev: http://localhost:6600                       │
└──────────────────────────────────────┬──────────────────────────────────────────┘
                                       │
                         REST API Call │ Bearer Token / JSON
                         (Port 6610)   │ CORS Enabled
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            LAPISAN SERVER & API (LOGIC)                         │
│                                                                                 │
│   ┌─────────────────────────────────────────────────────────────────────────┐   │
│   │  Laravel 12 REST API Framework (Powered by PHP 8.4 Standalone in .tools) │   │
│   │                                                                         │   │
│   │  - Auth Controller (Sanctum Token / Session)                            │   │
│   │  - Case & Timeline Controller                                           │   │
│   │  - Task & Docketing Controller                                          │   │
│   │  - Document Vault Controller                                            │   │
│   │  - Public Content API (Articles, Teams, Galleries)                      │   │
│   │  - File Upload Sanitizer & Validator                                    │   │
│   └────────────────────────────────────┬────────────────────────────────────┘   │
└────────────────────────────────────────┼────────────────────────────────────────┘
                                         │
                                         ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                            LAPISAN DATA (PERSISTENCE)                           │
│                                                                                 │
│   ┌─────────────────────────────────────┐   ┌───────────────────────────────┐   │
│   │   SQLite Database (Zero-Config)     │   │   Storage Berkas & Media      │   │
│   │   `backend/database/database.sqlite`│   │   `backend/storage/app/public`│   │
│   │   - Users & Roles (RBAC)            │   │   - Dokumen Perkara           │   │
│   │   - Cases, Timelines, Tasks, Docs   │   │   - Gambar Artikel & Galeri   │   │
│   │   - Articles, Teams, Courts         │   │   - Foto Profil Pengguna      │   │
│   └─────────────────────────────────────┘   └───────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────────────────────┘
```

---

## 2. Rincian Komponen Arsitektur

### A. Frontend Layer (Single Page Application)
- **Framework:** React 19.2 + Vite 8.3
- **CSS Engine:** Tailwind CSS v4.3
- **Port Pengembangan:** `6600`
- **Fitur Utama:**
  - Client-side routing berbasis Hash/State switcher.
  - Lightbox modal untuk melihat dokumen legalitas ukuran penuh.
  - Marquee carousel untuk profil tim advokat & paralegal.
  - Dashboard multi-role (Admin, Lawyer, Client) dengan panel monitoring perkara real-time.

### B. Backend Layer (REST API & CMS)
- **Framework:** Laravel 12 (v13.34)
- **Runtime PHP:** PHP 8.4.26 Standalone (terisolasi di `.tools/php84`)
- **Port Pengembangan:** `6610`
- **Tanggung Jawab:**
  - Validasi data masukan form (*Form Request Validation*).
  - Sanitasi file upload berkas dokumen hukum dan gambar.
  - Akses data terenkripsi dan pembatasan peran (*Role-Based Access Control*).

### C. Tools & Portabilitas Mandiri (`.tools/`)
- Seluruh kebutuhan PHP 8.4 dan Composer 2.11 diletakkan di direktori `.tools/`.
- Pengguna lokal tidak diwajibkan meng-upgrade PHP global di XAMPP, sehingga terhindar dari konflik versi dengan project lain di komputer yang sama.
