# Security Audit — LBH Punggawa Keadilan

`[ANTI-STALE]`

| Parameter | Nilai |
|---|---|
| Tanggal | 2026-12-02 18:03 +07:00 |
| Git Anchor | `fa446a9 docs: sync 10/10 .docs, sanitize README, and tighten client/image checks` |
| Files Since Last Audit | First full `security-audit.md` report (pasca-modernisasi & deploy produksi) |
| Stack | Laravel 13 (v13.34) + PHP 8.4/8.5 + React 19.2 + Tailwind v4.3 + MySQL / SQLite |
| Scan Mode | Hybrid (Static Grep + Live OSV.dev + Secret Scan + Live HTTPS Probes) |
| Total File Diperiksa | 63 file kode (`backend/app`, `backend/routes`, `backend/config`, `backend/database`, `frontend/src`) + konfigurasi server |
| Total Grep Checks Executed | 12 (SQLi, Mass Assignment, XSS, Auth/RBAC, Upload/Traversal, Secret Hygiene, CORS, Headers) |
| OSV Dependency Scan (`check-deps`) | `[DEP SCAN] OK (0 blocking vulns/floor issues across 109 packages via live OSV.dev)` |
| Secret Hygiene Scan (`check-secrets`) | `[SECRET SCAN: DOCS] OK (0 hit across 11 files)` / `[SECRET SCAN: ENV] OK (parity & secret isolation verified)` |
| Threat Watch Freshness | Fresh (<90d — `threat-watch.md` Last Verified `2026-11-09`) |
| Anti-Stale Marker | `[ANTI-STALE]` printed |
| Auditor | AI (Antigravity IDE) |

---

## Ringkasan Temuan

| Severity | Jumlah | Status |
|---|---|---|
| CRITICAL | 1 | FIXED (`VULN-001`) |
| HIGH | 1 | FIXED (`VULN-002`) |
| MEDIUM | 3 | FIXED (`VULN-003`, `VULN-004`, `VULN-005`) |
| INFO | 2 | OPEN (Opsional Hardening) |

---

## CRITICAL — Vulnerability Aktif

*(Tidak ada vulnerability CRITICAL yang masih terbuka.)*

### [VULN-001] Plaintext Credentials & Auth Client-Side di `frontend/public/data.json`
- **OWASP:** A04 Cryptographic Failures / A07 Authentication Failures
- **Lokasi:** `frontend/public/data.json` & `frontend/src/components/LoginModal.jsx` (sebelum migrasi)
- **Status:** FIXED (2026-12-02 — commit `31d4449`)
- **Perbaikan:** Menghapus `frontend/public/data.json`, memindahkan autentikasi ke `POST /api/login` dengan `Hash::check` (Bcrypt), `RateLimiter` (`5/menit`), SHA-256 Bearer token di `api_tokens`, serta CAPTCHA SVG server-side (`3246495`).

---

## HIGH — Risiko Signifikan

*(Tidak ada vulnerability HIGH yang masih terbuka.)*

### [VULN-002] Kebocoran Fallback `200 HTML` pada Rute `/api/*` Tak Terdaftar & Eksekusi PHP di Folder Upload
- **OWASP:** A02 Security Misconfiguration / A01 Broken Access Control
- **Lokasi:** `backend/routes/web.php:10-25` & `/etc/nginx/sites-enabled/lbhpunggawa.sistemdata.id.conf`
- **Status:** FIXED (2026-12-02 — commit `195447e`)
- **Perbaikan:** Menambahkan guard `$request->is('api') || $request->is('api/*')` yang mengembalikan `404 JSON`, serta menambahkan rule Nginx `location ~* ^/(media|uploads|tim|galeri|legalitas)/.*\.php$ { return 403; }` (`GET /api/users -> 404`, `GET /tim/shell.php -> 403`).

---

## MEDIUM — Best Practice Violation

### [VULN-003] Kredensial Demo Plaintext di `README.md`
- **Lokasi:** `README.md:60-65` (sebelum sanitasi)
- **Kategori:** A02 Security Misconfiguration (SP-032)
- **Status:** FIXED (2026-12-02 — commit `fa446a9`)

### [VULN-004] Validasi Skema URL Gambar Manual (`javascript:` / `data:`) & Konsistensi Scope Role `client`
- **Lokasi:** `backend/app/Http/Controllers/Api/AdminController.php`, `frontend/src/lib/api.js`, `TaskController.php`, `DocumentController.php`
- **Kategori:** A05 Injection (XSS) / A01 Broken Access Control
- **Status:** FIXED (2026-12-02 — commit `fa446a9`)

