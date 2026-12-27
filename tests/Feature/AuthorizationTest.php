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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();
        $target = User::factory()->admin()->create();

        $this->actingAs($editor);

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Ilegal',
            'email' => 'ilegal@portal.test',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $target), [
            'name' => 'Diubah Ilegal',
            'email' => $target->email,
            'role' => User::ROLE_EDITOR,
            'is_active' => true,
        ])->assertForbidden();
        $this->delete(route('admin.users.destroy', $target))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'ilegal@portal.test']);
        $this->assertDatabaseHas('users', ['id' => $target->id, 'role' => User::ROLE_ADMIN]);
    }

    public function test_editor_receives_403_on_artwork_crud(): void
    {
        $editor = User::factory()->editor()->create();
        $artwork = Artwork::factory()->create(['title' => 'Karya Awal']);

        $this->actingAs($editor);

        $this->get(route('admin.artworks.index'))->assertForbidden();
        $this->get(route('admin.artworks.create'))->assertForbidden();
        $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Ilegal',
            'artist' => 'Perupa',
            'year' => 2026,
            'medium' => 'Cat minyak',
            'category' => 'Lukisan',
            'description' => 'Tidak boleh dibuat.',
            'status' => Artwork::STATUS_PUBLISHED,
        ])->assertForbidden();
        $this->get(route('admin.artworks.show', $artwork))->assertForbidden();
        $this->get(route('admin.artworks.edit', $artwork))->assertForbidden();
        $this->put(route('admin.artworks.update', $artwork), [
            'title' => 'Diubah Ilegal',
            'artist' => $artwork->artist,
            'year' => $artwork->year,
            'medium' => $artwork->medium,
            'category' => $artwork->category,
            'description' => $artwork->description,
            'status' => Artwork::STATUS_PUBLISHED,
        ])->assertForbidden();
        $this->delete(route('admin.artworks.destroy', $artwork))->assertForbidden();

        $this->assertDatabaseMissing('artworks', ['title' => 'Karya Ilegal']);
        $this->assertDatabaseHas('artworks', [
            'id' => $artwork->id,
            'title' => 'Karya Awal',
        ]);
    }

    public function test_editor_can_manage_posts_but_not_other_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor);

        $this->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Berita &amp; Pengumuman', false);

        $this->get(route('admin.posts.create'))
            ->assertOk()
            ->assertSee('Tulis Konten Baru');

        $this->post(route('admin.posts.store'), [
            'title' => 'Pengumuman Editor',
            'type' => Post::TYPE_ANNOUNCEMENT,
            'status' => Post::STATUS_PUBLISHED,
            'content' => 'Isi pengumuman dari editor.',
            'published_at' => '2026-12-26 08:00:00',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('title', 'Pengumuman Editor')->firstOrFail();

        $this->assertSame($editor->id, $post->user_id);
        $this->assertSame(Post::TYPE_ANNOUNCEMENT, $post->type);

        $this->put(route('admin.posts.update', $post), [
            'title' => 'Pengumuman Editor Diperbarui',
            'type' => Post::TYPE_NEWS,
            'status' => Post::STATUS_DRAFT,
            'content' => 'Isi berita yang diperbarui.',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Pengumuman Editor Diperbarui',
            'type' => Post::TYPE_NEWS,
            'status' => Post::STATUS_DRAFT,
        ]);

        $this->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertModelMissing($post);
    }

    public function test_admin_can_access_all_modules_and_pass_every_policy(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.posts.index'))->assertOk();
        $this->get(route('admin.users.index'))->assertOk();
        $this->get(route('admin.artworks.index'))->assertOk();

        $models = [
            Page::class,
            StudyProgram::class,
            Facility::class,
            HeroSlide::class,
            Testimonial::class,
            SiteLink::class,
            Post::class,
            Artwork::class,
            Exhibition::class,
            User::class,
        ];

        foreach ($models as $model) {
            $this->assertTrue($admin->can('viewAny', $model), "Admin seharusnya boleh viewAny {$model}.");
            $this->assertTrue($admin->can('create', $model), "Admin seharusnya boleh create {$model}.");
        }
    }

    public function test_editor_policy_allows_only_posts(): void
    {
        $editor = User::factory()->editor()->create();

        $this->assertTrue($editor->can('viewAny', Post::class));
        $this->assertTrue($editor->can('create', Post::class));
        $this->assertTrue($editor->can('update', Post::factory()->create(['user_id' => $editor->id])));
        $this->assertTrue($editor->can('delete', Post::factory()->create(['user_id' => $editor->id])));

        $models = [
            Page::class,
            StudyProgram::class,
            Facility::class,
            HeroSlide::class,
            Testimonial::class,
            SiteLink::class,
            Artwork::class,
            Exhibition::class,
            User::class,
        ];

        foreach ($models as $model) {
            $this->assertFalse($editor->can('viewAny', $model), "Editor seharusnya tidak boleh viewAny {$model}.");
            $this->assertFalse($editor->can('create', $model), "Editor seharusnya tidak boleh create {$model}.");
        }

        $artwork = Artwork::factory()->create();
        $exhibition = Exhibition::factory()->create();
        $user = User::factory()->editor()->create();

        $this->assertFalse($editor->can('update', $artwork));
        $this->assertFalse($editor->can('delete', $artwork));
        $this->assertFalse($editor->can('update', $exhibition));
        $this->assertFalse($editor->can('delete', $exhibition));
        $this->assertFalse($editor->can('update', $user));
        $this->assertFalse($editor->can('delete', $user));
    }

    public function test_admin_can_manage_users(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'Editor.Baru@portal.test',
            'role' => User::ROLE_EDITOR,
            'is_active' => '1',
            'password' => 'rahasia-baru',
            'password_confirmation' => 'rahasia-baru',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'editor.baru@portal.test')->firstOrFail();

        $this->assertSame('Editor Baru', $created->name);
        $this->assertSame(User::ROLE_EDITOR, $created->role);
        $this->assertTrue($created->is_active);
        $this->assertTrue(Hash::check('rahasia-baru', $created->password));

        $this->get(route('admin.users.edit', $created))
            ->assertOk()
            ->assertSee('Sunting Pengguna')
            ->assertSee('Editor Baru');

        $this->put(route('admin.users.update', $created), [
            'name' => 'Editor Diperbarui',
            'email' => 'editor.baru@portal.test',
            'role' => User::ROLE_EDITOR,
            'is_active' => '0',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));

        $created->refresh();

        $this->assertSame('Editor Diperbarui', $created->name);
        $this->assertFalse($created->is_active);

        $this->delete(route('admin.users.destroy', $created))
            ->assertRedirect(route('admin.users.index'));

        $this->assertModelMissing($created);
    }

    public function test_admin_can_manage_artworks(): void
    {
        config()->set('portal.media_disk', 'public');
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->post(route('admin.artworks.store'), [
            'title' => 'Karya Baru Admin',
            'artist' => 'Perupa Admin',
            'year' => (int) now()->year,
            'medium' => 'Cat minyak di atas kanvas',
            'dimensions' => '100 × 120 cm',
            'category' => 'Lukisan',
            'description' => 'Deskripsi karya baru admin.',
            'image' => UploadedFile::fake()->image('karya-baru.jpg', 800, 600)->size(300),
            'is_featured' => '1',
            'status' => Artwork::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork = Artwork::query()->where('slug', 'karya-baru-admin')->firstOrFail();

        $this->assertSame('Karya Baru Admin', $artwork->title);
        $this->assertTrue($artwork->is_featured);
        $this->assertSame(Artwork::STATUS_PUBLISHED, $artwork->status);
        Storage::disk('public')->assertExists($artwork->image);

        $imagePath = $artwork->image;

        $this->get(route('admin.artworks.show', $artwork))
            ->assertOk()
            ->assertSee('Karya Baru Admin');

        $this->get(route('admin.artworks.edit', $artwork))
            ->assertOk()
            ->assertSee('Sunting Karya');

        $this->put(route('admin.artworks.update', $artwork), [
            'title' => 'Karya Baru Admin Diperbarui',
            'artist' => 'Perupa Admin',
            'year' => (int) now()->year,
            'medium' => 'Cat minyak di atas kanvas',
            'dimensions' => '100 × 120 cm',
            'category' => 'Lukisan',
            'description' => 'Deskripsi karya yang diperbarui.',
            'is_featured' => '0',
            'status' => Artwork::STATUS_DRAFT,
        ])->assertRedirect(route('admin.artworks.index'));

        $artwork->refresh();

        $this->assertSame('Karya Baru Admin Diperbarui', $artwork->title);
        $this->assertSame('karya-baru-admin-diperbarui', $artwork->slug);
        $this->assertFalse($artwork->is_featured);
        $this->assertSame(Artwork::STATUS_DRAFT, $artwork->status);
        $this->assertSame($imagePath, $artwork->image);

        $this->delete(route('admin.artworks.destroy', $artwork))
            ->assertRedirect(route('admin.artworks.index'));

        $this->assertModelMissing($artwork);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_inactive_admin_loses_policy_access(): void
    {
        $inactiveAdmin = User::factory()->admin()->inactive()->create();

        $this->assertFalse($inactiveAdmin->can('viewAny', User::class));
        $this->assertFalse($inactiveAdmin->can('create', Artwork::class));
        $this->assertFalse($inactiveAdmin->can('viewAny', Post::class));
    }
}
