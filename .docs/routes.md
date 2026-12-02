# 🗺️ Peta Rute Sistem (Routes Map) — LBH Punggawa Keadilan

## 1. Frontend Routes (Single Page Application)

| Mode | Hash / Tab | Komponen | Akses | Deskripsi |
|---|---|---|---|---|
| **Publik** | `#home` | `Hero.jsx` | Publik | Beranda utama & tagline Pro Justitia |
| **Publik** | `#layanan` | `Services.jsx` | Publik | 9 Bidang layanan bantuan hukum |
| **Publik** | `#tim` | `Team.jsx` | Publik | Struktur kepengurusan & advokat (Marquee) |
| **Publik** | `#legalitas` | `Legalitas.jsx` | Publik | Akta Notaris & SK Menkumham (+ Lightbox) |
| **Publik** | `#artikel` | `Artikel.jsx` | Publik | Artikel edukasi hukum + modal baca |
| **Publik** | `#galeri` | `Galeri.jsx` | Publik | Dokumentasi kegiatan advokasi + lightbox |
| **Publik** | `#kontak` | `Sections.jsx` | Publik | Tombol hubungi WhatsApp & sekretariat |
| **Auth** | Modal Login | `LoginModal.jsx` | Publik | Login username/password (ikon mata) + CAPTCHA |
| **Portal** | `tab: home` | `Dashboard.jsx` | Auth | Ringkasan statistik, kasus terbaru, tugas prioritas |
| **Portal** | `tab: tasks` | `Dashboard.jsx` | Auth | Manajemen to-do list & jadwal sidang |
| **Portal** | `tab: cases` | `Dashboard.jsx` | Auth | Pelacakan & status perkara hukum |
| **Portal** | `tab: documents` | `Dashboard.jsx` | Auth | Upload & unduh berkas dokumen terproteksi |
| **Portal** | `tab: profile` | `Dashboard.jsx` | Auth | Informasi akun pengguna aktif |
| **Portal** | `tab: master` | `Dashboard.jsx` | Admin | Manajemen Pengacara, Klien, & Pengadilan |
| **Portal** | `tab: web` | `Dashboard.jsx` | Admin | Manajemen Tim & Galeri (upload foto) |
| **Portal** | `tab: content` | `Dashboard.jsx` | Admin | Manajemen Artikel hukum (upload cover) |

---

## 2. Backend Routes (Laravel 13)

| Method | Route Path | Controller / Action | Auth | Tujuan |
|---|---|---|---|---|
| `GET` | `/` & fallback web | `web.php` | Publik | Menyajikan `public/spa/index.html` (404 JSON untuk `/api/*`) |
| `GET` | `/up` | Laravel Health | Publik | Healthcheck aplikasi |
| `GET` | `/media/{path}` | `PublicContentController@media` | Publik | Fallback penyajian file media publik |
| `GET` | `/api/captcha` | `CaptchaController@generate` | Publik | Terbitkan CAPTCHA SVG 5 karakter (throttle 30/menit) |
| `POST` | `/api/login` | `AuthController@login` | Publik | Verifikasi CAPTCHA & kredensial, terbitkan Bearer token |
| `GET` | `/api/public/articles` | `PublicContentController@articles` | Publik | Daftar artikel hukum |
| `GET` | `/api/public/teams` | `PublicContentController@teams` | Publik | Daftar susunan tim |
| `GET` | `/api/public/gallery` | `PublicContentController@gallery` | Publik | Daftar foto galeri |
| `GET` | `/api/me` | `AuthController@me` | `auth.api` | Profil pengguna aktif |
| `POST` | `/api/logout` | `AuthController@logout` | `auth.api` | Cabut token sesi aktif |
| `GET` | `/api/dashboard` | `DashboardController@index` | `auth.api` | Data dashboard sesuai role |
| `GET/POST/PATCH/DELETE` | `/api/tasks*` | `TaskController` | `auth.api` | CRUD & toggle status tugas |
| `GET/POST/PATCH/DELETE` | `/api/cases*` | `CaseController` | `auth.api` | CRUD perkara, status, & timeline |
| `GET/POST/DELETE` | `/api/documents*` | `DocumentController` | `auth.api` | Upload, unduh privat, & hapus dokumen |
| `POST/PUT/DELETE` | `/api/users*` | `AdminController` | `role.admin` | Manajemen akun pengguna |
| `POST/PUT/DELETE` | `/api/courts*` | `AdminController` | `role.admin` | Manajemen master pengadilan |
| `POST/PUT/DELETE` | `/api/content/*` | `AdminController` | `role.admin` | CMS Tim, Galeri, & Artikel |
