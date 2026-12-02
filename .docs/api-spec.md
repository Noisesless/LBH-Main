# 📡 Spesifikasi API (API Specification) — LBH Punggawa Keadilan

**Base URL:** `/api` (Same-origin di `https://lbhpunggawa.sistemdata.id/api`; dev proxy Vite port `6600` → `127.0.0.1:6610`)  
**Content-Type:** `application/json` (atau `multipart/form-data` untuk upload berkas)  
**Authentication:** `Authorization: Bearer <id>|<token>` (SHA-256 hashed DB token di `api_tokens`)

---

## 1. Modul Autentikasi
- `GET /api/captcha` — Terbitkan `captcha_id` + SVG CAPTCHA 5 karakter alfanumerik (single-use, TTL 5 menit).
- `POST /api/login` — Rate-limited (`5/menit`), verifikasi CAPTCHA + password hash, terbitkan Bearer token.
- `GET /api/me` *(auth.api)* — Data user aktif (tanpa password).
- `POST /api/logout` *(auth.api)* — Cabut token aktif.

## 2. Modul Publik
- `GET /api/public/articles` — Daftar artikel hukum.
- `GET /api/public/teams` — Daftar struktur pengurus & advokat.
- `GET /api/public/gallery` — Daftar dokumentasi foto kegiatan.

## 3. Modul Dashboard & Operasional *(auth.api)*
- `GET /api/dashboard` — Data gabungan sesuai role (`admin`, `lawyer`, `client`).
- `GET /api/tasks`, `POST /api/tasks`, `PATCH /api/tasks/{task}/toggle`, `DELETE /api/tasks/{task}`
- `GET /api/cases`, `POST /api/cases`, `PATCH /api/cases/{legalCase}/status`, `POST /api/cases/{legalCase}/timeline`, `DELETE /api/cases/{legalCase}`
- `GET /api/documents`, `POST /api/documents/upload`, `GET /api/documents/{document}/download`, `DELETE /api/documents/{document}`

## 4. Modul Admin Master & CMS *(auth.api + role.admin)*
- `POST /api/users`, `PUT /api/users/{user}`, `DELETE /api/users/{user}`
- `POST /api/courts`, `PUT /api/courts/{court}`, `DELETE /api/courts/{court}`
- `POST /api/content/teams`, `PUT /api/content/teams/{team}`, `DELETE /api/content/teams/{team}`
- `POST /api/content/gallery`, `DELETE /api/content/gallery/{gallery}`
- `POST /api/content/articles`, `PUT /api/content/articles/{article}`, `DELETE /api/content/articles/{article}`
