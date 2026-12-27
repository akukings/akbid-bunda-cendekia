---
name: "Akademi Kebidanan Bunda Cendekia"
description: "Sistem desain bersih, hangat, dan profesional untuk portal web dan panel admin Akademi Kebidanan Bunda Cendekia."
---

## Overview

Sistem desain ini dirancang untuk **Akademi Kebidanan Bunda Cendekia**, sebuah institusi pendidikan tinggi kebidanan yang mengedepankan ketulusan pelayanan, ketelitian akademik, dan kehangatan komunitas. Gaya visualnya memadukan **kesederhanaan editorial** dengan **kejelasan fungsional institusional**—ruang napas yang lega, hierarki tipografi yang tegas, serta palet warna yang menenangkan namun berwibawa.

Target audiens mencakup calon mahasiswa dan orang tua, dosen dan sivitas akademika, mitra masyarakat (puskesmas, posyandu, desa binaan), serta administrator kampus. Antarmuka harus terasa ramah, mudah dipindai, terpercaya, dan bebas dari hiasan yang berlebihan.

## Colors

Palet warna berakar pada identitas **Teal Tua (`#0F5C5A`)** sebagai simbol profesionalisme kesehatan dan ketenangan, dipadukan dengan **Aksen Mawar (`#8E2F47`)** yang melambangkan kepedulian, kehangatan ibu dan anak, serta dedikasi pengabdian. Latar belakang menggunakan **Putih Hangat (`#FBF9F8`)** agar halaman terasa ringan, bersih, dan nyaman dibaca dalam waktu lama.

- **Primary / Teal Tua (`#0F5C5A`):** Warna utama untuk navigasi aktif, tombol aksi utama, dan penekanan identitas institusi.
- **Secondary / Aksen Mawar (`#8E2F47`):** Digunakan secara terukur untuk lencana program unggulan, sorotan pengumuman penting, dan aksen visual.
- **Surface (`#FBF9F8`) & Tonal Containers:** Menciptakan kedalaman lembut tanpa garis batas yang keras; kartu konten menggunakan `#FFFFFF` di atas latar `#FBF9F8`.
- **Status Colors:** Warna hijau, amber, dan merah hanya digunakan untuk status kegiatan pengabdian (*Berlangsung*, *Terjadwal*, *Selesai*, *Draf*) dan umpan balik formulir.

```yaml
colors:
  teal-tua: "#0F5C5A"
  on-teal-tua: "#FFFFFF"
  aksen-mawar: "#8E2F47"
  on-aksen-mawar: "#FFFFFF"
  latar-hangat: "#FBF9F8"
  primary: "#0F5C5A"
  on-primary: "#FFFFFF"
  primary-container: "#D8EFEA"
  on-primary-container: "#00201F"
  secondary: "#8E2F47"
  on-secondary: "#FFFFFF"
  secondary-container: "#FFECEE"
  on-secondary-container: "#3F0015"
  surface: "#FBF9F8"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F6F3F1"
  surface-container: "#EFECE9"
  surface-container-high: "#E9E5E2"
  on-surface: "#1B1C1B"
  on-surface-variant: "#464746"
  outline: "#777776"
  outline-variant: "#DFDBD8"
  success: "#1E7A56"
  on-success: "#FFFFFF"
  success-container: "#DDF5E8"
  on-success-container: "#002113"
  warning: "#9B4500"
  on-warning: "#FFFFFF"
  warning-container: "#FFEDE5"
  on-warning-container: "#331200"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFEDEA"
  on-error-container: "#410002"
```

## Typography

Seluruh antarmuka menggunakan **Plus Jakarta Sans** sebagai keluarga huruf utama untuk judul maupun teks isi, memberikan karakter modern, humanis, dan sangat jelas terbaca pada layar desktop maupun ponsel. **JetBrains Mono** digunakan khusus untuk kode kegiatan, NIP/NIM, dan angka tabular pada tabel admin.

