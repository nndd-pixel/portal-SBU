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
use Carbon\CarbonImmutable;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class PortalDatabaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('portal.admin.email', 'admin@portal.test');
        config()->set('portal.admin.password', 'rahasia-admin');
    }

    public function test_all_prd_tables_and_columns_exist(): void
    {
        $tables = [
            'users',
            'posts',
            'pages',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
            'artworks',
            'exhibitions',
            'artwork_exhibition',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel [{$table}] tidak ditemukan.");
        }

        $this->assertTrue(Schema::hasColumns('users', ['name', 'email', 'password', 'role', 'is_active']));
        $this->assertTrue(Schema::hasColumns('posts', [
            'title', 'slug', 'image', 'content', 'type', 'status',
            'published_at', 'expired_at', 'user_id',
        ]));
        $this->assertTrue(Schema::hasColumns('pages', [
            'key', 'title', 'content', 'image', 'leader_name', 'leader_position',
        ]));
        $this->assertTrue(Schema::hasColumns('study_programs', [
            'name', 'slug', 'degree', 'accreditation', 'description', 'image',
        ]));
        $this->assertTrue(Schema::hasColumns('facilities', ['name', 'description', 'image']));
        $this->assertTrue(Schema::hasColumns('hero_slides', [
            'title', 'subtitle', 'image', 'link', 'sort_order', 'is_active',
        ]));
        $this->assertTrue(Schema::hasColumns('testimonials', ['name', 'status', 'content', 'photo']));
        $this->assertTrue(Schema::hasColumns('site_links', ['label', 'url', 'sort_order']));
        $this->assertTrue(Schema::hasColumns('artworks', [
            'title', 'slug', 'artist', 'year', 'medium', 'dimensions', 'category',
            'description', 'image', 'is_featured', 'status',
        ]));
        $this->assertTrue(Schema::hasColumns('exhibitions', [
            'title', 'slug', 'description', 'start_date', 'end_date', 'location', 'poster', 'status',
        ]));
        $this->assertTrue(Schema::hasColumns('artwork_exhibition', ['artwork_id', 'exhibition_id']));
    }

    public function test_seeders_create_admin_and_sample_content(): void
    {
        $this->seed();

        $admin = User::query()->where('email', 'admin@portal.test')->first();
        $this->assertNotNull($admin);
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('rahasia-admin', $admin->password));
        $this->assertNotSame('rahasia-admin', $admin->password);

        $this->assertSame(2, Page::query()->count());
        $this->assertSame(6, StudyProgram::query()->count());
        $this->assertSame(4, Facility::query()->count());
        $this->assertSame(3, HeroSlide::query()->count());
        $this->assertSame(3, Testimonial::query()->count());
        $this->assertSame(5, SiteLink::query()->count());
        $this->assertSame(10, Post::query()->count());
        $this->assertSame(6, Post::query()->where('type', Post::TYPE_NEWS)->count());
        $this->assertSame(4, Post::query()->where('type', Post::TYPE_ANNOUNCEMENT)->count());
        $this->assertSame(10, $admin->posts()->count());
        $this->assertSame(12, Artwork::query()->count());
        $this->assertSame(7, Exhibition::query()->count());

        $exhibition = Exhibition::query()
            ->where('slug', 'biennale-seni-rupa-nusantara-2026')
            ->with('artworks')
            ->firstOrFail();
        $artwork = Artwork::query()
            ->where('slug', 'senja-di-lembah-baliem')
            ->with('exhibitions')
            ->firstOrFail();

        $this->assertCount(5, $exhibition->artworks);
        $this->assertTrue($artwork->exhibitions->contains($exhibition));

        $today = CarbonImmutable::today();
        $statuses = Exhibition::query()->get()->map(function (Exhibition $item) use ($today): string {
            return match (true) {
                $today->lessThan($item->start_date) => 'akan-datang',
                $today->greaterThan($item->end_date) => 'selesai',
                default => 'berlangsung',
            };
        });

        $this->assertSame(2, $statuses->filter(fn (string $status): bool => $status === 'berlangsung')->count());
        $this->assertSame(3, $statuses->filter(fn (string $status): bool => $status === 'akan-datang')->count());
        $this->assertSame(2, $statuses->filter(fn (string $status): bool => $status === 'selesai')->count());
    }

    public function test_factories_create_models_and_many_to_many_relations(): void
    {
        $user = User::factory()->admin()->create();
        $post = Post::factory()->for($user)->draft()->announcement()->create();
        Page::factory()->visionMission()->create();
        StudyProgram::factory()->create();
        Facility::factory()->create();
        HeroSlide::factory()->create();
        Testimonial::factory()->create();
        SiteLink::factory()->create();

        $artworks = Artwork::factory()->count(3)->category('Lukisan')->featured()->create();
        $exhibition = Exhibition::factory()->ongoing()->create();
        $exhibition->artworks()->attach($artworks->pluck('id'));

        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertSame(Post::STATUS_DRAFT, $post->status);
        $this->assertSame(Post::TYPE_ANNOUNCEMENT, $post->type);
        $this->assertTrue($post->user->is($user));
        $this->assertSame(3, $exhibition->artworks()->count());
        $this->assertTrue($artworks->first()->exhibitions()->whereKey($exhibition->id)->exists());

        $finished = Exhibition::factory()->finished()->create();
        $this->assertTrue($finished->end_date->lessThan(CarbonImmutable::today()));
    }

    public function test_admin_seeder_requires_environment_credentials(): void
    {
        config()->set('portal.admin.email', null);
        config()->set('portal.admin.password', null);

        $this->expectException(RuntimeException::class);

        $this->seed(AdminSeeder::class);
    }

    public function test_seeders_normalize_admin_email_for_post_author_lookup(): void
    {
        config()->set('portal.admin.email', 'Admin@Portal.Test');
        config()->set('portal.admin.password', 'rahasia-admin');

        $this->seed();

        $admin = User::query()->where('email', 'admin@portal.test')->firstOrFail();

        $this->assertSame(10, $admin->posts()->count());
    }
}
