<?php

namespace Tests\Feature;

use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminModuleCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('portal.media_disk', 'public');
        Storage::fake('public');
    }

    public function test_admin_can_manage_hero_slides(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.hero-slides.index'))
            ->assertOk()
            ->assertSee('Hero Slider');

        $this->get(route('admin.hero-slides.create'))
            ->assertOk()
            ->assertSee('Tambah Slide Baru');

        $this->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Baru Kampus',
            'subtitle' => 'Subjudul slide kampus.',
            'image' => UploadedFile::fake()->image('slide.jpg', 1200, 600)->size(400),
            'link' => '/galeri',
            'sort_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()
            ->where('title', 'Slide Baru Kampus')
            ->firstOrFail();

        $firstImage = $slide->image;

        $this->assertTrue($slide->is_active);
        $this->assertSame(4, $slide->sort_order);
        Storage::disk('public')->assertExists($firstImage);

        $this->get(route('admin.hero-slides.edit', $slide))
            ->assertOk()
            ->assertSee('Slide Baru Kampus');

        $this->put(route('admin.hero-slides.update', $slide), [
            'title' => 'Slide Baru Kampus Diperbarui',
            'subtitle' => 'Subjudul yang diperbarui.',
            'image' => UploadedFile::fake()->image('slide-baru.jpg', 1200, 600)->size(400),
            'link' => '/pameran',
            'sort_order' => 2,
            'is_active' => '0',
        ])->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();

        $this->assertSame('Slide Baru Kampus Diperbarui', $slide->title);
        $this->assertFalse($slide->is_active);
        $this->assertSame(2, $slide->sort_order);
        $this->assertNotSame($firstImage, $slide->image);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($slide->image);

        $updatedImage = $slide->image;

        $this->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertModelMissing($slide);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_admin_can_update_greeting_and_vision_mission_pages(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.pages.greeting.edit'))
            ->assertOk()
            ->assertSee('Sambutan Pimpinan');

        $this->put(route('admin.pages.greeting.update'), [
            'leader_name' => 'Dr. Uji Coba Rektor',
            'leader_position' => 'Rektor INSBUD',
            'content' => "Paragraf pembuka sambutan baru.\n\nParagraf penjelas sambutan baru.\n\nKutipan pimpinan yang baru.",
            'image' => UploadedFile::fake()->image('rektor.jpg', 600, 800)->size(300),
        ])->assertRedirect(route('admin.pages.greeting.edit'));

        $greeting = Page::query()
            ->where('key', Page::KEY_GREETING)
            ->firstOrFail();

        $this->assertSame('Dr. Uji Coba Rektor', $greeting->leader_name);
        Storage::disk('public')->assertExists($greeting->image);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Dr. Uji Coba Rektor')
            ->assertSee('Kutipan pimpinan yang baru.');

        $this->get(route('admin.pages.vision-mission.edit'))
            ->assertOk()
            ->assertSee('Visi');

        $visionContent = "Visi:\n\nVisi institut baru yang unggul.\n\nMisi:\n\n1. Misi pertama yang baru.\n2. Misi kedua yang baru.";

        $this->put(route('admin.pages.vision-mission.update'), [
            'title' => 'Visi dan Misi Baru',
            'content' => $visionContent,
        ])->assertRedirect(route('admin.pages.vision-mission.edit'));

        $this->assertDatabaseHas('pages', [
            'key' => Page::KEY_VISION_MISSION,
            'title' => 'Visi dan Misi Baru',
            'content' => $visionContent,
        ]);

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi institut baru yang unggul.')
            ->assertSee('Misi pertama yang baru.');
    }

    public function test_admin_can_manage_study_programs(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.study-programs.index'))->assertOk();
        $this->get(route('admin.study-programs.create'))->assertOk();

        $this->post(route('admin.study-programs.store'), [
            'name' => 'Desain Produk Baru',
            'degree' => 'Sarjana (S1)',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Deskripsi program studi desain produk.',
            'image' => UploadedFile::fake()->image('prodi.jpg', 800, 600)->size(300),
        ])->assertRedirect(route('admin.study-programs.index'));

        $program = StudyProgram::query()
            ->where('slug', 'desain-produk-baru')
            ->firstOrFail();

        $firstImage = $program->image;
        Storage::disk('public')->assertExists($firstImage);

        $this->get(route('admin.study-programs.edit', $program))
            ->assertOk()
            ->assertSee('Desain Produk Baru');

        $this->put(route('admin.study-programs.update', $program), [
            'name' => 'Desain Produk Diperbarui',
            'degree' => 'Sarjana (S1)',
            'accreditation' => 'Akreditasi Unggul',
            'description' => 'Deskripsi program studi yang diperbarui.',
            'image' => UploadedFile::fake()->image('prodi-baru.jpg', 800, 600)->size(300),
        ])->assertRedirect(route('admin.study-programs.index'));

        $program->refresh();

        $this->assertSame('Desain Produk Diperbarui', $program->name);
        $this->assertSame('desain-produk-diperbarui', $program->slug);
        $this->assertNotSame($firstImage, $program->image);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($program->image);

        $updatedImage = $program->image;

        $this->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertModelMissing($program);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_admin_can_manage_facilities(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.facilities.index'))->assertOk();
        $this->get(route('admin.facilities.create'))->assertOk();

        $this->post(route('admin.facilities.store'), [
            'name' => 'Studio Baru Kampus',
            'description' => 'Deskripsi fasilitas studio baru.',
            'image' => UploadedFile::fake()->image('fasilitas.jpg', 800, 600)->size(300),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()
            ->where('name', 'Studio Baru Kampus')
            ->firstOrFail();

        $firstImage = $facility->image;
        Storage::disk('public')->assertExists($firstImage);

        $this->get(route('admin.facilities.edit', $facility))
            ->assertOk()
            ->assertSee('Studio Baru Kampus');

        $this->put(route('admin.facilities.update', $facility), [
            'name' => 'Studio Baru Diperbarui',
            'description' => 'Deskripsi fasilitas yang diperbarui.',
            'image' => UploadedFile::fake()->image('fasilitas-baru.jpg', 800, 600)->size(300),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility->refresh();

        $this->assertSame('Studio Baru Diperbarui', $facility->name);
        $this->assertNotSame($firstImage, $facility->image);
        Storage::disk('public')->assertMissing($firstImage);
        Storage::disk('public')->assertExists($facility->image);

        $updatedImage = $facility->image;

        $this->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));

        $this->assertModelMissing($facility);
        Storage::disk('public')->assertMissing($updatedImage);
    }

    public function test_admin_can_manage_testimonials(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.testimonials.index'))->assertOk();
        $this->get(route('admin.testimonials.create'))->assertOk();

        $this->post(route('admin.testimonials.store'), [
            'name' => 'Alumni Pengujian',
            'status' => 'Alumni Seni Rupa 2024',
            'content' => 'Testimoni pertama dari alumni pengujian.',
            'photo' => UploadedFile::fake()->image('alumni.jpg', 400, 400)->size(200),
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial = Testimonial::query()
            ->where('name', 'Alumni Pengujian')
            ->firstOrFail();

        $firstPhoto = $testimonial->photo;
        Storage::disk('public')->assertExists($firstPhoto);

        $this->get(route('admin.testimonials.edit', $testimonial))
            ->assertOk()
            ->assertSee('Alumni Pengujian');

        $this->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Alumni Pengujian Diperbarui',
            'status' => 'Alumni Seni Rupa 2024',
            'content' => 'Testimoni yang telah diperbarui.',
            'photo' => UploadedFile::fake()->image('alumni-baru.jpg', 400, 400)->size(200),
        ])->assertRedirect(route('admin.testimonials.index'));

        $testimonial->refresh();

        $this->assertSame('Alumni Pengujian Diperbarui', $testimonial->name);
        $this->assertSame('Testimoni yang telah diperbarui.', $testimonial->content);
        $this->assertNotSame($firstPhoto, $testimonial->photo);
        Storage::disk('public')->assertMissing($firstPhoto);
        Storage::disk('public')->assertExists($testimonial->photo);

        $updatedPhoto = $testimonial->photo;

        $this->delete(route('admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('admin.testimonials.index'));

        $this->assertModelMissing($testimonial);
        Storage::disk('public')->assertMissing($updatedPhoto);
    }

    public function test_admin_can_manage_site_links(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.site-links.index'))->assertOk();
        $this->get(route('admin.site-links.create'))->assertOk();

        $this->post(route('admin.site-links.store'), [
            'label' => 'SIAKAD Baru',
            'url' => 'https://siakad.baru.ac.id',
            'sort_order' => 2,
        ])->assertRedirect(route('admin.site-links.index'));

        $link = SiteLink::query()
            ->where('label', 'SIAKAD Baru')
            ->firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('SIAKAD Baru');

        $this->get(route('admin.site-links.edit', $link))
            ->assertOk()
            ->assertSee('SIAKAD Baru');

        $this->put(route('admin.site-links.update', $link), [
            'label' => 'SIAKAD Terpadu',
            'url' => 'https://siakad-terpadu.ac.id',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.site-links.index'));

        $link->refresh();

        $this->assertSame('SIAKAD Terpadu', $link->label);
        $this->assertSame('https://siakad-terpadu.ac.id', $link->url);
        $this->assertSame(1, $link->sort_order);

        $this->delete(route('admin.site-links.destroy', $link))
            ->assertRedirect(route('admin.site-links.index'));

        $this->assertModelMissing($link);
    }

    public function test_admin_can_manage_exhibitions_and_artwork_relations(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $artworks = Artwork::factory()->count(2)->category('Lukisan')->create();

        $this->get(route('admin.exhibitions.index'))->assertOk();
        $this->get(route('admin.exhibitions.create'))
            ->assertOk()
            ->assertSee($artworks->first()->title);

        $this->post(route('admin.exhibitions.store'), [
            'title' => 'Pameran Baru Admin',
            'description' => 'Deskripsi pameran baru admin.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-10',
            'location' => 'Galeri Utama INSBUD',
            'poster' => UploadedFile::fake()->image('poster.jpg', 800, 600)->size(300),
            'status' => Exhibition::STATUS_PUBLISHED,
            'artworks' => $artworks->pluck('id')->all(),
        ])->assertRedirect(route('admin.exhibitions.index'));

        $exhibition = Exhibition::query()
            ->where('slug', 'pameran-baru-admin')
            ->with('artworks')
            ->firstOrFail();

        $firstPoster = $exhibition->poster;

        $this->assertCount(2, $exhibition->artworks);
        Storage::disk('public')->assertExists($firstPoster);

        $this->get(route('admin.exhibitions.edit', $exhibition))
            ->assertOk()
            ->assertSee('Pameran Baru Admin')
            ->assertSee($artworks->first()->title);

        $remainingArtwork = $artworks->first();

        $this->put(route('admin.exhibitions.update', $exhibition), [
            'title' => 'Pameran Baru Admin Diperbarui',
            'description' => 'Deskripsi pameran yang diperbarui.',
            'start_date' => '2026-12-21',
            'end_date' => '2027-01-11',
            'location' => 'Ruang Pamer Timur',
            'poster' => UploadedFile::fake()->image('poster-baru.jpg', 800, 600)->size(300),
            'status' => Exhibition::STATUS_PUBLISHED,
            'artworks' => [$remainingArtwork->id],
        ])->assertRedirect(route('admin.exhibitions.index'));

        $exhibition->refresh()->load('artworks');

        $this->assertSame('Pameran Baru Admin Diperbarui', $exhibition->title);
        $this->assertSame('pameran-baru-admin-diperbarui', $exhibition->slug);
        $this->assertCount(1, $exhibition->artworks);
        $this->assertTrue($exhibition->artworks->first()->is($remainingArtwork));
        $this->assertNotSame($firstPoster, $exhibition->poster);
        Storage::disk('public')->assertMissing($firstPoster);
        Storage::disk('public')->assertExists($exhibition->poster);

        $updatedPoster = $exhibition->poster;

        $this->delete(route('admin.exhibitions.destroy', $exhibition))
            ->assertRedirect(route('admin.exhibitions.index'));

        $this->assertModelMissing($exhibition);
        $this->assertDatabaseMissing('artwork_exhibition', [
            'artwork_id' => $remainingArtwork->id,
        ]);
        Storage::disk('public')->assertMissing($updatedPoster);
    }

    public function test_slug_generation_is_unique_for_posts_programs_artworks_and_exhibitions(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $postPayload = [
            'title' => 'Berita Slug Ganda',
            'type' => Post::TYPE_NEWS,
            'status' => Post::STATUS_PUBLISHED,
            'content' => 'Isi berita untuk pengujian slug unik.',
            'published_at' => '2026-12-26 08:00:00',
        ];

        $this->post(route('admin.posts.store'), $postPayload)
            ->assertRedirect(route('admin.posts.index'));
        $this->post(route('admin.posts.store'), $postPayload)
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', ['slug' => 'berita-slug-ganda']);
        $this->assertDatabaseHas('posts', ['slug' => 'berita-slug-ganda-2']);

        $programPayload = [
            'name' => 'Prodi Slug Ganda',
            'degree' => 'Sarjana (S1)',
            'accreditation' => 'Akreditasi Baik Sekali',
            'description' => 'Deskripsi program studi untuk pengujian slug unik.',
        ];

        $this->post(route('admin.study-programs.store'), $programPayload)
            ->assertRedirect(route('admin.study-programs.index'));
        $this->post(route('admin.study-programs.store'), $programPayload)
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', ['slug' => 'prodi-slug-ganda']);
        $this->assertDatabaseHas('study_programs', ['slug' => 'prodi-slug-ganda-2']);

        $artworkPayload = [
            'title' => 'Karya Slug Ganda',
            'artist' => 'Perupa Slug',
            'year' => 2026,
            'medium' => 'Cat air',
            'category' => 'Lukisan',
            'description' => 'Deskripsi karya untuk pengujian slug unik.',
            'status' => Artwork::STATUS_PUBLISHED,
        ];

        $this->post(route('admin.artworks.store'), $artworkPayload + [
            'image' => UploadedFile::fake()->image('karya-1.jpg', 800, 600)->size(200),
        ])->assertRedirect(route('admin.artworks.index'));

        $this->post(route('admin.artworks.store'), $artworkPayload + [
            'image' => UploadedFile::fake()->image('karya-2.jpg', 800, 600)->size(200),
        ])->assertRedirect(route('admin.artworks.index'));

        $this->assertDatabaseHas('artworks', ['slug' => 'karya-slug-ganda']);
        $this->assertDatabaseHas('artworks', ['slug' => 'karya-slug-ganda-2']);

        $exhibitionPayload = [
            'title' => 'Pameran Slug Ganda',
            'description' => 'Deskripsi pameran untuk pengujian slug unik.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-10',
            'location' => 'Galeri Utama INSBUD',
            'status' => Exhibition::STATUS_PUBLISHED,
        ];

        $this->post(route('admin.exhibitions.store'), $exhibitionPayload + [
            'poster' => UploadedFile::fake()->image('poster-1.jpg', 800, 600)->size(200),
        ])->assertRedirect(route('admin.exhibitions.index'));

        $this->post(route('admin.exhibitions.store'), $exhibitionPayload + [
            'poster' => UploadedFile::fake()->image('poster-2.jpg', 800, 600)->size(200),
        ])->assertRedirect(route('admin.exhibitions.index'));

        $this->assertDatabaseHas('exhibitions', ['slug' => 'pameran-slug-ganda']);
        $this->assertDatabaseHas('exhibitions', ['slug' => 'pameran-slug-ganda-2']);
    }

    public function test_user_email_is_normalized_and_unique_case_insensitively(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $payload = [
            'name' => 'Staf Portal',
            'email' => 'Staf@Portal.Test',
            'role' => User::ROLE_EDITOR,
            'is_active' => '1',
            'password' => 'rahasia-baru',
            'password_confirmation' => 'rahasia-baru',
        ];

        $this->post(route('admin.users.store'), $payload)
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'staf@portal.test']);

        $this->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                ...$payload,
                'email' => 'STAF@PORTAL.TEST',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 2);
    }
}
