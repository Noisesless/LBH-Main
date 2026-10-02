# 🎨 Design System — LBH Punggawa Keadilan
**Versi:** 2.0.0  
**Stack:** Tailwind CSS v4 + React 19 + Standalone PHP 8.4 / Laravel 12  
**Filosofi Desain:** *Authoritative Elegance, Dignified Legal Heritage, Modern Anti-Slop*

---

## 1. Visual DNA & Design Tokens

### A. Palet Warna (Color Palette)
Dirancang khusus untuk institusi hukum dan peradilan (*Pro Justitia*), memancarkan wibawa hukum dengan aksen emas keadilan (*Scales of Justice*):

| Token CSS | Nilai HEX | Nilai oklch | Peruntukan |
|---|---|---|---|
| `--vibe-background` | `#0f172a` (Slate 900) | `oklch(0.208 0.042 265.755)` | Latar belakang hero, header, footer, & dark surfaces |
| `--vibe-surface` | `#1e293b` (Slate 800) | `oklch(0.279 0.041 260.031)` | Sidebar dashboard, container kartu gelap |
| `--vibe-card` | `#ffffff` | `oklch(1 0 0)` | Kartu layanan, artikel, dokumen di area terang |
| `--vibe-text-main` | `#0f172a` | `oklch(0.208 0.042 265.755)` | Tipografi utama heading & body area terang |
| `--vibe-text-sub` | `#64748b` | `oklch(0.554 0.046 257.417)` | Teks sekunder, keterangan tanggal, sub-label |
| `--vibe-accent-1` | `#d97706` (Amber 600) | `oklch(0.665 0.179 58.318)` | Tombol primer, border aksen, badge penegak |
| `--vibe-accent-2` | `#fbbf24` (Amber 400) | `oklch(0.852 0.199 91.936)` | Highlight teks, aksen emas, status peringatan |
| `--vibe-gold` | `#eab308` (Yellow 500)| `oklch(0.795 0.184 86.047)` | Ikon peradilan, bintang reputasi |
| `--vibe-error` | `#ef4444` (Red 500) | `oklch(0.637 0.237 25.331)` | Tugas prioritas tinggi, tombol hapus, badge bahaya |
| `--vibe-success` | `#10b981` (Emerald 500)| `oklch(0.696 0.17 162.48)` | Tombol WhatsApp konsultasi, status selesai, verified |

### B. Tipografi Resmi (Typography Pairing)
- **Heading Font:** `Playfair Display`, serif (Klasik, berwibawa, mencerminkan preseden hukum).
- **Body Font:** `Plus Jakarta Sans`, sans-serif (Sangat mudah dibaca pada dokumen hukum dan tabel perkara).
- **Font Hierarchy:**
  - H1 / Hero Title: `text-4xl md:text-7xl font-extrabold font-serif leading-tight`
  - H2 / Section Title: `text-3xl md:text-5xl font-extrabold font-serif tracking-tight`
  - H3 / Card Title: `text-xl md:text-2xl font-bold font-serif`
  - H4 / Sub-heading: `text-base md:text-lg font-bold font-sans`
  - Body Normal: `text-sm md:text-base font-normal leading-relaxed`
  - Caption / Meta: `text-xs md:text-[11px] font-medium tracking-wide`

### C. Geometri & Elevasi (Geometry & Shadows)
- `--radius-sm`: `0.5rem` (8px) — Pill badges, icon containers.
- `--radius-md`: `0.75rem` (12px) — Input form, tombol aksi, table cell card.
- `--radius-lg`: `1rem` (16px) — Kartu layanan, artikel, modal box.
- `--radius-xl`: `1.5rem` (24px) — Hero banners, container dashboard utama.
- **Shadow Tokens:**
  - `shadow-sm`: `0 1px 2px 0 rgb(0 0 0 / 0.05)`
  - `shadow-md`: `0 4px 6px -1px rgb(0 0 0 / 0.1)`
  - `shadow-xl`: `0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)`
  - `shadow-gold`: `0 10px 25px -3px rgba(217, 119, 6, 0.25)`

