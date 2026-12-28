# Prompt perbaikan (OpenCode)

## Tahap 1: ikon
Berdasarkan docs/PRD.md, perbaiki ikon yang tampil sebagai teks, khususnya pada icon button. Periksa pemuatan library/font ikon dan nama kelas ikonnya, lalu cek semua halaman publik dan admin. Jelaskan penyebabnya.

## Tahap 2: desain halaman admin
Terapkan gaya yang sama ke seluruh halaman admin sesuai desain acuan design/screen. Samakan layout, sidebar, header, tabel, form, dan tombol, gunakan komponen Blade bersama. Jangan ubah logika yang sudah berjalan.

## Tahap 3: kelola profil kampus
Buat seluruh konten beranda yang berasal dari profil kampus bisa diedit lewat panel admin, termasuk gambar, judul, dan teks di bawah teks sambutan. Tambahkan migration, form, validasi, dan unggah gambar ke disk env UPLOAD_DISK. Ganti teks dan gambar statis di beranda dengan data database.

## Tahap 4: perubahan tidak muncul
Cari tahu mengapa perubahan pada file halaman tidak muncul saat halaman dibuka. Periksa cache view, route, dan config, proses Vite atau hasil build, serta apakah route memakai file view yang diedit. Perbaiki dan jelaskan penyebabnya.

## Tahap 5: detail berita dan pengumuman, serta CRUD
Di beranda, buat berita dan pengumuman bisa diklik untuk membuka isi lengkapnya. Di admin bagian berita dan info, perbaiki CRUD agar lebih baik, termasuk tombol hapus foto pada berita. File foto lama ikut dihapus dari storage.

## Tahap 6: author dan foto pengumuman
Ganti author default "Sekretariat" dengan nama pengguna yang menambah atau terakhir mengedit, terutama pada pengumuman, di admin berita dan info. Tampilkan author tersebut di halaman publik. Tambahkan unggah dan hapus foto pada pengumuman.

## Tahap 7: ukuran gambar
Di admin, tampilkan gambar seukuran thumbnail pada umumnya dengan rasio yang konsisten. Di halaman publik berita, pertahankan ukuran gambar yang sudah disesuaikan. Jika berita tidak punya gambar, perpanjang cuplikan isi artikel sampai memenuhi card agar bagian bawahnya tidak kosong. Pada halaman detail, tampilkan gambar sesuai ukuran yang sudah disesuaikan di admin. Berita di beranda tampil seperti di halaman berita, dengan ukuran mengikuti layout beranda.

## Tahap 8: status, hapus foto, dan ikon pengabdian
Pada admin halaman pengabdian (community-services), tambahkan pilihan status "Berlangsung" di samping status yang sudah ada (migration bila perlu, validasi, form, daftar, dan halaman publik). Tambahkan tombol hapus foto pada form tambah dan edit kegiatan, dan hapus juga file lamanya dari storage. Samakan ikon "lihat di portal publik" dengan yang ada di admin berita dan info.

## Tahap 9: peta lokasi kegiatan
Pada input lokasi kegiatan, tambahkan peta yang bisa ditandai menggunakan Leaflet dan OpenStreetMap. Saat titik dipilih, tampilkan detail alamatnya (jalan, patokan, desa/kelurahan, kecamatan, kabupaten, provinsi). Simpan latitude, longitude, dan alamat ke database. Sediakan isian patokan manual jika data peta tidak lengkap. Pastikan penanda muncul kembali saat edit.

## Tahap 10: input dan tampilan foto
Khusus untuk foto, samakan input foto pengabdian dengan admin berita dan info (pratinjau, ukuran thumbnail, validasi, ganti, dan hapus). Di halaman publik, samakan tampilan foto pada daftar dan detail pengabdian dengan halaman berita dan detail berita.

## Tahap 11: alamat di halaman publik
Di detail pengabdian, tampilkan alamat sesuai koordinat yang disimpan. Saat alamat diklik, buka Google Maps di tab baru. 

## Tahap 12: hero section
Buat hero section beranda bisa diedit di admin bagian profil kampus, dengan posisi form di atas bagian sambutan direktur. Sediakan input gambar, judul, teks pendukung, dan tombol bila ada di desain saat ini. Jangan ubah tampilan hero, hanya sumber datanya.

## Tahap 13: input tanggal
Pada semua input tanggal di admin, buat tanggal yang sudah lewat tidak bisa dipilih. Terapkan atribut min di form dan validasi after_or_equal:today di Form Request, dengan timezone Asia/Makassar. Saat edit, tanggal lama yang tidak diubah tetap boleh disimpan. Periksa semua form dan sebutkan input yang diubah.

## Tahap 14: format rincian
Di halaman publik, format tulisan "- rincian" hanya ditampilkan sebagai daftar di bagian rincian. Sembunyikan format tersebut dari paragraf dan cuplikan. 

## Tahap 15: lihat kata sandi
Pada form tambah pengguna di admin, tambahkan tombol tampilkan dan sembunyikan kata sandi seperti di halaman login.

## Tahap 16: lupa kata sandi
Fungsikan fitur lupa kata sandi di halaman login: kirim tautan reset ke email pengguna, lalu sediakan halaman untuk membuat kata sandi baru. Gunakan password broker bawaan Laravel, token kedaluwarsa, pembatasan percobaan, dan pesan yang tidak mengungkap apakah email terdaftar. Konfigurasi SMTP dibaca dari env MAIL_*.

## Tahap 17: tombol bagikan di mobile
Hanya pada tampilan mobile halaman publik detail berita, pengumuman, dan pengabdian, pindahkan tombol bagikan informasi ke bawah isi artikel. Jangan ubah tampilan desktop.

## Tahap 18: tombol tambah kegiatan di mobile
Hanya pada tampilan mobile admin, pindahkan tombol tambah kegiatan dari halaman dashboard ke halaman pengabdian. Jangan ubah tampilan desktop.

## Tahap 19: nomor kontak pengabdian
Tambahkan input nomor kontak pada form pengabdian (migration, validasi, create, dan edit). Tampilkan di bagian informasi pelaksanaan. Saat diklik, buka WhatsApp (wa.me) ke nomor tersebut dengan pesan otomatis: "Halo, saya ingin bertanya tentang kegiatan [judul kegiatan].".

## Tahap 20: notifikasi pop up
Ubah semua notifikasi flash (sukses, hapus, error) dan notifikasi lain di project menjadi pop up di tengah layar. Buat satu komponen Blade bersama yang bisa ditutup dan rapi di mobile maupun desktop.