# Prompt backend (OpenCode), tugas 9. Kirim satu tahap per prompt.

## Tahap 1: database
Berdasarkan docs/PRD.md, buat migration, model, factory, dan seeder untuk semua tabel, termasuk community_services. Seeder membuat akun admin dan editor; password dibaca dari env SEED_PASSWORD. Ganti data contoh di halaman publik dengan data database. Jelaskan relasinya.

## Tahap 2: login dan role
Buat login dan logout sendiri dengan Blade (tanpa registrasi), batasi percobaan login, dan middleware role. Editor hanya berita, pengumuman, dan pengabdian; lainnya 403. Jelaskan cara kerja middleware.

## Tahap 3: CRUD modul khusus
Buat CRUD admin community_services: Form Request, slug unik, unggah gambar ke disk env UPLOAD_DISK, hapus gambar lama, paginasi 10, pesan sukses dan error.

## Tahap 4: CRUD lain
Buat CRUD berita, pengumuman, program studi, fasilitas, profil kampus, dan pengguna dengan pola yang sama serta hak akses sesuai PRD.

## Tahap 5: test
Buat feature test: (1) beranda dapat dibuka, (2) tamu dialihkan dari admin ke login, (3) editor mendapat 403 pada manajemen pengguna, (4) admin dapat menambah kegiatan pengabdian, (5) validasi menolak form kosong, (6) dua judul sama menghasilkan slug berbeda. Pakai database terpisah untuk test (SQLite in-memory di phpunit.xml). Jalankan php artisan test dan perbaiki yang gagal.