### D. Standar Ikonografi (One Icon Family Rule — Phosphor Icons)
Sesuai **Visual Rules §VISUAL RULES (Anti-AI-SLOP #13 & #15)**, aplikasi menerapkan satu keluarga ikon resmi: **`@phosphor-icons/react`**.  
Dilarang keras mencampur library ikon lain, menggunakan SVG mentah (hand-rolled), atau menyematkan emoji mentah/simbol unicode kasar sebagai representasi antarmuka.

| Variasi Weight | Peruntukan | Contoh Komponen & Ikon |
|---|---|---|
| **`duotone`** | Kartu layanan, section header, watermark hukum, stat cards | `Scales`, `Certificate`, `Briefcase`, `ShieldCheck`, `Eye`, `Target` |
| **`fill`** | Aksi primer, status aktif, social icons, feedback | `WhatsappLogo`, `Phone`, `Envelope`, `CheckCircle`, `FacebookLogo` |
| **`bold`** | Tombol aksi cepat, counter, kontrol modal, close/plus | `Plus`, `X`, `DownloadSimple`, `UploadSimple`, `FloppyDisk` |
| **`regular`** | Navigasi menu, tabel meta data, status netral, waktu | `House`, `Clock`, `User`, `CalendarBlank`, `Trash`, `PencilSimple` |

---

## 2. Component Token Registry (§7B — 32 Komponen)

| # | Komponen | Token & Class Pattern | Spesifikasi Visual |
|---|---|---|---|
| 1 | **Navbar Publik** | `bg-slate-950/90 backdrop-blur-md border-b border-amber-600/20` | Fixed sticky, z-50, shadow-xl |
| 2 | **Sidebar Admin** | `bg-slate-950 text-white border-r border-amber-900/20 w-72` | Full height, no-scrollbar, radial ambient, Phosphor menu icons |
| 3 | **Hero Banner** | `min-h-[100dvh] bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950` | Scale background, overlay gelap, centered, Phosphor WhatsApp CTA |
| 4 | **Footer** | `bg-slate-950 text-slate-400 border-t border-slate-900` | 3 kolom info kontak, Phosphor MapPin/Phone/Envelope, copyright bar |
| 5 | **Tombol Primer (Gold)** | `bg-gradient-to-r from-amber-600 to-amber-500 text-slate-950 font-bold` | Hover shadow glow, rounded-lg |
| 6 | **Tombol WhatsApp (CTA)** | `bg-emerald-600 hover:bg-emerald-500 text-white font-bold` | Shadow-emerald, Phosphor WhatsappLogo weight="fill" |
| 7 | **Tombol Sekunder (Outline)**| `bg-amber-500/10 border border-amber-500/30 text-amber-300` | Backdrop-blur, hover:bg-amber-500/20 |
| 8 | **Kartu Layanan** | `bg-white p-7 rounded-2xl border border-slate-200/80 hover:shadow-xl` | Icon container amber-50, Phosphor duotone icons |
| 9 | **Kartu Artikel** | `bg-white rounded-2xl border border-slate-200 overflow-hidden` | Image zoom on hover, pill category overlay, CalendarBlank icon |
| 10 | **Kartu Legalitas** | `bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 border border-amber-600/25` | Inner icon glow, Certificate & SealCheck duotone icons |
| 11 | **Card Marquee Tim** | `w-28 md:w-32 rounded-full overflow-hidden border-2 border-amber-600/50` | Circular avatar, role pill, hover scale 1.05 |
| 12 | **Modal Login** | `bg-white max-w-md p-8 rounded-3xl shadow-2xl border border-slate-100` | User & Lock icons, spinner animation, backdrop blur-sm |
| 13 | **Modal Lightbox** | `fixed inset-0 z-[120] bg-slate-950/80 backdrop-blur-md` | Preview sertifikat / galeri gambar penuh, X bold close button |
| 14 | **Input Form** | `w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-amber-500` | Clean typography, placeholder slate-400 |
| 15 | **Badge Kategori** | `bg-slate-950/80 text-amber-400 text-[10px] font-bold px-3 py-1 rounded-full border` | Uppercase, tracking-wider |
| 16 | **Badge Status Open** | `bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2.5 py-0.5 rounded-full` | Status perkara aktif |
| 17 | **Badge Status On Hold** | `bg-amber-50 text-amber-700 border border-amber-200 text-xs px-2.5 py-0.5 rounded-full` | Status perkara tertunda |
| 18 | **Badge Status Closed** | `bg-slate-100 text-slate-700 border border-slate-200 text-xs px-2.5 py-0.5 rounded-full` | Perkara telah selesai |
| 19 | **Tabel Data (Perkara)** | `w-full text-left text-sm divide-y divide-slate-100` | Header bg-slate-50 uppercase tracking-wider |
| 20 | **Table Row Hover** | `hover:bg-slate-50 transition-colors duration-150` | Smooth row highlighting |
| 21 | **Statistik Card Dashboard** | `bg-white p-6 rounded-2xl border border-slate-100 shadow-sm` | Phosphor duotone icon, counter besar, subtext status |
| 22 | **Welcome Banner** | `bg-gradient-to-r from-amber-600 to-amber-700 rounded-2xl text-white shadow-xl` | Scales of Justice watermark opacity-15 |
| 23 | **Timeline Item Perkara** | `relative pl-6 before:absolute before:left-2 before:w-0.5 before:bg-slate-100` | Red/green dot indicator, Clock icon |
| 24 | **Checkbox Toggle Tugas** | `text-slate-400 hover:text-emerald-600` | Phosphor CheckCircle (fill) vs Circle (regular) |
| 25 | **Floating Action Button (+)**| `bg-amber-600 hover:bg-amber-500 text-slate-950 w-14 h-14 rounded-full shadow-xl` | Fixed bottom corner, Phosphor Plus bold icon |
| 26 | **Bottom Navigation Mobile**| `md:hidden fixed bottom-0 left-0 right-0 bg-slate-950/98 backdrop-blur-md border-t` | 6 quick items with Phosphor regular icons |
| 27 | **Section Divider Heading** | `w-16 h-1 bg-gradient-to-r from-amber-600 to-amber-400 mx-auto rounded-full` | Aksen emas di bawah judul bagian |
| 28 | **Eyebrow Label Pill** | `inline-block px-3.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30` | Max 1 per section, teks kapital emas |
| 29 | **Social Icon Button** | `w-10 h-10 rounded-xl bg-slate-900 border border-slate-800 hover:bg-amber-500` | Phosphor FacebookLogo, InstagramLogo, TiktokLogo fill |
| 30 | **Logo Organisasi** | `h-10 w-10 md:h-20 md:w-20 rounded-full object-cover` | **AS-IS tanpa border/shadow buatan** |
| 31 | **Alert Error Box** | `p-3 bg-red-50 text-red-600 border border-red-200 text-xs rounded-xl flex items-center` | Indikasi kesalahan login/input dengan WarningCircle |
| 32 | **Empty State Placeholder** | `py-14 text-center text-slate-400 border border-dashed border-slate-200 rounded-2xl` | Teks bersih tanpa simbol kasar |

---

## 3. Responsive Breakpoint Tokens (Android 3M + Laptop 1366)

Aplikasi dirancang dengan strategi **Laptop-First (1366×768)** dan adaptasi penuh pada **Android 3M**:

| Breakpoint Token | Lebar Layar | Perangkat Target | Perilaku Desain |
|---|---|---|---|
| `--bp-sm-compact` | `360px` | Android Compact (Galaxy A, Redmi) | Bottom navigation aktif, grid 1 kolom, font judul mengecil (28px). |
| `--bp-sm-standard`| `393px` | Android Standard (Pixel, iPhone standard) | Padding 16px, tombol sentuh minimal 44px (touch target aman). |
| `--bp-sm-large`   | `412px` | Android Large (Galaxy Note, Pro Max) | Grid artikel 1 kolom lebar, thumbnail 100% full width. |
| `--bp-md`         | `768px` | Tablet / iPad Portrait | Bottom navigation beralih ke header navbar, grid 2 kolom. |
| **`--bp-laptop`** | **`1366px`** | **Laptop Primer (Target Utama)** | **Sidebar admin fixed (w-72), container max 1200px, grid 3 kolom artikel.** |
| `--bp-desktop`    | `1440px` | Monitor Desktop Standar | Margin seimbang, navigasi luas, tata letak data leluasa. |
| `--bp-wide`       | `1920px` | Ultra-wide Desktop | Container terpusat maksimal 1280px agar baris teks tidak terlalu panjang. |

---

## 4. Section Rhythm & Anti-Slop Enforcement

1. **Rhythm Pattern:** Dark Hero (`A`) &rarr; Slate Stats Bar (`B`) &rarr; Light Services (`C`) &rarr; Deep Slate Team Marquee (`D`) &rarr; Pure White Legalitas (`C`) &rarr; Soft Slate Articles (`E`) &rarr; Pure White Gallery (`C`) &rarr; Deep Slate Visi Misi (`D`) &rarr; Amber Gold CTA (`F`) &rarr; Dark Slate Footer (`A`). Kontras selang-seling mencegah kebosanan visual.
2. **Logo Cleanliness:** Logo resmi LBH ditampilkan alami (*as-is*) tanpa penambahan border tebal atau bayangan berlebihan.
3. **No Inter Monoculture:** Judul menggunakan *Playfair Display* dengan sentuhan serif elegan, sedangkan teks pendukung memakai *Plus Jakarta Sans*.
4. **Single Icon Family Rule:** Seluruh ikon di halaman publik maupun dashboard menggunakan `@phosphor-icons/react` secara konsisten tanpa icon library lain atau simbol emoji mentah.

