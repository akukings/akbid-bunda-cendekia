# AGENTS.md: Portal Akademi Kebidanan Bunda Cendekia

Sebelum membuat atau mengubah kode, baca `docs/PRD.md` sebagai acuan utama.

## Stack proyek
- Laravel 13 dengan Blade, Tailwind CSS (via Vite), dan Alpine.js.
- Database lokal MySQL, versi online PostgreSQL di Supabase.
- Hosting di Vercel, unggahan gambar di Supabase Storage.

## Cara bekerja
- Satu tahap untuk satu permintaan. Sampaikan rencana dulu, baru ubah file.
- Tampilan mengacu pada hasil ekspor Stitch di folder `design/`.
- Struktur data dibuat dengan migration, seeder, dan model Eloquent.
- Setiap form divalidasi di server memakai Form Request.
- Role admin dan editor dibatasi dengan middleware sesuai tabel hak akses di PRD.
- Navbar, footer, dan kartu dibuat sebagai komponen Blade agar bisa dipakai ulang.
- Konten publik memakai slug unik dan paginasi.
- Modul khusus Kegiatan Pengabdian Masyarakat harus ada di halaman publik dan CRUD admin.
- Teks antarmuka berbahasa Indonesia, nama variabel dan tabel berbahasa Inggris.
- Query harus jalan di MySQL maupun PostgreSQL.
- Jalankan `php artisan test` setiap selesai mengubah backend.
- Setelah selesai, jelaskan file yang diubah beserta alasannya.

## Hal yang dilarang
- Memasukkan API key, password, atau isi `.env` ke file yang ikut Git.
- Menjalankan `migrate:fresh`, `db:wipe`, atau menghapus file tanpa persetujuan saya.
- Memasang package baru tanpa menjelaskan kegunaannya.
- Memakai React, Vue, atau Livewire.