# 🗄️ Skema Database — LBH Punggawa Keadilan

**Engine:** SQLite (Development Default) / Kompatibel MySQL (Production)  
**File Database Dev:** `backend/database/database.sqlite`

---

## 1. Entity Relationship Diagram (Teks Ringkas)

```
[ users ] 1 ──< [ cases ] (assigned_to / lawyer)
    │                │
    │                ├──< [ case_timelines ] (case_id)
    │                └──< [ documents ] (case_id)
    │
    └──< [ tasks ] (assigned_to / case_id)

[ courts ] (Master Pengadilan)
[ articles ] (Konten Berita & Wawasan Hukum)
[ teams ] (Pengurus & Tenaga Hukum Organisasi)
[ gallery ] (Dokumentasi Foto Kegiatan)
```

---

## 2. Struktur Tabel Utama

### A. Tabel `users`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | ID Unik |
| `username` | VARCHAR(64) UNIQUE | Akun login pengguna |
| `password` | VARCHAR(255) | Hash kata sandi (Bcrypt) |
| `full_name`| VARCHAR(128) | Nama lengkap dan gelar advokat |
| `email` | VARCHAR(128) UNIQUE | Email resmi |
| `role` | VARCHAR(32) | Hak akses: `admin`, `lawyer`, `client` |
| `avatar` | VARCHAR(255) NULL | Path file foto profil |
| `created_at` / `updated_at` | DATETIME | Timestamp pencatatan |

### B. Tabel `cases`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | ID Kasus |
| `title` | VARCHAR(255) | Judul perkara / gugatan |
| `client_id` | INTEGER NULL | Relasi ke `users.id` jika klien terdaftar |
| `client_name` | VARCHAR(128) | Nama pihak prinsipal / klien |
| `status` | VARCHAR(32) | `Open`, `In Progress`, `On Hold`, `Closed` |
| `description` | TEXT | Ringkasan pokok perkara |
| `court` | VARCHAR(128) | Instansi pengadilan (PN, PA, PTUN, dll) |
| `case_number` | VARCHAR(64) | Nomor register perkara resmi |
| `start_date` | DATE | Tanggal pendaftaran perkara |
| `assigned_to`| INTEGER NULL | Advokat penanggung jawab (`users.id`) |

### C. Tabel `case_timelines`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | ID Catatan Aktivitas |
| `case_id` | INTEGER | Relasi ke `cases.id` |
| `date` | DATE | Tanggal persidangan / aktivitas |
| `activity` | TEXT | Deskripsi sidang/mediasi/pembuktian |
| `by` | VARCHAR(128) | Nama pencatat / advokat yang hadir |

### D. Tabel `tasks`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | ID Tugas |
| `title` | VARCHAR(255) | Uraian agenda / to-do list |
| `date` | DATE | Tenggat waktu agenda |
| `priority` | VARCHAR(16) | `Tinggi`, `Sedang`, `Rendah` |
| `status` | VARCHAR(16) | `pending`, `completed` |
| `type` | VARCHAR(32) | `Sidang`, `Dokumen`, `Konsultasi`, `Mediasi` |
| `case_id` | INTEGER NULL | Relasi kasus (opsional) |
| `assigned_to` | INTEGER NULL | Advokat pelaksana |

### E. Tabel `documents`
| Kolom | Tipe Data | Keterangan |
|---|---|---|
| `id` | INTEGER PRIMARY KEY AUTOINCREMENT | ID Berkas |
| `title` | VARCHAR(255) | Nama berkas dokumen |
| `type` | VARCHAR(32) | `Surat Kuasa`, `Somasi`, `Gugatan`, `Akta` |
| `case_id` | INTEGER NULL | Terhubung ke perkara |
| `file_path`| VARCHAR(255) | Lokasi berkas di storage |
| `uploaded_by` | INTEGER NULL | ID pengunggah |

### F. Tabel Konten Publik: `articles`, `teams`, `gallery`, `courts`
- **`articles`**: `id`, `category`, `title`, `content`, `image`, `created_at`
- **`teams`**: `id`, `name`, `position`, `region`, `image`
- **`gallery`**: `id`, `image`, `css_class`
- **`courts`**: `id`, `name`