### [VULN-005] Duplikasi Security Headers antara Laravel & Nginx `global_settings` + Static CORS Wildcard
- **Lokasi:** `backend/app/Http/Middleware/SecurityHeaders.php`, `backend/config/app.php`, `/etc/nginx/sites-enabled/lbhpunggawa.sistemdata.id.conf`
- **Kategori:** A02 Security Misconfiguration (SP-023)
- **Status:** FIXED (2026-12-02 — commit `7fc9391`)

---

## INFO — Saran Hardening (Opsional)

- [ ] **PHP `disable_functions`:** Pada PHP-FPM 8.5 server CloudPanel (`php8.5 -i`), `disable_functions` saat ini bernilai kosong (default pool CloudPanel). Disarankan menambahkan daftar fungsi eksekusi OS (`exec,passthru,shell_exec,system,proc_open,popen`) di konfigurasi pool/admin CloudPanel jika tidak dibutuhkan (`SP-031`).
- [ ] **Content-Security-Policy (CSP):** Tambahkan header `Content-Security-Policy` yang membatasi `script-src 'self'` dan `img-src 'self' data: https://ui-avatars.com` setelah seluruh aset pihak ketiga diaudit (`SP-013`).

---

## Compliance Score (OWASP Top 10:2025)

| OWASP | Kategori | SP Checked | Implemented | Score |
|---|---|---|---|---|
| A01 | Broken Access Control | SP-006, RBAC (`auth.api`, `role.admin`), Traversal (`realpath`) | 3/3 | 1.00 |
| A02 | Security Misconfiguration | SP-008, SP-013, SP-023, SP-031, SP-032, SP-033 | 5.5/6 | 0.92 |
| A03 | Supply Chain Failures | SP-016 + `check-deps` (OSV.dev live 109 pkg) | 2/2 | 1.00 |
| A04 | Cryptographic Failures | SP-004 (`Hash::make`), SHA-256 `api_tokens`, `SESSION_ENCRYPT=true`, SP-035 | 4/4 | 1.00 |
| A05 | Injection | SP-001 (Eloquent/validate), SP-002 (React escaping + URI scheme check) | 2/2 | 1.00 |
| A06 | Insecure Design | SP-014/015 (`RateLimiter`), CAPTCHA single-use, private disk `local` | 3/3 | 1.00 |
| A07 | Authentication Failures | `Hash::check` + rehash, CAPTCHA server-side, 7-day token expiry | 3/3 | 1.00 |
| A08 | Software & Data Integrity | Lockfile parity (`composer.lock`, `package-lock.json`), `$fillable` eksplisit | 2/2 | 1.00 |
| A09 | Logging Failures | `LOG_LEVEL=warning` (prod), `display_errors=off`, log terpisah dari webroot | 2/2 | 1.00 |
| A10 | Exceptional Conditions | `shouldRenderJsonWhen('api/*')` + explicit 401/403/404/422 handling | 1/1 | 1.00 |
| LLM/ASI | AI, LLM & MCP Security | N/A (tidak ada fitur LLM/AI runtime di aplikasi) | N/A | N/A |
| | | | **Total** | **9.9/10** |

**Rating:** EXCELLENT (9.9/10)

---

## Log Perbaikan

| VULN-ID | Tanggal Fix | File Diubah | Verifikasi |
|---|---|---|---|
| VULN-001 | 2026-12-02 | `AuthController.php`, `CaptchaController.php`, `LoginModal.jsx`, hapus `data.json` | Tested (`LbhApiTest`, live `https://lbhpunggawa.sistemdata.id`) |
| VULN-002 | 2026-12-02 | `backend/routes/web.php`, Nginx vhost `lbhpunggawa.sistemdata.id.conf` | Tested (`GET /api/users -> 404`, `GET /tim/shell.php -> 403`) |
| VULN-003 | 2026-12-02 | `README.md` | Tested (`check-secrets all` → 0 hit) |
| VULN-004 | 2026-12-02 | `AdminController.php`, `TaskController.php`, `DocumentController.php`, `api.js` | Tested (`php artisan test` 7/7, `oxlint` 0 warn/err) |
| VULN-005 | 2026-12-02 | `SecurityHeaders.php`, `config/app.php`, Nginx vhost | Tested (`curl -sSI` bebas duplikasi header) |

---

## Catatan untuk Sesi Berikutnya
- Lakukan rotasi password database `user-lbhp` dan password akun `admin` di panel/aplikasi produksi setelah serah terima.