Setiap level judul di atas `32px` memiliki pasangan `-mobile` agar proporsional di layar `360px`–`390px`.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.4px
  display-md-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: -0.1px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
  mono-sm:
    fontFamily: "JetBrains Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak portal publik menggunakan **Fixed-Max-Width Grid** (`max-w-[1240px]` terpusat di dalam viewport desktop `1366px`) dengan 12 kolom dan celah `24px` (`gutter-lg`), sedangkan pada layar mobile (`360px`–`390px`) menyusut menjadi **Fluid Grid** 1 kolom dengan margin tepi `16px` (`gutter-md`). Panel admin menggunakan tata letak sidebar tetap `260px` di kiri pada desktop dan laci/header ringkas pada mobile.

Skala spasi mengikuti kelipatan `4px` dan `8px` agar ritme antarbagian dan kepadatan komponen tetap konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-mobile: 40px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Hierarki visual mengutamakan **lapisan tonal** (`#FBF9F8` sebagai dasar, `#FFFFFF` untuk kartu utama, `#F6F3F1` untuk blok sekunder) dipadukan dengan **garis tepi halus ber-kontras rendah** (`outline-variant: #DFDBD8`). Bayangan hanya digunakan secara sangat lembut pada elemen mengambang atau kartu sorotan (`0 8px 24px -6px rgba(15, 92, 90, 0.08)`), tanpa efek blur kaca atau bayangan berat.

## Shapes

