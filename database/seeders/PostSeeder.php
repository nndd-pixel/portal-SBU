<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    /**
     * Seed sample news and announcement posts.
     */
    public function run(): void
    {
        $adminEmail = config('portal.admin.email');

        $author = (is_string($adminEmail) ? User::query()->where('email', Str::lower(trim($adminEmail)))->first() : null)
            ?? User::query()->where('role', User::ROLE_ADMIN)->first()
            ?? User::factory()->admin()->create();

        $posts = [
            [
                'title' => 'Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara',
                'slug' => 'simposium-seni-rupa-nusantara-40-kurator-asia-tenggara',
                'type' => Post::TYPE_NEWS,
                'image' => 'berita_1.jpg',
                'published_days_ago' => 8,
                'expired_days_ahead' => null,
                'content' => [
                    'Institut Seni dan Budaya Nusantara (INSBUD) sukses menyelenggarakan Simposium Seni Rupa Nusantara 2026 yang mempertemukan 40 kurator, peneliti seni, dan pengelola galeri dari Indonesia, Malaysia, Thailand, Singapura, serta Filipina. Mengusung tema "Arsip Hidup dan Praktik Kuratorial Masa Kini", forum selama tiga hari ini berlangsung di Auditorium Utama Kampus INSBUD.',
                    'Dalam pidato pembukaannya, Rektor INSBUD Prof. Dr. Hendra Wijaya, M.Sn. menekankan pentingnya mendokumentasikan proses penciptaan karya seni rupa secara sistematis agar dapat dipelajari lintas generasi. Digitalisasi arsip pameran dan katalog karya menjadi salah satu fokus utama yang dibahas bersama para peserta.',
                    'Kurasi bukan sekadar menata karya di dinding galeri, melainkan merawat ingatan kolektif dan membuka percakapan baru bagi publik.',
                    'Selain diskusi panel, para peserta simposium juga diajak meninjau pameran Biennale Seni Rupa Nusantara 2026 di Galeri Utama INSBUD serta berdialog langsung dengan mahasiswa Program Studi Seni Rupa Murni dan Desain Komunikasi Visual. Hasil rumusan simposium akan diterbitkan dalam edisi khusus E-Jurnal Seni Nusantara pada awal tahun 2027.',
                ],
            ],
            [
                'title' => 'Film Dokumenter Mahasiswa Raih Penghargaan Festival Asia',
                'slug' => 'film-dokumenter-mahasiswa-raih-penghargaan-festival-asia',
                'type' => Post::TYPE_NEWS,
                'image' => 'berita_2.jpg',
                'published_days_ago' => 12,
                'expired_days_ahead' => null,
                'content' => [
                    'Film dokumenter pendek berjudul "Fajar di Pesisir Selatan" karya Bagas Prasetyo, mahasiswa Program Studi Film dan Televisi, meraih penghargaan Film Terbaik kategori pelajar pada Festival Film Asia di Busan, Korea Selatan.',
                    'Film berdurasi 18 menit tersebut merekam keseharian nelayan di pesisir selatan Yogyakarta selama satu siklus pasang. Juri memuji kepekaan sinematografi dan kesabaran pendekatan dokumenter yang diusung tim.',
                    'Kepala Program Studi Film dan Televisi menyampaikan bahwa capaian ini merupakan hasil kolaborasi lintas mata kuliah, mulai dari riset, penulisan, produksi, hingga pascaproduksi. Karya tersebut juga dapat disaksikan melalui program pemutaran di kampus pada awal semester depan.',
                ],
            ],
            [
                'title' => 'Lokakarya Gamelan & Musik Kamar Lahirkan Repertoar Baru',
                'slug' => 'lokakarya-gamelan-musik-kamar-lahirkan-repertoar-baru',
                'type' => Post::TYPE_NEWS,
                'image' => 'berita_3.jpg',
                'published_days_ago' => 17,
                'expired_days_ahead' => null,
                'content' => [
                    'Lokakarya gamelan dan musik kamar yang berlangsung selama lima hari di Laboratorium Musik INSBUD menghasilkan tiga repertoar baru. Program ini mempertemukan mahasiswa Seni Karawitan dengan pemain kuartet gesek dari komunitas musik kontemporer Yogyakarta.',
                    'Para peserta bekerja dengan laras pelog dan slendro, lalu menerjemahkannya ke dalam notasi musik kamar. Hasil lokakarya dipresentasikan dalam konser terbuka di Teater Arena dan mendapat respons positif dari penonton.',
                    'Repertoar baru tersebut akan menjadi bagian dari mata kuliah komposisi dan aransemen pada semester genap, sekaligus direkam dalam album dokumentasi program studi.',
                ],
            ],
            [
                'title' => 'Pameran Tugas Akhir DKV Angkat Riset Aksara Daerah',
                'slug' => 'pameran-tugas-akhir-dkv-riset-aksara-daerah',
                'type' => Post::TYPE_NEWS,
                'image' => 'berita_4.jpg',
                'published_days_ago' => 24,
                'expired_days_ahead' => null,
                'content' => [
                    'Program Studi Desain Komunikasi Visual membuka pameran tugas akhir bertajuk "Aksara yang Bicara" di Galeri Utama INSBUD. Pameran menampilkan 64 karya mahasiswa yang berangkat dari riset aksara dan bahasa daerah di berbagai wilayah Nusantara.',
                    'Karya-karya tersebut mencakup perancangan huruf, identitas visual, poster, buku, hingga media digital. Setiap proyek dipamerkan bersama buku proses yang mendokumentasikan riset lapangan dan iterasi desain.',
                    'Pameran terbuka untuk umum hingga 16 Desember 2026. Pengunjung dapat mengikuti sesi diskusi bersama perancang setiap hari Sabtu pukul 10.00 WIB.',
                ],
            ],
            [
                'title' => 'INSBUD Jalin Kerja Sama Residensi dengan Tiga Galeri Mitra',
                'slug' => 'insbud-jalin-kerja-sama-residensi-tiga-galeri-mitra',
                'type' => Post::TYPE_NEWS,
                'image' => 'berita_5.jpg',
                'published_days_ago' => 31,
                'expired_days_ahead' => null,
                'content' => [
                    'INSBUD menandatangani nota kesepahaman dengan tiga galeri mitra di Yogyakarta, Bali, dan Bandung untuk menyelenggarakan program residensi seniman muda. Program ini terbuka bagi mahasiswa tingkat akhir dan alumni yang telah lulus dalam lima tahun terakhir.',
                    'Setiap peserta akan menjalani residensi selama tiga bulan, bekerja di studio mitra, dan menyiapkan presentasi karya terbuka di akhir program. Biaya hunian, bahan kerja, dan pendampingan kurator ditanggung bersama oleh institusi dan galeri mitra.',
                    'Pendaftaran gelombang pertama dibuka mulai Januari 2027 melalui portal akademik. Seleksi dilakukan berdasarkan portofolio dan proposal proyek yang dikirimkan.',
                ],
            ],
            [
                'title' => 'Malam Apresiasi Tari Nusantara Sambut Delegasi Budaya',
                'slug' => 'malam-apresiasi-tari-nusantara-sambut-delegasi-budaya',
                'type' => Post::TYPE_NEWS,
                'image' => 'hero_slide_2.jpg',
                'published_days_ago' => 37,
                'expired_days_ahead' => null,
                'content' => [
                    'Teater Arena Kampus INSBUD menjadi tuan rumah Malam Apresiasi Tari Nusantara yang digelar untuk menyambut delegasi budaya dari lima negara. Acara menampilkan lima repertoar tari tradisi dan kontemporer karya mahasiswa serta dosen.',
                    'Pertunjukan dibuka dengan tari penyambutan dari Nusa Tenggara Timur, dilanjutkan komposisi kontemporer yang menggabungkan gerak tari dengan musik gamelan secara langsung. Penonton memberikan apresiasi hangat pada setiap babak.',
                    'Delegasi budaya juga berkesempatan mengikuti lokakarya singkat gerak dan pola lantai bersama mahasiswa Seni Tari Nusantara keesokan harinya. Kegiatan ini menjadi bagian dari program diplomasi budaya kampus.',
                ],
            ],
            [
                'title' => 'Pendaftaran Seleksi Portofolio Jalur Prestasi 2027',
                'slug' => 'pendaftaran-seleksi-portofolio-jalur-prestasi-2027',
                'type' => Post::TYPE_ANNOUNCEMENT,
                'image' => 'berita_4.jpg',
                'published_days_ago' => 6,
                'expired_days_ahead' => 64,
                'content' => [
                    'Pendaftaran Seleksi Portofolio Jalur Prestasi 2027 dibuka mulai 20 Desember 2026 hingga 28 Februari 2027. Calon mahasiswa dapat mendaftar melalui portal Penerimaan Mahasiswa Baru dengan mengunggah portofolio karya dan dokumen pendukung.',
                    'Portofolio dapat berisi karya seni rupa, desain, fotografi, film pendek, rekaman musik, atau dokumentasi pertunjukan. Tahapan seleksi meliputi penilaian berkas, wawancara daring, dan presentasi karya bagi peserta yang lolos.',
                ],
            ],
            [
                'title' => 'Jadwal Unggah Karya Tugas Akhir Semester Gasal',
                'slug' => 'jadwal-unggah-karya-tugas-akhir-semester-gasal',
                'type' => Post::TYPE_ANNOUNCEMENT,
                'image' => 'berita_2.jpg',
                'published_days_ago' => 11,
                'expired_days_ahead' => 20,
                'content' => [
                    'Seluruh mahasiswa tingkat akhir yang menempuh tugas akhir semester gasal diimbau mengunggah karya akhir, katalog, dan lembar pengesahan ke portal akademik paling lambat 15 Januari 2027 pukul 23.59 WIB.',
                    'Berkas gambar disarankan beresolusi tinggi dengan ukuran maksimal 2 MB per berkas. Kendala teknis dapat dilaporkan ke helpdesk akademik pada jam kerja.',
                ],
            ],
            [
                'title' => 'Beasiswa Residensi Seniman Muda Yayasan Nusantara',
                'slug' => 'beasiswa-residensi-seniman-muda-yayasan-nusantara',
                'type' => Post::TYPE_ANNOUNCEMENT,
                'image' => 'berita_3.jpg',
                'published_days_ago' => 16,
                'expired_days_ahead' => 5,
                'content' => [
                    'Yayasan Nusantara membuka lima kuota Beasiswa Residensi Seniman Muda bagi mahasiswa tingkat akhir dan alumni INSBUD. Program ini mencakup biaya hidup, bahan karya, dan pendampingan kurator selama tiga bulan.',
                    'Berkas pendaftaran terdiri atas portofolio, proposal proyek, dan surat rekomendasi dosen. Batas akhir pengumpulan berkas adalah 31 Desember 2026.',
                ],
            ],
            [
                'title' => 'Jam Kunjungan Galeri Selama Libur Natal & Tahun Baru',
                'slug' => 'jam-kunjungan-galeri-selama-libur-natal-tahun-baru',
                'type' => Post::TYPE_ANNOUNCEMENT,
                'image' => 'berita_1.jpg',
                'published_days_ago' => 21,
                'expired_days_ahead' => 10,
                'content' => [
                    'Selama periode libur Natal dan Tahun Baru, Galeri Utama INSBUD tetap dibuka untuk umum dengan jam kunjungan khusus pukul 10.00–16.00 WIB, kecuali pada 25 Desember 2026 dan 1 Januari 2027.',
                    'Pengunjung diimbau mengikuti protokol kunjungan dan menjaga ketenangan ruang pamer. Tur kuratorial terjadwal tersedia setiap Sabtu pukul 11.00 WIB.',
                ],
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $author->id,
                    'title' => $post['title'],
                    'image' => $post['image'],
                    'content' => implode("\n\n", $post['content']),
                    'type' => $post['type'],
                    'status' => Post::STATUS_PUBLISHED,
                    'published_at' => now()->subDays($post['published_days_ago'])->startOfDay(),
                    'expired_at' => $post['expired_days_ahead'] !== null
                        ? now()->addDays($post['expired_days_ahead'])->startOfDay()
                        : null,
                ],
            );
        }
    }
}
