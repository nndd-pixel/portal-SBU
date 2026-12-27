<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('portal.admin.email', 'admin@portal.test');
        config()->set('portal.admin.password', 'rahasia-admin');

        Carbon::setTestNow('2026-12-26 10:00:00');
        CarbonImmutable::setTestNow('2026-12-26 10:00:00');

        $this->seed();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_main_pages_render_with_expected_indonesian_content(): void
    {
        $pages = [
            '/' => [
                'Merawat Tradisi, Mencipta Masa Depan',
                'Sambutan Rektor',
                'Karya Pilihan',
                'Pameran Terdekat',
                'Berita Terbaru',
                'Pengumuman',
                'Program Studi',
                'Fasilitas Kampus',
                'Testimoni Sivitas & Alumni',
                'Seni Rupa Murni',
                'Seni Karawitan',
                'Galeri Utama',
                'Teater Arena',
            ],
            '/profil' => [
                'Profil Institusi',
                'Identitas Institut',
                'Visi',
                'Misi',
                '1984',
                'Sambutan Rektor',
            ],
            '/program-studi' => [
                'Program Studi',
                'Seni Rupa Murni',
                'Seni Tari Nusantara',
                'Seni Musik',
                'Film dan Televisi',
                'Desain Komunikasi Visual',
                'Seni Karawitan',
            ],
            '/fasilitas' => [
                'Fasilitas Kampus',
                'Galeri Utama',
                'Studio Seni Rupa',
                'Teater Arena',
                'Laboratorium Musik',
            ],
            '/berita' => [
                'Berita & Pengumuman',
                'Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara',
                'Film Dokumenter Mahasiswa Raih Penghargaan Festival Asia',
                'Pendaftaran Seleksi Portofolio Jalur Prestasi 2027',
            ],
            '/galeri' => [
                'Galeri Karya',
                'Senja di Lembah Baliem',
                'Penjaga Angin',
                'Tipografi Aksara Baru',
                'Gema Bambu',
            ],
            '/pameran' => [
                'Agenda Pameran',
                'Berlangsung',
                'Akan Datang',
                'Selesai',
                'Biennale Seni Rupa Nusantara 2026',
                'Arsip Batu & Cahaya: Fotografi Arsitektur',
                'Simfoni & Gerak: Malam Tari Kontemporer',
                'Retrospektif Batik & Tekstil Muda',
                'Pekan Tipografi & Desain Grafis 2027',
                'Dialog Bentuk: Patung & Ruang',
                'Tanah & Api: Pameran Keramik',
            ],
        ];

        foreach ($pages as $path => $expectedTexts) {
            $response = $this->get($path);

            $response->assertOk();

            foreach ($expectedTexts as $text) {
                $response->assertSee($text);
            }

            $this->assertNoCdnMarkup($response->getContent(), $path);
        }
    }

    public function test_posts_can_be_filtered_searched_and_paginated(): void
    {
        $this->get('/berita?type=pengumuman')
            ->assertOk()
            ->assertSee('Pendaftaran Seleksi Portofolio Jalur Prestasi 2027')
            ->assertSee('Beasiswa Residensi Seniman Muda Yayasan Nusantara')
            ->assertDontSee('Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara');

        $this->get('/berita?q=film')
            ->assertOk()
            ->assertSee('Film Dokumenter Mahasiswa Raih Penghargaan Festival Asia')
            ->assertDontSee('Pameran Tugas Akhir DKV Angkat Riset Aksara Daerah');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Sebelumnya');

        $this->get('/berita?q=tidak-ada-hasil')
            ->assertOk()
            ->assertSee('Konten tidak ditemukan');
    }

    public function test_post_detail_pages_and_unknown_slug(): void
    {
        $this->get('/berita/simposium-seni-rupa-nusantara-40-kurator-asia-tenggara')
            ->assertOk()
            ->assertSee('Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara')
            ->assertSee('Oleh Administrator INSBUD')
            ->assertSee('Kurasi bukan sekadar menata karya di dinding galeri')
            ->assertSee('Berita Terkait');

        $this->get('/berita/pendaftaran-seleksi-portofolio-jalur-prestasi-2027')
            ->assertOk()
            ->assertSee('Berlaku s.d. 28 Februari 2027')
            ->assertSee('Pengumuman Lainnya');

        $this->get('/berita/SIMPOSIUM-SENI-RUPA-NUSANTARA-40-KURATOR-ASIA-TENGGARA')
            ->assertOk()
            ->assertSee('Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara');

        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_gallery_filters_search_and_sort(): void
    {
        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('12')
            ->assertSee('Senja di Lembah Baliem');

        $this->get('/galeri?kategori=Patung')
            ->assertOk()
            ->assertSee('Penjaga Angin')
            ->assertSee('Akar Langit')
            ->assertSee('Bejana Tanah')
            ->assertDontSee('Senja di Lembah Baliem');

        $this->get('/galeri?q=senja')
            ->assertOk()
            ->assertSee('Senja di Lembah Baliem')
            ->assertDontSee('Harmoni Parang');

        $this->get('/galeri?urut=judul')
            ->assertOk()
            ->assertSee('Akar Langit')
            ->assertSee('Urutkan');

        $this->get('/galeri?kategori=Tidak-Dikenal')
            ->assertOk()
            ->assertSee('Senja di Lembah Baliem');

        $this->get('/galeri?q=tidak-ada-karya')
            ->assertOk()
            ->assertSee('Karya tidak ditemukan');
    }

    public function test_artwork_detail_page_exhibitions_and_unknown_slug(): void
    {
        $this->get('/galeri/senja-di-lembah-baliem')
            ->assertOk()
            ->assertSee('Senja di Lembah Baliem')
            ->assertSee('Catatan Kuratorial')
            ->assertSee('Dipamerkan di')
            ->assertSee('Biennale Seni Rupa Nusantara 2026')
            ->assertSee('Karya Lain');

        $this->get('/galeri/Senja-Di-Lembah-Baliem')
            ->assertOk()
            ->assertSee('Senja di Lembah Baliem');

        $this->get('/galeri/slug-karya-asing')->assertNotFound();
    }

    public function test_exhibition_statuses_tabs_and_detail_pages(): void
    {
        $this->get('/pameran')
            ->assertOk()
            ->assertSee('Berlangsung')
            ->assertSee('(2)')
            ->assertSee('Akan Datang')
            ->assertSee('(3)')
            ->assertSee('Selesai')
            ->assertSee('id="tab-berlangsung"', false)
            ->assertSee('id="panel-akan-datang"', false)
            ->assertSee('id="panel-selesai"', false);

        $this->get('/pameran/biennale-seni-rupa-nusantara-2026')
            ->assertOk()
            ->assertSee('Biennale Seni Rupa Nusantara 2026')
            ->assertSee('Galeri Utama INSBUD')
            ->assertSee('Kembali ke Agenda')
            ->assertSee('Karya dalam Pameran')
            ->assertSee('Senja di Lembah Baliem');

        $this->get('/pameran/tanah-api-pameran-keramik')
            ->assertOk()
            ->assertSee('Tanah & Api: Pameran Keramik')
            ->assertSee('Selesai');

        $this->get('/pameran/Biennale-Seni-Rupa-Nusantara-2026')
            ->assertOk()
            ->assertSee('Biennale Seni Rupa Nusantara 2026');

        $this->get('/pameran/slug-pameran-asing')->assertNotFound();
    }

    public function test_unknown_routes_render_custom_404_page(): void
    {
        foreach ([
            '/tidak-ada',
            '/berita/slug-tidak-ada',
            '/galeri/slug-tidak-ada',
            '/pameran/slug-tidak-ada',
        ] as $path) {
            $this->get($path)
                ->assertNotFound()
                ->assertSee('Halaman tidak ditemukan')
                ->assertSee('Kembali ke Beranda');
        }
    }

    private function assertNoCdnMarkup(string $html, string $path): void
    {
        foreach ([
            'cdn.tailwindcss.com',
            'fonts.googleapis.com',
            'fonts.gstatic.com',
            'cdn.jsdelivr.net',
            'unpkg.com',
        ] as $cdn) {
            $this->assertStringNotContainsString($cdn, $html, "Unexpected CDN reference {$cdn} on {$path}");
        }
    }
}
