# PRD: Portal Akademi Kebidanan Bunda Cendekia (Soal Proyek Nomor 12)

UAS Praktik Web (Sistem Informasi Kota Cerdas, Semester 3).
Penyusun: King Sulaiman (C050425026).
Nama institusi adalah contoh (fiktif).

## 1. Latar belakang & tujuan
### Latar belakang
Calon mahasiswa, mahasiswa, dan masyarakat membutuhkan satu sumber informasi resmi tentang kampus. Informasi yang tersebar di pesan singkat atau papan pengumuman mudah terlewat dan sulit dicari kembali. Sebagai akademi kebidanan, kampus juga menjalankan pengabdian masyarakat, misalnya penyuluhan gizi ibu hamil dan pendampingan posyandu. Kegiatan tersebut perlu didokumentasikan agar dapat dilihat publik.

### Tujuan
- Menyediakan portal informasi kampus yang dapat diakses lewat HP dan laptop
- Mempublikasikan kegiatan pengabdian masyarakat (modul khusus)
- Memudahkan admin dan editor mengelola konten tanpa mengubah kode

## 2. Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase, Supabase Storage, Vercel.

## 3. Fitur publik
- Beranda: hero, sambutan, berita terbaru, pengumuman, kegiatan pengabdian, footer
- Berita: daftar berpaginasi dan detail (slug)
- Pengumuman: daftar berpaginasi dan detail (slug)
- Visi-misi, program studi, fasilitas
- Pengabdian masyarakat: daftar berpaginasi, pencarian judul/lokasi, filter status, detail (slug)

## 4. Fitur admin
- Login dan logout
- Dashboard jumlah data
- CRUD berita, pengumuman, pengabdian, program studi, fasilitas
- Ubah profil kampus (sambutan, visi, misi)
- CRUD pengguna

## 5. Hak akses
| Modul | Admin | Editor | Publik (tanpa login) |
|---|---|---|---|
| Berita, pengumuman, pengabdian | Kelola | Kelola | Lihat saja |
| Program studi, fasilitas, profil kampus | Kelola | Tidak (403) | Lihat saja |
| Pengguna | Kelola | Tidak (403) | Tidak |
| Dashboard | Ya | Ya | Tidak |

Publik yang membuka halaman admin dialihkan ke halaman login.

## 6. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| news | title, slug (unik), body, image, published_at, user_id |
| announcements | title, slug (unik), body, published_at |
| community_services | title, slug (unik), activity_date, location, partner, person_in_charge, status (upcoming/done), description, image |
| study_programs | name, slug (unik), level, description |
| facilities | name, description, image |
| campus_profiles | greeting, director_name, vision, mission, address, phone, email |

## 7. Aturan
- Validasi di server untuk semua form
- Gambar JPG/PNG/WebP, maksimal 2 MB
- Slug unik otomatis dari judul
- Paginasi: 6 data per halaman publik, 10 per halaman admin
- Tidak ada registrasi publik

## 8. Kriteria selesai
- Semua fitur di atas berjalan lokal dan di Vercel
- Editor mendapat 403 pada manajemen pengguna
- Minimal 5 feature test lulus
- Rapi pada lebar 360 px dan 1366 px
- Data API Supabase nonaktif, gambar tersimpan di Storage