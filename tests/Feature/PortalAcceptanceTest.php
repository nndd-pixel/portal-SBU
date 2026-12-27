<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-12-26 10:00:00');
        CarbonImmutable::setTestNow('2026-12-26 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();

        parent::tearDown();
    }

    public function test_admin_publishes_artwork_that_appears_in_gallery_and_featured_home(): void
    {
        config()->set('portal.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Lukisan Fajar Baru',
            'artist' => 'Perupa Pengujian',
            'year' => 2026,
            'medium' => 'Cat minyak di atas kanvas',
            'dimensions' => '120 x 150 cm',
            'category' => 'Lukisan',
            'description' => 'Deskripsi karya terbit yang diuji pada portal publik.',
            'image' => UploadedFile::fake()->image('fajar-baru.jpg', 800, 600)->size(300),
            'is_featured' => '1',
            'status' => Artwork::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::query()
            ->where('slug', 'lukisan-fajar-baru')
            ->firstOrFail();

        Storage::disk('public')->assertExists($artwork->image);

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertSee('Lukisan Fajar Baru');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lukisan Fajar Baru');
    }

    public function test_draft_artwork_is_hidden_from_public_pages(): void
    {
        config()->set('portal.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Draf Tersembunyi',
            'artist' => 'Perupa Draf',
            'year' => 2026,
            'medium' => 'Akrilik di atas kanvas',
            'category' => 'Lukisan',
            'description' => 'Karya ini masih berstatus draf dan tidak boleh tampil di publik.',
            'image' => UploadedFile::fake()->image('karya-draf.jpg', 800, 600)->size(300),
            'is_featured' => '1',
            'status' => Artwork::STATUS_DRAFT,
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::query()
            ->where('slug', 'karya-draf-tersembunyi')
            ->firstOrFail();

        $this->get(route('gallery.index'))
            ->assertOk()
            ->assertDontSee('Karya Draf Tersembunyi');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Karya Draf Tersembunyi');

        $this->get(route('gallery.show', $artwork->slug))
            ->assertNotFound();
    }

    public function test_artwork_upload_uses_configured_media_disk(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        config()->set('portal.media_disk', 'local');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Disk Kustom',
            'artist' => 'Perupa Disk',
            'year' => 2026,
            'medium' => 'Mixed media',
            'category' => 'Desain',
            'description' => 'Karya untuk menguji disk penyimpanan dari konfigurasi.',
            'image' => UploadedFile::fake()->image('disk-kustom.jpg', 800, 600)->size(300),
            'status' => Artwork::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::query()
            ->where('slug', 'karya-disk-kustom')
            ->firstOrFail();

        $this->assertStringStartsWith('artworks/', $artwork->image);
        Storage::disk('local')->assertExists($artwork->image);
        Storage::disk('public')->assertMissing($artwork->image);
    }

    public function test_gallery_filters_category_and_searches_case_insensitively(): void
    {
        Artwork::factory()->category('Lukisan')->create([
            'title' => 'Motif Batik Modern',
            'slug' => 'motif-batik-modern',
            'year' => 2026,
        ]);

        Artwork::factory()->category('Patung')->create([
            'title' => 'Patung Batu',
            'slug' => 'patung-batu',
            'year' => 2026,
        ]);

        $this->get(route('gallery.index', ['kategori' => 'Lukisan']))
            ->assertOk()
            ->assertSee('Motif Batik Modern')
            ->assertDontSee('Patung Batu');

        $this->get(route('gallery.index', ['q' => 'BATIK']))
            ->assertOk()
            ->assertSee('Motif Batik Modern')
            ->assertDontSee('Patung Batu');
    }

    public function test_expired_announcement_is_hidden_and_post_search_is_case_insensitive(): void
    {
        $author = User::factory()->editor()->create();

        $expired = Post::factory()->for($author)->announcement()->create([
            'title' => 'Pengumuman Kedaluwarsa Unik',
            'slug' => 'pengumuman-kedaluwarsa-unik',
            'published_at' => now()->subDays(5),
            'expired_at' => now()->subDay(),
            'status' => Post::STATUS_PUBLISHED,
        ]);

        Post::factory()->for($author)->announcement()->create([
            'title' => 'Pengumuman Aktif Unik',
            'slug' => 'pengumuman-aktif-unik',
            'published_at' => now()->subDays(2),
            'expired_at' => now()->addDays(10),
            'status' => Post::STATUS_PUBLISHED,
        ]);

        Post::factory()->for($author)->news()->create([
            'title' => 'Liputan BATIK Nusantara',
            'slug' => 'liputan-batik-nusantara',
            'published_at' => now()->subDay(),
            'status' => Post::STATUS_PUBLISHED,
        ]);

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Pengumuman Aktif Unik')
            ->assertDontSee('Pengumuman Kedaluwarsa Unik');

        $this->get(route('posts.show', $expired->slug))
            ->assertNotFound();

        $this->get(route('posts.index', ['q' => 'batik']))
            ->assertOk()
            ->assertSee('Liputan BATIK Nusantara');
    }

    public function test_post_list_paginates_nine_items_per_page(): void
    {
        $author = User::factory()->editor()->create();

        foreach (range(1, 10) as $number) {
            Post::factory()->for($author)->news()->create([
                'title' => "Kabar Paginasi {$number}",
                'slug' => "kabar-paginasi-{$number}",
                'published_at' => now()->subDays($number),
                'status' => Post::STATUS_PUBLISHED,
            ]);
        }

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Kabar Paginasi 1')
            ->assertSee('Kabar Paginasi 9')
            ->assertDontSee('Kabar Paginasi 10');

        $this->get(route('posts.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Kabar Paginasi 10')
            ->assertSee('Sebelumnya');
    }

    public function test_exhibition_validation_rejects_end_date_before_start_date(): void
    {
        config()->set('portal.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->from(route('admin.exhibitions.create'))
            ->post(route('admin.exhibitions.store'), [
                'title' => 'Pameran Tanggal Terbalik',
                'description' => 'Pameran dengan rentang tanggal yang tidak valid.',
                'start_date' => '2026-12-20',
                'end_date' => '2026-12-19',
                'location' => 'Galeri Utama INSBUD',
                'poster' => UploadedFile::fake()->image('poster.jpg', 800, 600)->size(300),
                'status' => Exhibition::STATUS_PUBLISHED,
            ])
            ->assertRedirect(route('admin.exhibitions.create'))
            ->assertSessionHasErrors([
                'end_date' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            ]);

        $this->assertDatabaseMissing('exhibitions', [
            'slug' => 'pameran-tanggal-terbalik',
        ]);
    }

    public function test_exhibition_links_many_artworks_and_details_show_the_relation(): void
    {
        config()->set('portal.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $artworks = Artwork::factory()->count(3)->category('Lukisan')->create();

        $this->actingAs($admin);

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Tiga Karya',
            'description' => 'Pameran yang menautkan tiga karya sekaligus.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-10',
            'location' => 'Galeri Utama INSBUD',
            'poster' => UploadedFile::fake()->image('poster.jpg', 800, 600)->size(300),
            'status' => Exhibition::STATUS_PUBLISHED,
            'artworks' => $artworks->pluck('id')->all(),
        ])->assertRedirect(route('admin.exhibitions.index'));

        $exhibition = Exhibition::query()
            ->where('slug', 'pameran-tiga-karya')
            ->with('artworks')
            ->firstOrFail();

        $this->assertCount(3, $exhibition->artworks);

        $exhibitionResponse = $this->get(route('exhibitions.show', $exhibition->slug))
            ->assertOk()
            ->assertSee('Pameran Tiga Karya');

        foreach ($artworks as $artwork) {
            $exhibitionResponse->assertSee($artwork->title);

            $this->get(route('gallery.show', $artwork->slug))
                ->assertOk()
                ->assertSee($artwork->title)
                ->assertSee('Pameran Tiga Karya');
        }
    }

    public function test_exhibition_ending_yesterday_is_grouped_in_finished_tab(): void
    {
        $base = [
            'description' => 'Deskripsi pameran untuk pengujian pengelompokan tanggal.',
            'location' => 'Galeri Utama INSBUD',
            'poster' => 'pameran_1.jpg',
            'status' => Exhibition::STATUS_PUBLISHED,
        ];

        Exhibition::factory()->create($base + [
            'title' => 'Pameran Selesai Kemarin',
            'slug' => 'pameran-selesai-kemarin',
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-25',
        ]);

        Exhibition::factory()->create($base + [
            'title' => 'Pameran Sedang Berjalan',
            'slug' => 'pameran-sedang-berjalan',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-30',
        ]);

        Exhibition::factory()->create($base + [
            'title' => 'Pameran Akan Datang Nanti',
            'slug' => 'pameran-akan-datang-nanti',
            'start_date' => '2027-01-05',
            'end_date' => '2027-01-15',
        ]);

        $response = $this->get(route('exhibitions.index'))->assertOk();
        $html = $response->getContent();

        $berlangsungPos = strpos($html, 'id="panel-berlangsung"');
        $akanDatangPos = strpos($html, 'id="panel-akan-datang"');
        $selesaiPos = strpos($html, 'id="panel-selesai"');

        $this->assertNotFalse($berlangsungPos);
        $this->assertNotFalse($akanDatangPos);
        $this->assertNotFalse($selesaiPos);

        $ongoingPanel = substr($html, $berlangsungPos, $akanDatangPos - $berlangsungPos);
        $upcomingPanel = substr($html, $akanDatangPos, $selesaiPos - $akanDatangPos);
        $finishedPanel = substr($html, $selesaiPos);

        $this->assertStringContainsString('Pameran Sedang Berjalan', $ongoingPanel);
        $this->assertStringContainsString('Pameran Akan Datang Nanti', $upcomingPanel);
        $this->assertStringContainsString('Pameran Selesai Kemarin', $finishedPanel);
        $this->assertStringNotContainsString('Pameran Sedang Berjalan', $finishedPanel);
    }

    public function test_editor_receives_403_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor);

        $protectedRoutes = [
            route('admin.users.index'),
            route('admin.artworks.index'),
            route('admin.artworks.create'),
            route('admin.exhibitions.index'),
            route('admin.exhibitions.create'),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.hero-slides.index'),
            route('admin.hero-slides.create'),
            route('admin.testimonials.index'),
            route('admin.testimonials.create'),
            route('admin.site-links.index'),
            route('admin.site-links.create'),
            route('admin.pages.greeting.edit'),
            route('admin.pages.vision-mission.edit'),
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)->assertForbidden();
        }

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Ilegal',
            'description' => 'Tidak boleh dibuat oleh editor.',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-30',
            'location' => 'Galeri Utama INSBUD',
            'status' => Exhibition::STATUS_PUBLISHED,
        ])->assertForbidden();

        $this->assertDatabaseMissing('exhibitions', [
            'slug' => 'pameran-ilegal',
        ]);

        $this->get(route('admin.posts.index'))->assertOk();
        $this->get(route('admin.posts.create'))->assertOk();
    }
}
