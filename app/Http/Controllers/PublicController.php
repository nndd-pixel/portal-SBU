<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    private const ARTWORK_SORTS = [
        'terbaru',
        'terlama',
        'judul',
    ];

    private const EXHIBITION_STATUS_LABELS = [
        'berlangsung' => 'Berlangsung',
        'akan-datang' => 'Akan Datang',
        'selesai' => 'Selesai',
    ];

    private const PROGRAM_FACULTIES = [
        'seni-rupa-murni' => 'Fakultas Seni Rupa',
        'seni-tari-nusantara' => 'Fakultas Seni Pertunjukan',
        'seni-musik' => 'Fakultas Seni Pertunjukan',
        'film-dan-televisi' => 'Fakultas Seni Media Rekam',
        'desain-komunikasi-visual' => 'Fakultas Seni Rupa',
        'seni-karawitan' => 'Fakultas Seni Pertunjukan',
    ];

    private const PROGRAM_ICONS = [
        'seni-rupa-murni' => 'palette',
        'seni-tari-nusantara' => 'sparkles',
        'seni-musik' => 'music',
        'film-dan-televisi' => 'film',
        'desain-komunikasi-visual' => 'photo',
        'seni-karawitan' => 'microphone',
    ];

    private const ARTWORK_PROGRAMS = [
        'Lukisan' => 'Seni Rupa Murni (S1)',
        'Patung' => 'Seni Rupa Murni (S1)',
        'Fotografi' => 'Desain Komunikasi Visual (S1)',
        'Desain' => 'Desain Komunikasi Visual (S1)',
        'Seni Pertunjukan' => 'Seni Tari Nusantara (S1)',
        'Film' => 'Film dan Televisi (D4)',
    ];

    public function home(): View
    {
        $slides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values()
            ->map(fn (HeroSlide $slide, int $index): array => [
                'label' => 'Sorotan '.($index + 1),
                'title' => $slide->title,
                'subtitle' => (string) ($slide->subtitle ?? ''),
                'image' => $slide->image,
                'image_url' => $this->mediaUrl($slide->image) ?? asset('images/hero_slide_1.jpg'),
                'image_alt' => 'Ilustrasi '.$slide->title,
                'cta_label' => 'Selengkapnya',
                'url' => $slide->link ?: route('gallery.index'),
            ])
            ->all();

        $news = $this->visiblePostsQuery()
            ->where('type', Post::TYPE_NEWS)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Post $post): array => $this->mapPost($post));

        $announcements = $this->visiblePostsQuery()
            ->where('type', Post::TYPE_ANNOUNCEMENT)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get()
            ->map(fn (Post $post): array => $this->mapPost($post));

        $featuredArtworks = Artwork::query()
            ->where('status', Artwork::STATUS_PUBLISHED)
            ->where('is_featured', true)
            ->orderBy('id')
            ->limit(6)
            ->get()
            ->map(fn (Artwork $artwork): array => $this->mapArtwork($artwork));

        $nearExhibitions = Exhibition::query()
            ->where('status', Exhibition::STATUS_PUBLISHED)
            ->whereDate('end_date', '>=', CarbonImmutable::today()->toDateString())
            ->with(['artworks' => fn ($query) => $query->where('status', Artwork::STATUS_PUBLISHED)])
            ->orderBy('start_date')
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (Exhibition $exhibition): array => $this->mapExhibition($exhibition));

        return $this->page('public.home', [
            'slides' => $slides,
            'greeting' => $this->greeting(),
            'news' => $news,
            'announcements' => $announcements,
            'featuredArtworks' => $featuredArtworks,
            'nearExhibitions' => $nearExhibitions,
            'programs' => StudyProgram::query()
                ->orderBy('id')
                ->limit(6)
                ->get()
                ->map(fn (StudyProgram $program): array => $this->mapProgram($program)),
            'facilities' => Facility::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Facility $facility): array => $this->mapFacility($facility)),
            'testimonials' => Testimonial::query()
                ->orderBy('id')
                ->get()
                ->map(fn (Testimonial $testimonial): array => $this->mapTestimonial($testimonial)),
        ]);
    }

    public function profile(): View
    {
        return $this->page('public.profile', [
            'greeting' => $this->greeting(),
            'profile' => $this->profileContent(),
        ]);
    }

    public function programs(Request $request): View
    {
        $programs = StudyProgram::query()
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (StudyProgram $program): array => $this->mapProgram($program));

        return $this->page('public.programs', [
            'programs' => $programs,
        ]);
    }

    public function facilities(Request $request): View
    {
        $facilities = Facility::query()
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Facility $facility): array => $this->mapFacility($facility));

        return $this->page('public.facilities', [
            'facilities' => $facilities,
        ]);
    }

    public function posts(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');

        if (! in_array($type, [Post::TYPE_NEWS, Post::TYPE_ANNOUNCEMENT], true)) {
            $type = '';
        }

        $typeCounts = [
            'semua' => $this->visiblePostsQuery()->count(),
            'berita' => $this->visiblePostsQuery()->where('type', Post::TYPE_NEWS)->count(),
            'pengumuman' => $this->visiblePostsQuery()->where('type', Post::TYPE_ANNOUNCEMENT)->count(),
        ];

        $filteredQuery = $this->visiblePostsQuery()
            ->when($type !== '', fn (Builder $builder) => $builder->where('type', $type))
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $builder) use ($query): void {
                    $builder->whereLike('title', "%{$query}%", caseSensitive: false)
                        ->orWhereLike('content', "%{$query}%", caseSensitive: false);
                });
            });

        $total = (clone $filteredQuery)->count();

        $posts = $filteredQuery
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString()
            ->through(fn (Post $post): array => $this->mapPost($post));

        return $this->page('public.posts.index', [
            'posts' => $posts,
            'q' => $query,
            'type' => $type,
            'total' => $total,
            'typeCounts' => $typeCounts,
            'navActive' => $type === Post::TYPE_ANNOUNCEMENT ? 'pengumuman' : 'posts',
        ]);
    }

    public function post(string $slug): View
    {
        $postModel = $this->visiblePostsQuery()
            ->where('slug', Str::lower(trim($slug)))
            ->first();

        abort_if($postModel === null, 404);

        $post = $this->mapPost($postModel);

        $relatedPosts = $this->visiblePostsQuery()
            ->where('type', $postModel->type)
            ->whereKeyNot($postModel->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Post $related): array => $this->mapPost($related))
            ->values();

        return $this->page('public.posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'navActive' => $postModel->type === Post::TYPE_ANNOUNCEMENT ? 'pengumuman' : 'posts',
        ]);
    }

    public function gallery(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $sort = (string) $request->query('urut', 'terbaru');

        if (! in_array($category, ['Semua', ...Artwork::CATEGORIES], true)) {
            $category = 'Semua';
        }

        if (! in_array($sort, self::ARTWORK_SORTS, true)) {
            $sort = 'terbaru';
        }

        $filteredQuery = Artwork::query()
            ->where('status', Artwork::STATUS_PUBLISHED)
            ->when($category !== 'Semua', fn (Builder $builder) => $builder->where('category', $category))
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $builder) use ($query): void {
                    $builder->whereLike('title', "%{$query}%", caseSensitive: false)
                        ->orWhereLike('artist', "%{$query}%", caseSensitive: false);
                });
            });

        $total = (clone $filteredQuery)->count();

        match ($sort) {
            'terlama' => $filteredQuery->orderBy('year')->orderBy('id'),
            'judul' => $filteredQuery->orderBy('title')->orderBy('id'),
            default => $filteredQuery->orderByDesc('year')->orderBy('id'),
        };

        $artworks = $filteredQuery
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Artwork $artwork): array => $this->mapArtwork($artwork));

        $lightboxItems = collect($artworks->items())
            ->map(fn (array $artwork): array => [
                'title' => $artwork['title'],
                'artist' => $artwork['artist'],
                'year' => (string) $artwork['year'],
                'medium' => $artwork['medium'],
                'image_url' => $artwork['image_url'],
                'url' => route('gallery.show', $artwork['slug']),
            ])
            ->all();

        return $this->page('public.gallery.index', [
            'artworks' => $artworks,
            'q' => $query,
            'category' => $category,
            'sort' => $sort,
            'categories' => ['Semua', ...Artwork::CATEGORIES],
            'lightboxItems' => $lightboxItems,
            'total' => $total,
        ]);
    }

    public function artwork(string $slug): View
    {
        $artworkModel = Artwork::query()
            ->where('status', Artwork::STATUS_PUBLISHED)
            ->where('slug', Str::lower(trim($slug)))
            ->first();

        abort_if($artworkModel === null, 404);

        $artwork = $this->mapArtwork($artworkModel);

        $artworkExhibitions = Exhibition::query()
            ->where('status', Exhibition::STATUS_PUBLISHED)
            ->whereHas('artworks', fn (Builder $builder) => $builder->whereKey($artworkModel->id))
            ->with(['artworks' => fn ($query) => $query->where('status', Artwork::STATUS_PUBLISHED)])
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Exhibition $exhibition): array => $this->mapExhibition($exhibition))
            ->values();

        $relatedArtworks = Artwork::query()
            ->where('status', Artwork::STATUS_PUBLISHED)
            ->whereKeyNot($artworkModel->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$artworkModel->category])
            ->orderBy('id')
            ->limit(4)
            ->get()
            ->map(fn (Artwork $related): array => $this->mapArtwork($related))
            ->values();

        return $this->page('public.gallery.show', [
            'artwork' => $artwork,
            'artworkExhibitions' => $artworkExhibitions,
            'relatedArtworks' => $relatedArtworks,
        ]);
    }

    public function exhibitions(): View
    {
        $exhibitions = Exhibition::query()
            ->where('status', Exhibition::STATUS_PUBLISHED)
            ->with(['artworks' => fn ($query) => $query->where('status', Artwork::STATUS_PUBLISHED)])
            ->orderBy('start_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Exhibition $exhibition): array => $this->mapExhibition($exhibition));

        $grouped = [
            'berlangsung' => $exhibitions
                ->where('status', 'berlangsung')
                ->sortBy('start_date')
                ->values(),
            'akan-datang' => $exhibitions
                ->where('status', 'akan-datang')
                ->sortBy('start_date')
                ->values(),
            'selesai' => $exhibitions
                ->where('status', 'selesai')
                ->sortByDesc('end_date')
                ->values(),
        ];

        return $this->page('public.exhibitions.index', [
            'grouped' => $grouped,
            'total' => $exhibitions->count(),
        ]);
    }

    public function exhibition(string $slug): View
    {
        $exhibitionModel = Exhibition::query()
            ->where('status', Exhibition::STATUS_PUBLISHED)
            ->where('slug', Str::lower(trim($slug)))
            ->with(['artworks' => fn ($query) => $query->where('status', Artwork::STATUS_PUBLISHED)])
            ->first();

        abort_if($exhibitionModel === null, 404);

        $exhibition = $this->mapExhibition($exhibitionModel);

        $artworkIds = $exhibitionModel->artworks->pluck('id')->all();

        $artworks = Artwork::query()
            ->where('status', Artwork::STATUS_PUBLISHED)
            ->whereIn('id', $artworkIds)
            ->orderBy('id')
            ->get()
            ->map(fn (Artwork $artwork): array => $this->mapArtwork($artwork))
            ->values();

        $otherExhibitions = Exhibition::query()
            ->where('status', Exhibition::STATUS_PUBLISHED)
            ->whereKeyNot($exhibitionModel->id)
            ->with(['artworks' => fn ($query) => $query->where('status', Artwork::STATUS_PUBLISHED)])
            ->orderBy('start_date')
            ->orderBy('id')
            ->get()
            ->map(fn (Exhibition $other): array => $this->mapExhibition($other))
            ->filter(fn (array $other): bool => in_array($other['status'], ['berlangsung', 'akan-datang'], true))
            ->take(3)
            ->values();

        return $this->page('public.exhibitions.show', [
            'exhibition' => $exhibition,
            'artworks' => $artworks,
            'otherExhibitions' => $otherExhibitions,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function page(string $view, array $data = []): View
    {
        $navigationByView = [
            'public.home' => 'home',
            'public.profile' => 'profile',
            'public.programs' => 'programs',
            'public.facilities' => 'facilities',
            'public.gallery.index' => 'gallery',
            'public.gallery.show' => 'gallery',
            'public.exhibitions.index' => 'exhibitions',
            'public.exhibitions.show' => 'exhibitions',
        ];

        $shared = [
            'site' => $this->site(),
            'quickLinks' => $this->quickLinks(),
            'systemLinks' => $this->systemLinks(),
            'socialLinks' => $this->socialLinks(),
            'navActive' => $data['navActive'] ?? $navigationByView[$view] ?? null,
        ];

        view()->share($shared);

        return view($view, array_merge($shared, $data));
    }

    /**
     * @return Builder<Post>
     */
    private function visiblePostsQuery(): Builder
    {
        $today = CarbonImmutable::today()->startOfDay();

        return Post::query()
            ->with('user')
            ->where('status', Post::STATUS_PUBLISHED)
            ->where(function (Builder $builder) use ($today): void {
                $builder->where('type', '!=', Post::TYPE_ANNOUNCEMENT)
                    ->orWhere(function (Builder $builder) use ($today): void {
                        $builder->where('type', Post::TYPE_ANNOUNCEMENT)
                            ->where(function (Builder $builder) use ($today): void {
                                $builder->whereNull('expired_at')
                                    ->orWhere('expired_at', '>=', $today);
                            });
                    });
            });
    }

    /**
     * @return array<string, mixed>
     */
    private function mapPost(Post $post): array
    {
        $published = $post->published_at ?? $post->created_at ?? now();
        $paragraphs = $this->splitParagraphs($post->content);
        $excerpt = Str::limit(Str::squish($paragraphs[0] ?? $post->title), 160);

        $blocks = array_map(
            fn (string $paragraph): array => ['type' => 'paragraph', 'text' => $paragraph],
            $paragraphs,
        );

        return [
            'title' => $post->title,
            'slug' => $post->slug,
            'type' => $post->type,
            'category' => $post->type === Post::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita',
            'image' => $post->image,
            'image_url' => $this->mediaUrl($post->image) ?? asset('images/berita_1.jpg'),
            'excerpt' => $excerpt,
            'published_at' => $published->toIso8601String(),
            'published_label' => $published->locale('id')->translatedFormat('j F Y'),
            'published_short' => $published->locale('id')->translatedFormat('j M Y'),
            'expired_label' => $post->expired_at?->locale('id')->translatedFormat('j F Y'),
            'author' => $post->user?->name ?? 'Redaksi INSBUD',
            'content' => $blocks,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapArtwork(Artwork $artwork): array
    {
        return [
            'order' => $artwork->id,
            'title' => $artwork->title,
            'slug' => $artwork->slug,
            'artist' => $artwork->artist,
            'year' => (int) $artwork->year,
            'medium' => $artwork->medium,
            'dimensions' => $artwork->dimensions ?: '-',
            'category' => $artwork->category,
            'program' => self::ARTWORK_PROGRAMS[$artwork->category] ?? 'Seni Rupa Murni (S1)',
            'image' => $artwork->image,
            'image_url' => $this->mediaUrl($artwork->image) ?? asset('images/karya_1.jpg'),
            'is_featured' => (bool) $artwork->is_featured,
            'description' => $this->splitParagraphs($artwork->description),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapExhibition(Exhibition $exhibition): array
    {
        $today = CarbonImmutable::today();
        $start = CarbonImmutable::parse($exhibition->start_date?->toDateString());
        $end = CarbonImmutable::parse($exhibition->end_date?->toDateString());

        $status = match (true) {
            $today->lessThan($start) => 'akan-datang',
            $today->greaterThan($end) => 'selesai',
            default => 'berlangsung',
        };

        $artworkSlugs = $exhibition->relationLoaded('artworks')
            ? $exhibition->artworks->pluck('slug')->all()
            : $exhibition->artworks()->where('status', Artwork::STATUS_PUBLISHED)->pluck('slug')->all();

        return [
            'title' => $exhibition->title,
            'slug' => $exhibition->slug,
            'description' => $this->splitParagraphs($exhibition->description),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'location' => $exhibition->location,
            'poster' => $exhibition->poster,
            'poster_url' => $this->mediaUrl($exhibition->poster) ?? asset('images/pameran_1.jpg'),
            'artwork_slugs' => $artworkSlugs,
            'status' => $status,
            'status_label' => self::EXHIBITION_STATUS_LABELS[$status],
            'date_range' => $start->locale('id')->translatedFormat('j M Y').' – '.$end->locale('id')->translatedFormat('j M Y'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapProgram(StudyProgram $program): array
    {
        return [
            'name' => $program->name,
            'slug' => $program->slug,
            'degree' => $program->degree,
            'faculty' => self::PROGRAM_FACULTIES[$program->slug] ?? 'Fakultas Seni dan Budaya',
            'accreditation' => $program->accreditation,
            'description' => $program->description,
            'icon' => self::PROGRAM_ICONS[$program->slug] ?? 'palette',
            'image' => $program->image,
            'image_url' => $this->mediaUrl($program->image),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapFacility(Facility $facility): array
    {
        return [
            'name' => $facility->name,
            'slug' => Str::slug($facility->name),
            'description' => $facility->description,
            'image' => $facility->image,
            'image_url' => $this->mediaUrl($facility->image) ?? asset('images/fasilitas_1.jpg'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapTestimonial(Testimonial $testimonial): array
    {
        $image = $testimonial->photo ?: 'testimoni_1.jpg';

        return [
            'name' => $testimonial->name,
            'status' => $testimonial->status,
            'quote' => $testimonial->content,
            'image' => $image,
            'image_url' => $this->mediaUrl($image) ?? asset('images/testimoni_1.jpg'),
        ];
    }

    /**
     * @return array{0: string, 1: array<int, string>}
     */
    private function parseVisionMission(string $content): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", $content);

        if (! preg_match('/Visi\s*:\s*(.*?)\s*Misi\s*:\s*(.*)$/is', $normalized, $matches)) {
            return ['', []];
        }

        $vision = trim($matches[1]);
        $missions = collect(preg_split('/\n+/', trim($matches[2])) ?: [])
            ->map(fn (string $line): string => trim((string) preg_replace('/^\s*\d+[\.\)]\s*/', '', $line)))
            ->filter(fn (string $line): bool => $line !== '')
            ->values()
            ->all();

        return [$vision, $missions];
    }

    /**
     * @return array<string, mixed>
     */
    private function profileContent(): array
    {
        $vision = 'Menjadi pusat unggulan pendidikan seni dan budaya Nusantara yang berdaya cipta global, berakar pada nilai luhur bangsa, dan memberi kontribusi nyata bagi peradaban.';
        $missions = [
            'Menyelenggarakan pendidikan seni yang kolaboratif, reflektif, dan adaptif terhadap perkembangan teknologi.',
            'Mengembangkan penelitian dan penciptaan karya yang menjunjung etika budaya serta pelestarian tradisi.',
            'Menyelenggarakan pengabdian masyarakat melalui program seni yang inklusif dan berkelanjutan.',
            'Membangun ekosistem karier kreatif melalui kemitraan dengan galeri, festival, industri, dan komunitas.',
            'Menjadi ruang dialog lintas budaya yang terbuka bagi sivitas akademika dan masyarakat luas.',
        ];

        $page = Page::query()->where('key', Page::KEY_VISION_MISSION)->first();

        if ($page !== null && trim((string) $page->content) !== '') {
            [$parsedVision, $parsedMissions] = $this->parseVisionMission((string) $page->content);

            if ($parsedVision !== '') {
                $vision = $parsedVision;
            }

            if ($parsedMissions !== []) {
                $missions = $parsedMissions;
            }
        }

        return [
            'eyebrow' => 'Profil Institusi',
            'intro' => 'Institut Seni dan Budaya Nusantara (INSBUD) adalah perguruan tinggi seni yang berakar pada tradisi Nusantara dan terbuka terhadap gagasan kontemporer. Kami menaungi enam program studi yang bergerak lintas medium—seni rupa, pertunjukan, musik, karawitan, desain, dan film.',
            'about' => [
                'Pembelajaran di INSBUD dirancang sebagai ruang eksperimen yang menghubungkan riset, praktik studio, dan keterlibatan masyarakat. Mahasiswa dibimbing oleh dosen yang aktif berkarya serta didampingi kurator dan praktisi melalui program residensi, pameran, dan pertunjukan terbuka.',
                'Dengan tiga fakultas dan ekosistem seni yang tumbuh bersama galeri, teater, laboratorium, serta mitra budaya, INSBUD mengajak sivitas akademika menjadi pencipta yang peka terhadap akar budaya dan siap berdialog di panggung global.',
            ],
            'vision' => $vision,
            'missions' => $missions,
            'facts' => [
                ['label' => 'Berdiri', 'value' => '1984'],
                ['label' => 'Program Studi', 'value' => StudyProgram::query()->count().' Prodi'],
                ['label' => 'Fakultas', 'value' => '3 Fakultas'],
                ['label' => 'Lokasi', 'value' => 'Bantul, DI Yogyakarta'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function greeting(): array
    {
        $defaults = [
            'name' => 'Prof. Dr. Hendra Wijaya, M.Sn.',
            'role' => 'Rektor Institut Seni dan Budaya Nusantara',
            'image' => 'rektor_portrait.jpg',
            'image_alt' => 'Prof. Dr. Hendra Wijaya, M.Sn., Rektor Institut Seni dan Budaya Nusantara',
            'quote' => 'Seni bukan sekadar cermin zaman, melainkan kompas nurani yang menuntun peradaban menuju kepekaan dan kemanusiaan.',
            'paragraphs' => [
                'Selamat datang di portal resmi Institut Seni dan Budaya Nusantara (INSBUD). Sejak berdiri, kami berkomitmen menjaga kekayaan ekspresi budaya Nusantara sekaligus membuka ruang seluas-luasnya bagi inovasi penciptaan lintas medium—mulai dari seni rupa, pertunjukan, musik, hingga sinema dan desain.',
                'Melalui etalase karya digital dan agenda pameran terbuka ini, kami mengundang masyarakat luas, kurator, dan mitra budaya untuk menyaksikan denyut kreativitas mahasiswa dan dosen kami secara langsung.',
            ],
        ];

        $page = Page::query()->where('key', Page::KEY_GREETING)->first();

        if ($page === null) {
            return $defaults;
        }

        $paragraphs = $this->splitParagraphs($page->content);
        $quote = $defaults['quote'];

        if (count($paragraphs) > 0) {
            $quote = array_pop($paragraphs);
        }

        $name = $page->leader_name ?: $defaults['name'];
        $role = $page->leader_position ?: $defaults['role'];
        $image = $page->image ?: $defaults['image'];

        return [
            'name' => $name,
            'role' => $role,
            'image' => $image,
            'image_url' => $this->mediaUrl($image) ?? asset('images/rektor_portrait.jpg'),
            'image_alt' => 'Foto '.$name.', '.$role,
            'quote' => $quote,
            'paragraphs' => $paragraphs !== [] ? $paragraphs : $defaults['paragraphs'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function splitParagraphs(?string $content): array
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim((string) $content));

        if ($normalized === '') {
            return [];
        }

        $parts = preg_split('/\n\s*\n/', $normalized) ?: [$normalized];

        return collect($parts)
            ->map(fn (string $part): string => trim($part))
            ->filter(fn (string $part): bool => $part !== '')
            ->values()
            ->all();
    }

    private function mediaUrl(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (file_exists(public_path('images/'.$path))) {
            return asset('images/'.$path);
        }

        return Storage::disk((string) config('portal.media_disk', 'public'))->url($path);
    }

    /**
     * @return array<string, mixed>
     */
    private function site(): array
    {
        return [
            'name' => 'INSBUD',
            'full_name' => 'Institut Seni dan Budaya Nusantara',
            'tagline' => 'Nusantara',
            'address' => 'Jalan Seni Nusantara No. 88, Sewon, Bantul, DI Yogyakarta 55188',
            'phone' => '(0274) 379-133',
            'email' => 'humas@insbud.ac.id',
            'navigation' => [
                ['key' => 'home', 'label' => 'Beranda', 'route' => 'home'],
                ['key' => 'profile', 'label' => 'Profil', 'route' => 'profile'],
                ['key' => 'programs', 'label' => 'Program Studi', 'route' => 'programs'],
                ['key' => 'facilities', 'label' => 'Fasilitas', 'route' => 'facilities'],
                ['key' => 'gallery', 'label' => 'Galeri', 'route' => 'gallery.index'],
                ['key' => 'exhibitions', 'label' => 'Pameran', 'route' => 'exhibitions.index'],
                ['key' => 'posts', 'label' => 'Berita', 'route' => 'posts.index'],
                ['key' => 'pengumuman', 'label' => 'Pengumuman', 'route' => 'posts.index', 'query' => ['type' => 'pengumuman']],
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    private function quickLinks(): array
    {
        return [
            ['label' => 'Profil & Visi Misi', 'url' => route('profile')],
            ['label' => 'Program Studi', 'url' => route('programs')],
            ['label' => 'Fasilitas Kampus', 'url' => route('facilities')],
            ['label' => 'Galeri Karya', 'url' => route('gallery.index')],
            ['label' => 'Agenda Pameran', 'url' => route('exhibitions.index')],
            ['label' => 'Berita & Pengumuman', 'url' => route('posts.index')],
        ];
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    private function systemLinks(): array
    {
        return SiteLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (SiteLink $link): array => [
                'label' => $link->label,
                'url' => $link->url,
            ])
            ->all();
    }

    /**
     * @return array<int, array{label: string, url: string}>
     */
    private function socialLinks(): array
    {
        return [
            ['label' => 'Instagram', 'url' => 'https://instagram.com/insbud'],
            ['label' => 'YouTube', 'url' => 'https://youtube.com/@insbud'],
            ['label' => 'X (Twitter)', 'url' => 'https://x.com/insbud'],
        ];
    }
}
