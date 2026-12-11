# KP_TEMA1 — Tema 02 Modern Oceanic Sans (WordPress Theme)

Tema WordPress resmi **SMA Negeri 1 Namakota** berbasis desain **02 · Modern Oceanic Sans** (`Figtree` + `Plus Jakarta Sans`) dengan palet biru-putih institusional dan aksen amber gold, dilengkapi **27 halaman internal** responsif untuk **Desktop (1440px)** dan **Mobile (390px)**.

## Sistem Desain
- **Tipografi:** `Figtree` (Display, Heading, CTA, Stat, Badge) & `Plus Jakarta Sans` (Body, Navigasi, Tabel, Form)
- **Palet Warna:**
  - Ground: `#f8fafc` · Surface: `#ecf3f9` · Tint: `#e3f0fa`
  - Dark Oceanic Band / Inner Hero / Footer: `#071b2e` · Elevated Dark: `#102c47`
  - Brand Primary: `#05588e` · Hover: `#03416a`
  - Brand Accent (Amber Gold): `#d9910b`

## Arsitektur Navigasi & 27 Halaman
Seluruh halaman otomatis terdaftar pada WordPress melalui `sman1_namakota_create_pages()` di `functions.php`:

- **Beranda (`front-page.php`):** Hero Canvas + Akses Cepat Portal, Sambutan Kepala Sekolah & Bento Statistik, Dark Band Video Profil & Prestasi, Agenda & Kalender Juli 2026 interaktif, Sorotan Berita/Fasilitas/Ekskul, Direktori Staf & Testimoni.
- **Profil Kami (`7` Halaman):** `/profil`, `/identitas`, `/visi-misi`, `/sejarah`, `/struktur`, `/staf-pengajar`, `/staf-tendik`.
- **Unit Kerja (`6` Halaman):** `/kurikulum`, `/kesiswaan`, `/humas`, `/sarpras`, `/walikelas`, `/bk`.
- **Menu Top-Level Mandiri:** `/agenda`, `/fasilitas` (drill-down ke `/fasilitas-detail/?f=<slug>` — halaman detail tidak ditampilkan di navbar/sub-nav/footer), `/prestasi`, `/alumni`, `/ppdb`.
- **Lainnya (`7` Halaman Terpadu):** `/berita` (drill-down ke `/berita-detail/?b=<slug>`), `/ekskul`, `/galeri` (Cinema Exhibition + Lightbox), `/dokumen`, `/kelulusan` (Verifikasi NISN interaktif), `/masukan-saran`, `/kontak`.
- **Template Pendukung:** `index.php`, `single.php`, `search.php`, `404.php`.

## Cara Instalasi di WordPress
1. Salin atau clone repositori ini ke folder `wp-content/themes/KP_TEMA1`:
   ```bash
   git clone https://github.com/FiikaChuu/KP_TEMA1.git wp-content/themes/KP_TEMA1
   ```
2. Masuk ke **WP Admin → Appearance → Themes**, lalu aktifkan **KP TEMA 1 - Modern Oceanic Sans**.
3. Pastikan **Settings → Reading** diatur ke *Your latest posts* atau *Static front page* (tema otomatis menggunakan `front-page.php`), dan **Settings → Permalinks** diatur ke **Post name (`/%postname%/`)**.
4. Seluruh 27 halaman internal dibuat otomatis beserta template masing-masing.