Bahasa bentuk menggunakan sudut membulat yang hangat namun rapi: `8px` untuk tombol dan input formulir, `12px` untuk kartu konten dan tabel admin, serta `16px` untuk panel hero atau blok sorotan utama. Lencana status menggunakan sudut penuh (`9999px`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat halus, cepat, dan tidak mengganggu fokus membaca. Perubahan status tombol dan tautan berlangsung dalam `120ms`, sedangkan kemunculan panel atau menu mobile berlangsung dalam `220ms` dengan perlambatan alami. Animasi hanya memengaruhi `opacity`, `transform`, dan warna.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara:** Hangat, formal-ramah, informatif, dan terpercaya. Menghindari bahasa pemasaran yang bombastis.
- **Kapitalisasi:** *Sentence case* untuk paragraf dan deskripsi; *Title Case* untuk nama lembaga, program studi, dan judul bagian utama.
- **Terminologi konsisten:** Gunakan istilah "Pengabdian Masyarakat" (bukan "PKM" tanpa penjelasan), "Program Studi D-III Kebidanan", "Direktur Akademi", dan "Mahasiswa".
- **Label tombol:** Gunakan kata kerja spesifik (*"Lihat Semua Pengabdian"*, *"Simpan Kegiatan"*, *"Masuk ke Panel Admin"*).
- **Format angka & tanggal:** Gunakan format tanggal Indonesia baku (*"18 Oktober 2026"*) dan pemisah ribuan titik (*"1.240"*).

## Components

Implementasi komponen kanonis tersimpan sebagai file HTML terpisah di folder `design/components/`, masing-masing dilengkapi penanda komentar `<!-- COMPONENT: name -->` dan kelas Tailwind sesuai `design/tailwind.config.js`:

- **Badge** → `components/badge.html` — `badge-success` (*Berlangsung*), `badge-warning` (*Terjadwal*), `badge-status` (*Selesai*), `badge-accent` (*Pengumuman Penting*), `badge-numeric`
- **Button** → `components/button.html` — `button-primary`, `button-secondary`, `button-accent`, `button-destructive`, `button-primary-disabled`, `button-icon`, `button-with-icon`
- **Card** → `components/card.html` — `card-elevated`, `card-action`, `card-interactive`
- **Input Field** → `components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `components/table.html` — `table-standard`, `table-interactive`

## Layar yang Diekspor (`design/screens/`)

Proyek Stitch **Portal Akbid** (`6809611071408102765`) berisi 26 layar aktif (13 pasangan Desktop `1366px` & Mobile `390px`). Setiap folder menyimpan file `.html` asli dan tangkapan layar `.webp`.

| Layar | Desktop (`1366px`) | Mobile (`390px`) |
|---|---|---|
| Beranda | `screens/beranda-desktop/BerandaDesktop.{html,webp}` | `screens/beranda-mobile/BerandaMobile.{html,webp}` |
| Berita & Pengumuman | `screens/berita-info-desktop/BeritaInfoDesktop.{html,webp}` | `screens/berita-info-mobile/BeritaInfoMobile.{html,webp}` |
| Program Studi | `screens/program-studi-desktop/ProgramStudiDesktop.{html,webp}` | `screens/program-studi-mobile/ProgramStudiMobile.{html,webp}` |
| Fasilitas Kampus | `screens/fasilitas-desktop/FasilitasDesktop.{html,webp}` | `screens/fasilitas-mobile/FasilitasMobile.{html,webp}` |
| Daftar Pengabdian | `screens/daftar-pengabdian-desktop/DaftarPengabdianDesktop.{html,webp}` | `screens/daftar-pengabdian-mobile/DaftarPengabdianMobile.{html,webp}` |
| Detail Pengabdian | `screens/detail-pengabdian-desktop/DetailPengabdianDesktop.{html,webp}` | `screens/detail-pengabdian-mobile/DetailPengabdianMobile.{html,webp}` |
| Login Admin | `screens/login-desktop/LoginDesktop.{html,webp}` | `screens/login-mobile/LoginMobile.{html,webp}` |
| Admin: Dashboard | `screens/admin-dashboard-desktop/AdminDashboardDesktop.{html,webp}` | `screens/admin-dashboard-mobile/AdminDashboardMobile.{html,webp}` |
| Admin: Tabel Pengabdian | `screens/admin-tabel-pengabdian-desktop/AdminTabelPengabdianDesktop.{html,webp}` | `screens/admin-tabel-pengabdian-mobile/AdminTabelPengabdianMobile.{html,webp}` |
| Admin: Tambah Kegiatan | `screens/admin-tambah-kegiatan-desktop/AdminTambahKegiatanDesktop.{html,webp}` | `screens/admin-tambah-kegiatan-mobile/AdminTambahKegiatanMobile.{html,webp}` |
| Admin: Berita & Info | `screens/admin-berita-info-desktop/AdminBeritaInfoDesktop.{html,webp}` | `screens/admin-berita-info-mobile/AdminBeritaInfoMobile.{html,webp}` |
| Admin: Program Studi | `screens/admin-program-studi-desktop/AdminProgramStudiDesktop.{html,webp}` | `screens/admin-program-studi-mobile/AdminProgramStudiMobile.{html,webp}` |
| Admin: Fasilitas | `screens/admin-fasilitas-desktop/AdminFasilitasDesktop.{html,webp}` | `screens/admin-fasilitas-mobile/AdminFasilitasMobile.{html,webp}` |

### Aset Gambar (`design/images/`)

- `images/hero_kampus_kebidanan.jpg`
- `images/direktur_potret.jpg`
- `images/fasilitas_lab_kebidanan.jpg`
- `images/pengabdian_posyandu.jpg`

### Catatan Penyelarasan dengan PRD

- **Lebar mobile:** Mockup Stitch berukuran `390px`; saat implementasi Blade, layout harus tetap rapi tanpa overflow pada `360px` sesuai `docs/PRD.md`.
- **Status pengabdian:** PRD menggunakan nilai database `upcoming` dan `done` (tampilan bisa memakai `badge-warning` untuk *Akan Datang* dan `badge-status` untuk *Selesai*).
- **Layar yang belum ada di Stitch:** Detail Berita, Detail Pengumuman, Visi-Misi (bisa menjadi bagian profil di halaman terkait), CRUD Pengguna, dan Ubah Profil Kampus — saat dibangun di Laravel, gunakan komponen dan pola layar yang sama dari tabel/form/detail di atas.
- **File duplikat tidak aktif:** Salinan lama `LoginDesktop-copy-*.html` dan `LoginMobile-copy-*.html` di proyek Stitch tidak dipasang di canvas dan sengaja tidak ikut diekspor.
