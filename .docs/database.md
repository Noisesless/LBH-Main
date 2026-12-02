# 🗄️ Skema Database — LBH Punggawa Keadilan

**Engine:** MySQL / MariaDB (Production) | SQLite (Development & PHPUnit)

---

## 1. Entity Relationship Diagram (Ringkas)

```
[ users ] 1 ──< [ api_tokens ] (user_id)
    │
    ├──< [ cases ] (client_id / assigned_to)
    │       ├──< [ case_timelines ] (case_id)
    │       └──< [ documents ] (case_id)
    │
    └──< [ tasks ] (assigned_to / case_id)

[ courts ] (Master Pengadilan)
[ articles ] (Artikel Edukasi Hukum)
[ teams ] (Pengurus & Advokat LBH)
[ galleries ] (Dokumentasi Foto Kegiatan)
```

---

## 2. Struktur Tabel Utama

### A. `users`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT / INTEGER PK | ID Unik |
| `username` | VARCHAR(64) UNIQUE | Username login |
| `full_name` | VARCHAR(128) | Nama lengkap & gelar |
| `name` | VARCHAR(255) | Nama tampilan Laravel |
| `email` | VARCHAR(255) UNIQUE | Email resmi |
| `role` | VARCHAR(32) | `admin`, `lawyer`, `client` |
| `avatar` | VARCHAR(255) NULL | Path foto profil |
| `password` | VARCHAR(255) | Hash kata sandi |
| `created_at` / `updated_at` | TIMESTAMP | Timestamp sistem |

### B. `api_tokens`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | BIGINT PK | ID Token |
| `user_id` | FK `users.id` | Pemilik token (cascade delete) |
| `name` | VARCHAR(64) | Nama klien (`spa`) |
| `token` | CHAR(64) UNIQUE | Hash SHA-256 token |
| `last_used_at` / `expires_at` | TIMESTAMP NULL | Masa aktif token (7 hari) |

### C. `cases` & `case_timelines`
- **`cases`**: `id`, `title`, `client_id` (FK `users.id` nullable), `client_name`, `status` (`Open`, `In Progress`, `On Hold`, `Closed`), `description`, `court`, `case_number`, `start_date`, `assigned_to` (FK `users.id` nullable).
- **`case_timelines`**: `id`, `case_id` (FK `cases.id` cascade), `date`, `activity`, `by`.

### D. `tasks`
- `id`, `title`, `type` (`Sidang`, `Dokumen`, `Konsultasi`, `Laporan`, `Mediasi`), `priority` (`Tinggi`, `Sedang`, `Rendah`), `date`, `status` (`pending`, `completed`), `case_id` (FK nullable), `assigned_to` (FK nullable).

### E. `documents`
- `id`, `title`, `type` (`Surat Kuasa`, `Somasi`, `Gugatan`, `Akta`, `Perjanjian`, `Lainnya`), `case_id` (FK nullable), `file_path` (privat di `storage/app/private/documents`), `original_name`, `mime_type`, `file_size`, `uploaded_by` (FK nullable).

### F. Konten Publik & Master: `courts`, `articles`, `teams`, `galleries`
- **`courts`**: `id`, `name` (UNIQUE)
- **`articles`**: `id`, `category`, `title`, `content`, `image`, `published_at`
- **`teams`**: `id`, `name`, `position`, `region`, `image`, `sort_order`
- **`galleries`**: `id`, `image`, `caption`, `css_class`, `sort_order`
