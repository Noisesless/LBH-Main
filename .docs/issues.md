# 🐛 Issue Tracker — LBH Punggawa Keadilan

Daftar temuan dan penyelesaian bug/keamanan (FIFO maks 10 RESOLVED).

---

## OPEN
*(Tidak ada issue terbuka saat ini.)*

---

## RESOLVED
1. **[RESOLVED — 2026-12-02]** `ISS-007`: Query `TaskController@index` dan `DocumentController@index` untuk role `client` kini menyertakan record yang terhubung ke kasus klien (`case_id`), selaras dengan `DashboardController@index`; validasi URL gambar manual di `AdminController` dan `resolveMediaUrl()` diperketat terhadap skema berbahaya; warning `oxlint` di `LoginModal.jsx` diatasi.
2. **[RESOLVED — 2026-12-02]** `ISS-006`: `LoginModal.jsx` dan `AuthController` belum memiliki toggle visibilitas password dan verifikasi CAPTCHA faktual — ditambahkan ikon mata (`Eye`/`EyeSlash`) serta CAPTCHA SVG 5-karakter berbasis cache server (`CaptchaController`).
3. **[RESOLVED — 2026-12-02]** `ISS-005`: Gambar sampul beberapa artikel hukum masih memakai aset acak/watermark tidak sesuai tema — diganti gambar editorial bertema hukum serta penyelarasan 6 artikel edukasi LBH.
4. **[RESOLVED — 2026-12-02]** `ISS-004`: Fallback `web.php` mengembalikan `200 HTML` pada rute `/api/*` yang tidak terdaftar dan header keamanan terduplikasi antara Laravel & Nginx `global_settings` — diperbaiki dengan `404 JSON` untuk `/api/*`, `config('app.nginx_security_headers')`, serta blokir `.php` di folder media/uploads pada Nginx.
5. **[RESOLVED — 2026-12-02]** `ISS-003`: Frontend sebelumnya membaca file statis `frontend/public/data.json` yang berisi kredensial plaintext — `data.json` dihapus dan seluruh fitur disambungkan penuh ke REST API Laravel 13 + MySQL.
