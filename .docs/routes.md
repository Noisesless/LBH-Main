# 🗺️ Peta Rute Sistem (Routes Map) — LBH Punggawa Keadilan

## 1. Frontend Routes (Single Page Application — Port 6600)

| Mode | Hash Path / Tab | Komponen | Akses | Deskripsi Halaman |
|---|---|---|---|---|
| **Publik** | `#home` | `Hero.jsx` | Publik | Beranda utama & tagline Pro Justitia |
| **Publik** | `#layanan` | `Services.jsx` | Publik | 9 Bidang layanan bantuan hukum |
| **Publik** | `#tim` | `Team.jsx` | Publik | Struktur kepengurusan & advokat (Marquee) |
| **Publik** | `#legalitas` | `Legalitas.jsx` | Publik | Akta Notaris & SK Menkumham (+ Lightbox) |
| **Publik** | `#artikel` | `Artikel.jsx` | Publik | Publikasi wawasan & edukasi hukum |
| **Publik** | `#galeri` | `Galeri.jsx` | Publik | Foto dokumentasi kegiatan advokasi |
| **Publik** | `#kontak` | `Sections.jsx (KontakCTA)` | Publik | Tombol hubungi WhatsApp & sekretariat |
| **Portal** | `tab: home` | `Dashboard.jsx` | Auth (Semua Role) | Ringkasan perkara, statistik, quick action |
| **Portal** | `tab: tasks` | `Dashboard.jsx` | Auth (Semua Role) | Manajemen to-do list & jadwal sidang |
| **Portal** | `tab: cases` | `Dashboard.jsx` | Auth (Semua Role) | Pelacakan status perkara hukum |
| **Portal** | `tab: documents` | `Dashboard.jsx` | Auth (Semua Role) | Pengarsipan berkas dokumen perkara |
| **Portal** | `tab: profile` | `Dashboard.jsx` | Auth (Semua Role) | Informasi akun dan data advokat |
| **Portal** | `tab: master` | `Dashboard.jsx` | Admin Khusus | Manajemen data Pengacara, Klien, Pengadilan |
| **Portal** | `tab: web` | `Dashboard.jsx` | Admin Khusus | Manajemen konten Tim & Galeri publik |
| **Portal** | `tab: content` | `Dashboard.jsx` | Admin Khusus | Penulisan & penerbitan artikel hukum |

---

## 2. API Routes (Backend Laravel 12 — Port 6610)

| Method | Route Path | Controller / Action | Auth | Tujuan |
|---|---|---|---|---|
| `POST` | `/api/login` | `AuthController@login` | Publik | Login pengguna & penerbitan token |
| `GET` | `/api/public/articles` | `PublicContentController@articles` | Publik | Data artikel untuk landing page |
| `GET` | `/api/public/teams` | `PublicContentController@teams` | Publik | Data susunan tim pengurus |
| `GET` | `/api/public/gallery` | `PublicContentController@gallery` | Publik | Data foto galeri kegiatan |
| `GET` | `/api/me` | `AuthController@me` | Sanctum | Informasi user aktif |
| `POST` | `/api/logout` | `AuthController@logout` | Sanctum | Revoke token autentikasi |
| `GET` | `/api/cases` | `CaseController@index` | Sanctum | Daftar perkara aktif |
| `POST` | `/api/cases` | `CaseController@store` | Sanctum | Registrasi perkara baru |
| `PATCH`| `/api/cases/{id}/status` | `CaseController@updateStatus` | Sanctum | Perubahan status perkara |
| `POST` | `/api/cases/{id}/timeline`| `CaseController@addTimeline` | Sanctum | Penambahan catatan persidangan |
| `GET` | `/api/tasks` | `TaskController@index` | Sanctum | Agenda kerja & jadwal sidang |
| `POST` | `/api/tasks` | `TaskController@store` | Sanctum | Tambah agenda kerja baru |
| `PATCH`| `/api/tasks/{id}/toggle` | `TaskController@toggle` | Sanctum | Centang selesai / pending tugas |
| `GET` | `/api/documents` | `DocumentController@index` | Sanctum | Arsip berkas dokumen |
| `POST` | `/api/documents/upload` | `DocumentController@upload` | Sanctum | Unggah berkas dokumen |
| `POST` | `/api/content/articles` | `ContentController@saveArticle`| Admin | Tambah/Ubah artikel wawasan |
| `POST` | `/api/content/teams` | `ContentController@saveTeam` | Admin | Kelola profil pengurus LBH |
| `DELETE`| `/api/content/articles/{id}` | `ContentController@destroyArticle` | Admin | Hapus artikel wawasan |
