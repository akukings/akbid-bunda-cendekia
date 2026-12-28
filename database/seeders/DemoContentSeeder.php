<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\CampusProfile;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\StudyProgramCourse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'lppm@bundacendekia.ac.id'],
            [
                'name' => 'Admin LPPM',
                'password' => Hash::make('BundaCendekia2026!'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'akademik@bundacendekia.ac.id'],
            [
                'name' => 'Editor Akademik',
                'password' => Hash::make('BundaCendekia2026!'),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ],
        );

        CampusProfile::query()->updateOrCreate(
            ['id' => 1],
            [
                'greeting_label' => 'Sambutan Direktur Akademi',
                'greeting_title' => 'Mendidik dengan Ilmu, Melayani dengan Ketulusan Hati',
                'greeting' => 'Selamat datang di portal resmi Akademi Kebidanan Bunda Cendekia. Kami percaya bahwa bidan bukan sekadar tenaga kesehatan, melainkan pendamping pertama kehidupan yang memadukan ketajaman klinis dengan empati mendalam kepada ibu, bayi, dan keluarga.',
                'greeting_extra' => 'Melalui kurikulum terpadu dan program pengabdian masyarakat berkelanjutan di desa binaan, mahasiswa dibekali pengalaman lapangan yang matang sejak semester awal.',
                'director_name' => 'Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb.',
                'director_role' => 'Direktur Akademi Kebidanan Bunda Cendekia',
                'vision' => 'Menjadi Akademi Kebidanan Unggul dalam Asuhan Kebidanan Komunitas pada Tahun 2030.',
                'vision_summary' => 'Menghasilkan lulusan bidan vokasi yang terampil secara klinis, berempati tinggi, dan aktif berkontribusi dalam penurunan angka kematian ibu dan bayi.',
                'mission' => implode("\n", [
                    'Menyelenggarakan pendidikan vokasi D-III Kebidanan yang adaptif terhadap perkembangan teknologi pelayanan kesehatan maternal.',
                    'Melaksanakan penelitian terapan di bidang kesehatan ibu, anak, dan keluarga berencana.',
                    'Mengembangkan program pengabdian masyarakat berkelanjutan di posyandu, puskesmas, dan desa binaan.',
                    'Membangun jejaring kemitraan dengan rumah sakit dan klinik kebidanan terakreditasi.',
                ]),
                'mission_title' => 'Empat Pilar Penyelenggaraan Pendidikan',
                'address' => 'Jl. Pendidikan Kesehatan No. 45, Sleman, Daerah Istimewa Yogyakarta 55281',
                'phone' => '(0274) 558-2190',
                'email' => 'info@bundacendekia.ac.id',
                'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
            ],
        );

        $program = StudyProgram::query()->updateOrCreate(
            ['slug' => 'd-iii-kebidanan'],
            [
                'name' => 'Program Studi D-III Kebidanan',
                'level' => 'Diploma Tiga',
                'accreditation' => 'Baik Sekali (SK No. 0412/LAM-PTKes/Akr/Dip/VIII/2025)',
                'head_name' => 'Bdn. Ratna Dewi Puspitasari, S.ST., M.Keb.',
                'study_load' => '110 SKS • 6 Semester (3 Tahun)',
                'student_count' => 248,
                'description' => 'Ditempuh dalam 6 semester (112 SKS) dengan proporsi 60% praktik laboratorium dan klinik serta 40% pendalaman teori. Lulusan menyandang gelar Ahli Madya Kebidanan (A.Md.Keb.) dan siap mengikuti Uji Kompetensi Nasional.',
                'program_label' => 'Program Unggulan',
                'head_label' => 'Ketua Program Studi',
                'courses_title' => 'Mata Kuliah Inti',
                'stat_1_value' => '6 Sem',
                'stat_1_label' => 'Masa Studi Efektif',
                'stat_2_value' => '60%',
                'stat_2_label' => 'Porsi Praktik Klinik',
                'stat_3_value' => '98,4%',
                'stat_3_label' => 'Kelulusan UKOM',
                'stat_4_value' => '24+',
                'stat_4_label' => 'Mitra RS & Puskesmas',
            ],
        );

        $courses = [
            [
                'code' => 'BD-104',
                'name' => 'Asuhan Kebidanan Kehamilan Fisiologis',
                'semester' => 2,
                'credits' => 4,
                'credit_breakdown' => '2T / 2P',
            ],
            [
                'code' => 'BD-201',
                'name' => 'Asuhan Kebidanan Persalinan & Bayi Baru Lahir',
                'semester' => 3,
                'credits' => 5,
                'credit_breakdown' => '2T / 3P',
            ],
            [
                'code' => 'BD-305',
                'name' => 'Asuhan Kebidanan Kegawatdaruratan Maternal Neonatal',
                'semester' => 5,
                'credits' => 4,
                'credit_breakdown' => '1T / 3P',
            ],
        ];

        foreach ($courses as $course) {
            StudyProgramCourse::query()->updateOrCreate(
                ['study_program_id' => $program->id, 'code' => $course['code']],
                $course,
            );
        }

        $facilities = [
            [
                'name' => 'Laboratorium Asuhan Persalinan',
                'code' => 'LAB-01',
                'status' => 'ready',
                'capacity' => 24,
                'description' => 'Ruang simulasi persalinan, perawatan nifas, dan resusitasi bayi baru lahir berstandar OSCE nasional.',
                'image' => 'images/fasilitas_lab_kebidanan.jpg',
            ],
            [
                'name' => 'Perpustakaan Kebidanan & E-Journal',
                'code' => 'PERPUS-01',
                'status' => 'ready',
                'capacity' => 60,
                'description' => 'Koleksi 4.800+ buku teks kebidanan, akses jurnal kesehatan internasional, serta ruang diskusi tenang.',
                'image' => 'images/hero_kampus_kebidanan.jpg',
            ],
            [
                'name' => 'Klinik Pratama Bunda Cendekia',
                'code' => 'KLINIK-02',
                'status' => 'calibration',
                'capacity' => 15,
                'description' => 'Wahana layanan kesehatan ibu dan anak terpadu bagi masyarakat sekitar sekaligus praktik terawasi mahasiswa.',
                'image' => 'images/pengabdian_posyandu.jpg',
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::query()->updateOrCreate(
                ['name' => $facility['name']],
                $facility,
            );
        }

        $news = [
            [
                'title' => 'Tingkat Kelulusan Uji Kompetensi Bidan Mencapai 98,4%',
                'category' => 'Berita',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-10-14 09:00:00'),
                'body' => 'Sebanyak 62 lulusan angkatan XVII dinyatakan kompeten pada UKOM Nasional periode September 2026. Capaian ini merupakan hasil pendampingan intensif dosen, penggunaan laboratorium berbasis OSCE, dan kemitraan praktik klinik di rumah sakit serta puskesmas jejaring.',
            ],
            [
                'title' => 'Kerja Sama Praktik Klinik dengan RSUD Sleman',
                'category' => 'Berita',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-10-08 08:30:00'),
                'body' => 'Penandatanganan nota kesepahaman untuk memperluas wahana praktik asuhan persalinan dan neonatus mahasiswa. Mahasiswa semester lanjut akan didampingi pembimbing klinik dalam rotasi kamar bersalin, ruang nifas, dan perinatologi.',
            ],
            [
                'title' => 'Mahasiswa D-III Kebidanan Gelar Pemeriksaan Kesehatan Gratis',
                'category' => 'Prestasi',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-09-28 10:00:00'),
                'body' => 'Bekerja sama dengan Puskesmas Depok II, mahasiswa menggelar pemeriksaan tekanan darah, kadar hemoglobin, dan konsultasi gizi bagi warga sekitar kampus.',
            ],
        ];

        foreach ($news as $item) {
            News::query()->updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['user_id' => $admin->id]),
            );
        }

        $announcements = [
            [
                'title' => 'Jadwal Pengisian KRS Semester Ganjil 2026/2027',
                'category' => 'Penting',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-10-20 08:00:00'),
                'body' => 'Pengisian Kartu Rencana Studi dibuka mulai 22 hingga 31 Oktober 2026 melalui portal akademik. Mahasiswa diimbau berkonsultasi dengan dosen pembimbing akademik sebelum memfinalisasi pilihan mata kuliah.',
                'image' => 'images/hero_kampus_kebidanan.jpg',
            ],
            [
                'title' => 'Pendaftaran Beasiswa Yayasan Bunda Cendekia',
                'category' => 'Akademik',
                'status' => 'draft',
                'published_at' => Carbon::parse('2026-10-15 09:00:00'),
                'body' => 'Beasiswa prestasi dan beasiswa bantuan biaya pendidikan dibuka bagi mahasiswa aktif semester III dan V. Berkas pendaftaran diterima di bagian akademik paling lambat 30 Oktober 2026.',
            ],
            [
                'title' => 'Pembekalan Praktik Kebidanan Komunitas',
                'category' => 'Kemahasiswaan',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-10-10 13:00:00'),
                'body' => 'Pembekalan dilaksanakan Sabtu, 24 Oktober 2026 di Aula Kampus. Mahasiswa wajib membawa buku logbook praktik, perlengkapan asuhan, dan surat pengantar dari program studi.',
                'image' => 'images/pengabdian_posyandu.jpg',
            ],
            [
                'title' => 'Jadwal Ujian Tengah Semester Ganjil',
                'category' => 'Akademik',
                'status' => 'published',
                'published_at' => Carbon::parse('2026-10-05 08:00:00'),
                'body' => 'Ujian Tengah Semester berlangsung 3 hingga 14 November 2026. Kartu ujian dapat diunduh setelah administrasi keuangan dan kehadiran memenuhi syarat.',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['user_id' => $admin->id]),
            );
        }

        $services = $this->communityServices();

        foreach ($services as $service) {
            CommunityService::query()->updateOrCreate(
                ['code' => $service['code']],
                $service,
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function communityServices(): array
    {
        $description = static function (string $intro, string $closing, array $points): string {
            $lines = [$intro, '', $closing, ''];

            foreach ($points as $point) {
                $lines[] = '- '.$point;
            }

            return implode("\n", $lines);
        };

        $image = 'images/pengabdian_posyandu.jpg';

        return [
            [
                'code' => 'PKM-2026-01',
                'title' => 'Pemeriksaan Kesehatan Lanjut Usia & Edukasi Menopause',
                'activity_date' => '2026-09-12',
                'location' => 'Posyandu Mawar, Kelurahan Caturtunggal',
                'partner' => 'Puskesmas Depok III',
                'person_in_charge' => 'Bdn. Nurul Hidayah, M.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Komunitas',
                'image' => $image,
                'description' => $description(
                    'Kegiatan pengabdian ini menyasar perempuan lanjut usia di wilayah binaan Posyandu Mawar untuk meningkatkan kesadaran tentang kesehatan reproduksi dan masa menopause. Tim dosen bersama mahasiswa memberikan pemeriksaan kesehatan dasar serta konseling gizi dan aktivitas fisik.',
                    'Kegiatan dilaksanakan di balai posyandu dengan pendampingan kader setempat.',
                    [
                        'Pemeriksaan tekanan darah, gula darah sewaktu, dan indeks massa tubuh.',
                        'Edukasi perubahan fisiologis menopause serta pencegahan osteoporosis.',
                        'Konseling aktivitas fisik ringan dan pemenuhan kalsium harian.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-02',
                'title' => 'Penyuluhan KB Pasca Persalinan & Kesehatan Ibu Nifas',
                'activity_date' => '2026-09-19',
                'location' => 'Puskesmas Ngemplak',
                'partner' => 'Puskesmas Ngemplak',
                'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Masa nifas merupakan periode krusial bagi kesehatan ibu dan bayi. Melalui penyuluhan ini, tim pengabdian mendampingi ibu menyusui dalam memilih metode kontrasepsi yang aman serta mengenali tanda bahaya masa nifas.',
                    'Peserta memperoleh simulasi perawatan payudara dan konsultasi keluarga berencana.',
                    [
                        'Konseling pilihan kontrasepsi bagi ibu menyusui.',
                        'Edukasi perawatan luka jahitan dan tanda bahaya nifas.',
                        'Praktik perawatan payudara untuk mendukung kelancaran ASI.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-03',
                'title' => 'Pelatihan Pijat Bayi & Konseling ASI Eksklusif',
                'activity_date' => '2026-10-02',
                'location' => 'Puskesmas Depok II',
                'partner' => 'Puskesmas Depok II',
                'person_in_charge' => 'Bdn. Dian Permata, M.Tr.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Bayi & Anak',
                'image' => $image,
                'description' => $description(
                    'Pendampingan teknik menyusui yang benar dan stimulasi tumbuh kembang bayi usia 0–6 bulan bagi ibu muda di wilayah kerja Puskesmas Depok II. Materi disampaikan melalui demonstrasi dan praktik langsung menggunakan manekin bayi.',
                    'Kegiatan juga membuka sesi tanya jawab bersama bidan puskesmas dan alumni program studi.',
                    [
                        'Praktik delapan langkah pijat bayi dan stimulasi tumbuh kembang.',
                        'Konseling posisi dan perlekatan menyusui yang nyaman.',
                        'Pemantauan berat badan serta buku KIA bayi.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-04',
                'title' => 'Edukasi Gizi Ibu Hamil & Pencegahan Stunting di Desa Sukamaju',
                'activity_date' => '2026-11-18',
                'location' => 'Posyandu Melati, Desa Sukamaju',
                'partner' => 'Pemerintah Desa Sukamaju',
                'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Pemenuhan gizi selama masa kehamilan merupakan langkah paling menentukan dalam mencegah stunting sejak 1.000 hari pertama kehidupan. Melalui kegiatan pengabdian masyarakat ini, tim dosen dan mahasiswa Program Studi D-III Kebidanan mendampingi para ibu hamil di Desa Sukamaju untuk menyusun menu pangan lokal tinggi protein dan zat besi.',
                    'Selain sesi penyuluhan interaktif, peserta mendapatkan pemeriksaan tekanan darah, pengukuran lingkar lengan atas (LILA), pemeriksaan kadar hemoglobin, serta konsultasi kebidanan secara langsung.',
                    [
                        'Skrining antropometri, tekanan darah, dan kadar hemoglobin bagi 45 ibu hamil.',
                        'Demonstrasi pengolahan pangan lokal bergizi tinggi dan pemberian paket PMT ibu hamil.',
                        'Pemantauan buku KIA dan jadwal kontrol kehamilan terpadu bersama bidan desa.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-05',
                'title' => 'Kelas Senam Hamil & Persiapan Persalinan',
                'activity_date' => '2026-11-21',
                'location' => 'Klinik Pratama Bunda Cendekia',
                'partner' => 'Klinik Pratama Bunda Cendekia',
                'person_in_charge' => 'Bdn. Lestari Handayani, M.Kes.',
                'status' => 'done',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Kelas senam hamil dirancang untuk membantu ibu hamil menjaga kebugaran, mengurangi keluhan nyeri punggung, dan mempersiapkan fisik menjelang persalinan. Latihan dipandu oleh dosen kebidanan bersama mahasiswa semester lanjut.',
                    'Setiap sesi diakhiri dengan relaksasi pernapasan dan diskusi seputar persiapan persalinan.',
                    [
                        'Latihan pernapasan, postur tubuh, dan manajemen nyeri persalinan.',
                        'Pemeriksaan denyut jantung janin sebelum dan sesudah senam.',
                        'Edukasi tanda persalinan dan rencana persalinan aman.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-06',
                'title' => 'Deteksi Dini Kanker Serviks & Edukasi IVA Test',
                'activity_date' => '2026-10-10',
                'location' => 'Puskesmas Mlati',
                'partner' => 'Puskesmas Mlati',
                'person_in_charge' => 'Bdn. Lestari Handayani, M.Kes.',
                'status' => 'done',
                'category' => 'Kesehatan Reproduksi',
                'image' => $image,
                'description' => $description(
                    'Kanker serviks dapat dicegah melalui deteksi dini dan vaksinasi HPV. Tim pengabdian mengedukasi wanita usia subur mengenai faktor risiko, gejala awal, serta pentingnya pemeriksaan IVA test secara berkala.',
                    'Peserta difasilitasi untuk mengakses layanan skrining di puskesmas setempat.',
                    [
                        'Penyuluhan faktor risiko dan pencegahan kanker serviks.',
                        'Pendampingan pendaftaran pemeriksaan IVA test.',
                        'Konseling kebersihan organ reproduksi dan pola hidup sehat.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-07',
                'title' => 'Penyuluhan Gizi Seimbang Anak Usia Sekolah',
                'activity_date' => '2026-10-17',
                'location' => 'SD Negeri Sleman 1',
                'partner' => 'SD Negeri Sleman 1',
                'person_in_charge' => 'Bdn. Sri Wahyuni, M.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Anak',
                'image' => $image,
                'description' => $description(
                    'Anak usia sekolah membutuhkan asupan gizi seimbang untuk mendukung pertumbuhan dan konsentrasi belajar. Kegiatan ini mengajak siswa mengenali kelompok makanan sehat dan membiasakan sarapan bergizi.',
                    'Edukasi dikemas dengan permainan interaktif dan pemeriksaan status gizi sederhana.',
                    [
                        'Pengukuran tinggi badan dan berat badan siswa kelas IV–VI.',
                        'Permainan mengenal isi piringku dan camilan sehat.',
                        'Edukasi cuci tangan pakai sabun dan kebersihan diri.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-08',
                'title' => 'Pendampingan Kelas Ibu Balita & Pemantauan Tumbuh Kembang',
                'activity_date' => '2026-11-07',
                'location' => 'Posyandu Anggrek, Desa Sinduadi',
                'partner' => 'Puskesmas Mlati',
                'person_in_charge' => 'Bdn. Dian Permata, M.Tr.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Bayi & Anak',
                'image' => $image,
                'description' => $description(
                    'Kelas ibu balita membantu orang tua memahami tahapan tumbuh kembang anak serta cara memberikan stimulasi yang tepat di rumah. Mahasiswa mendampingi penimbangan dan pencatatan pada buku KIA.',
                    'Kegiatan berlangsung hangat dengan diskusi kelompok antarorang tua.',
                    [
                        'Penimbangan berat badan, pengukuran panjang badan, dan lingkar kepala.',
                        'Deteksi dini keterlambatan tumbuh kembang dengan KPSP.',
                        'Edukasi MP-ASI dan stimulasi bermain sesuai usia.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-09',
                'title' => 'Senam Lansia & Pemeriksaan Tekanan Darah',
                'activity_date' => '2026-12-05',
                'location' => 'Balai Dusun Kronggahan',
                'partner' => 'Puskesmas Gamping II',
                'person_in_charge' => 'Bdn. Nurul Hidayah, M.Keb.',
                'status' => 'done',
                'category' => 'Kesehatan Komunitas',
                'image' => $image,
                'description' => $description(
                    'Kegiatan ini bertujuan menjaga kebugaran dan memantau kesehatan lansia di dusun binaan melalui senam bersama serta pemeriksaan tekanan darah rutin. Edukasi tentang hipertensi dan pencegahan jatuh juga disampaikan kepada peserta.',
                    'Kader posyandu lansia dilibatkan sebagai fasilitator agar kegiatan berkelanjutan.',
                    [
                        'Senam lansia ringan selama 30 menit.',
                        'Pemeriksaan tekanan darah dan konsultasi obat rutin.',
                        'Edukasi pencegahan jatuh dan pola makan rendah garam.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-10',
                'title' => 'Skrining Anemia & Kesehatan Reproduksi Remaja',
                'activity_date' => '2027-03-17',
                'location' => 'SMK Kesehatan Sleman',
                'partner' => 'SMK Kesehatan Sleman',
                'person_in_charge' => 'Bdn. Sri Wahyuni, M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Remaja',
                'image' => $image,
                'description' => $description(
                    'Remaja putri merupakan kelompok yang rentan mengalami anemia defisiensi besi. Kegiatan ini menyediakan pemeriksaan kadar hemoglobin gratis serta konseling gizi dan kesehatan reproduksi yang ramah remaja.',
                    'Siswi juga diajak memahami pentingnya konsumsi tablet tambah darah secara teratur.',
                    [
                        'Pemeriksaan kadar hemoglobin gratis bagi siswi.',
                        'Penyuluhan anemia dan konsumsi tablet tambah darah.',
                        'Konseling kesehatan reproduksi remaja bersama bidan.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-11',
                'title' => 'Pelatihan Kader Posyandu Deteksi Dini Risiko Tinggi',
                'activity_date' => '2027-03-10',
                'location' => 'Balai Desa Condongcatur',
                'partner' => 'Pemerintah Desa Condongcatur',
                'person_in_charge' => 'Bdn. Nurul Hidayah, M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Kader posyandu memiliki peran strategis dalam mengenali tanda bahaya kehamilan di tingkat komunitas. Pelatihan ini memperkuat kapasitas kader dalam melakukan skrining awal dan merujuk ibu hamil berisiko tinggi secara tepat waktu.',
                    'Materi disampaikan melalui simulasi kasus dan diskusi kelompok.',
                    [
                        'Pengenalan tanda bahaya kehamilan dan persalinan.',
                        'Latihan penggunaan buku KIA dan kartu skor Poedji Rochjati.',
                        'Simulasi komunikasi rujukan ke puskesmas dan fasilitas kesehatan.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-12',
                'title' => 'Workshop Manajemen Nyeri Persalinan Non-Farmakologi',
                'activity_date' => '2027-02-12',
                'location' => 'Klinik Pratama Bunda Cendekia',
                'partner' => 'Klinik Pratama Bunda Cendekia',
                'person_in_charge' => 'Bdn. Lestari Handayani, M.Kes.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Workshop ini membekali ibu hamil dan pendamping persalinan dengan teknik mengurangi nyeri secara alami, seperti pernapasan terarah, pijat punggung, dan perubahan posisi. Pendekatan non-farmakologi diharapkan meningkatkan kenyamanan ibu selama persalinan.',
                    'Peserta akan mempraktikkan langsung teknik pendampingan bersama mahasiswa kebidanan.',
                    [
                        'Teknik pernapasan dan relaksasi selama kontraksi.',
                        'Praktik pijat punggung dan kompres hangat oleh pendamping.',
                        'Edukasi posisi melahirkan yang nyaman dan aman.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-13',
                'title' => 'Penyuluhan Kesehatan Mental Ibu Hamil & Pencegahan Baby Blues',
                'activity_date' => '2027-02-19',
                'location' => 'Posyandu Melati, Desa Sukamaju',
                'partner' => 'Pemerintah Desa Sukamaju',
                'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Perubahan hormon dan adaptasi peran baru dapat memengaruhi kesehatan mental ibu hamil dan pasca persalinan. Penyuluhan ini membantu ibu dan keluarga mengenali tanda baby blues serta kapan perlu mencari bantuan tenaga kesehatan.',
                    'Kegiatan dirancang interaktif dengan sesi berbagi pengalaman antaribu.',
                    [
                        'Edukasi tanda dan gejala baby blues serta depresi pascapersalinan.',
                        'Teknik manajemen stres sederhana dan pentingnya istirahat.',
                        'Peran keluarga dalam memberikan dukungan emosional.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-14',
                'title' => 'Pemeriksaan Hemoglobin & Pemberian Tablet Tambah Darah Ibu Hamil',
                'activity_date' => '2027-02-24',
                'location' => 'Puskesmas Depok II',
                'partner' => 'Puskesmas Depok II',
                'person_in_charge' => 'Bdn. Dian Permata, M.Tr.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Ibu & Anak',
                'image' => $image,
                'description' => $description(
                    'Anemia pada kehamilan meningkatkan risiko kelahiran prematur dan berat bayi lahir rendah. Melalui kegiatan ini, ibu hamil mendapatkan pemeriksaan hemoglobin serta edukasi kepatuhan konsumsi tablet tambah darah.',
                    'Peserta dengan kadar hemoglobin rendah akan dirujuk untuk tindak lanjut di puskesmas.',
                    [
                        'Pemeriksaan hemoglobin metode point of care.',
                        'Pemberian dan edukasi konsumsi tablet tambah darah.',
                        'Konseling makanan kaya zat besi dan vitamin C.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-15',
                'title' => 'Edukasi Pencegahan Stunting melalui MP-ASI Bergizi',
                'activity_date' => '2027-03-03',
                'location' => 'Posyandu Anggrek, Desa Sinduadi',
                'partner' => 'Puskesmas Mlati',
                'person_in_charge' => 'Bdn. Sri Wahyuni, M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Bayi & Anak',
                'image' => $image,
                'description' => $description(
                    'Pemberian makanan pendamping ASI yang tepat menjadi kunci pencegahan stunting setelah usia 6 bulan. Ibu balita diajak menyusun menu MP-ASI berbahan pangan lokal dengan tekstur dan porsi sesuai usia anak.',
                    'Demonstrasi memasak dilakukan bersama kader posyandu dan mahasiswa.',
                    [
                        'Praktik pengolahan MP-ASI berbahan pangan lokal.',
                        'Edukasi frekuensi, tekstur, dan porsi makan sesuai usia.',
                        'Pemantauan pertumbuhan balita di buku KIA.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-16',
                'title' => 'Pelatihan Pertolongan Pertama Bayi Baru Lahir bagi Kader',
                'activity_date' => '2026-12-12',
                'location' => 'Balai Desa Condongcatur',
                'partner' => 'Pemerintah Desa Condongcatur',
                'person_in_charge' => 'Bdn. Lestari Handayani, M.Kes.',
                'status' => 'done',
                'category' => 'Kesehatan Bayi & Anak',
                'image' => $image,
                'description' => $description(
                    'Kader kesehatan perlu memiliki keterampilan dasar dalam memberikan pertolongan pertama pada bayi baru lahir sebelum rujukan tersedia. Pelatihan ini menggabungkan simulasi resusitasi dasar, menjaga kehangatan bayi, dan komunikasi efektif saat merujuk.',
                    'Peserta mempraktikkan langkah pertolongan menggunakan manekin bayi di bawah supervisi dosen.',
                    [
                        'Simulasi resusitasi bayi baru lahir dan posisi aman.',
                        'Edukasi inisiasi menyusu dini serta pencegahan hipotermia.',
                        'Latihan pencatatan dan pelaporan rujukan cepat.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-17',
                'title' => 'Penyuluhan Kesehatan Reproduksi & Pencegahan Pernikahan Dini',
                'activity_date' => '2027-03-17',
                'location' => 'SMK Kesehatan Sleman',
                'partner' => 'SMK Kesehatan Sleman',
                'person_in_charge' => 'Bdn. Nurul Hidayah, M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Remaja',
                'image' => $image,
                'description' => $description(
                    'Pernikahan usia dini meningkatkan risiko komplikasi kehamilan dan persalinan bagi remaja perempuan. Penyuluhan ini membahas kesehatan reproduksi, perencanaan masa depan, serta dampak pernikahan dini dari sisi kesehatan dan sosial.',
                    'Kegiatan dikemas dengan metode diskusi kelompok dan pemutaran video edukatif.',
                    [
                        'Edukasi perubahan fisik dan psikologis masa remaja.',
                        'Diskusi dampak pernikahan dini terhadap kesehatan reproduksi.',
                        'Konseling perencanaan pendidikan dan kesehatan diri.',
                    ],
                ),
            ],
            [
                'code' => 'PKM-2026-18',
                'title' => 'Bakti Sosial & Pemeriksaan Kesehatan Ibu dan Anak',
                'activity_date' => '2027-03-24',
                'location' => 'Lapangan Desa Sukamaju',
                'partner' => 'Pemerintah Desa Sukamaju',
                'person_in_charge' => 'Bdn. Rahmawati, S.ST., M.Keb.',
                'status' => 'upcoming',
                'category' => 'Kesehatan Komunitas',
                'image' => $image,
                'description' => $description(
                    'Bakti sosial ini menyediakan layanan pemeriksaan kesehatan ibu dan anak secara gratis, meliputi pemeriksaan kehamilan, penimbangan balita, konsultasi gizi, dan pemberian paket makanan bergizi. Kegiatan melibatkan dosen, mahasiswa, kader posyandu, dan tenaga kesehatan puskesmas.',
                    'Selain layanan kesehatan, peserta memperoleh penyuluhan interaktif mengenai perilaku hidup bersih dan sehat.',
                    [
                        'Pemeriksaan kehamilan dan konsultasi gizi ibu hamil.',
                        'Penimbangan balita dan deteksi dini risiko stunting.',
                        'Pembagian paket makanan bergizi serta edukasi PHBS.',
                    ],
                ),
            ],
        ];
    }
}
