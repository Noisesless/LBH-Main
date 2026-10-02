# 📡 Spesifikasi API (API Specification) — LBH Punggawa Keadilan

**Base URL:** `http://127.0.0.1:6610/api`  
**Content-Type:** `application/json`  
**Authentication:** `Authorization: Bearer <token>` (Untuk endpoint terproteksi)

---

## 1. Modul Autentikasi (Authentication)

### `POST /login`
Mengautentikasi pengguna sistem (Admin, Lawyer, Client).
- **Request Body:**
  ```json
  {
    "username": "admin",
    "password": "admin123"
  }
  ```
- **Response Success (200 OK):**
  ```json
  {
    "success": true,
    "token": "1|laravel_sanctum_token...",
    "user": {
      "id": 1,
      "username": "admin",
      "full_name": "Administrator",
      "email": "admin@lawyerapp.com",
      "role": "admin",
      "avatar": null
    }
  }
  ```

### `GET /me` (Protected)
Mengambil data profil pengguna yang sedang login.

### `POST /logout` (Protected)
Mencabut token sesi pengguna aktif.

---

## 2. Modul Publik (Public Portal Data)

### `GET /public/articles`
Mendapatkan daftar artikel hukum dan edukasi masyarakat.
- **Response (200 OK):** Array objek artikel `{ id, title, category, content, image, created_at }`.

### `GET /public/teams`
Mendapatkan susunan pengurus dan advokat LBH untuk tampilan marquee.
- **Response (200 OK):** Array objek tim `{ id, name, position, region, image }`.

### `GET /public/gallery`
Mendapatkan daftar dokumentasi foto kegiatan bantuan hukum.
- **Response (200 OK):** Array objek galeri `{ id, image, css_class }`.

---

## 3. Modul Manajemen Perkara (Case Management)

### `GET /cases` (Protected)
Mendapatkan daftar perkara yang ditangani.

### `POST /cases` (Protected)
Mendaftarkan perkara hukum baru.
- **Request Body:**
  ```json
  {
    "title": "Gugatan Sengketa Tanah SHM No. 45",
    "client_name": "Bapak Hartono",
    "description": "Sengketa batas kepemilikan tanah di wilayah Purbalingga.",
    "court": "PN Purbalingga",
    "case_number": "12/Pdt.G/2026/PN.Pbg",
    "start_date": "2026-10-01",
    "assigned_to": 2
  }
  ```

### `PATCH /cases/{id}/status` (Protected)
Memperbarui status perkara (`Open`, `On Hold`, `Closed`).

### `POST /cases/{id}/timeline` (Protected)
Menambahkan catatan aktivitas persidangan atau mediasi pada perkara.

---

## 4. Modul Tugas & Jadwal Sidang (Tasks & Docketing)

### `GET /tasks` (Protected)
Mendapatkan to-do list dan jadwal sidang.

### `POST /tasks` (Protected)
Menambahkan agenda sidang atau tugas baru.

### `PATCH /tasks/{id}/toggle` (Protected)
Mengubah status tugas antara `pending` dan `completed`.

---

## 5. Modul Dokumen Berkas Hukum (Document Vault)

### `GET /documents` (Protected)
Mendapatkan daftar berkas hukum yang terarsip.

### `POST /documents/upload` (Protected, Multipart)
Mengunggah berkas perkara (Surat Kuasa, Somasi, Gugatan, Bukti Surat).
- **Format yang Didukung:** PDF, DOCX, JPG, PNG (Maks 10MB).
