<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    private const ARTWORK_CATEGORIES = [
        'Lukisan',
        'Patung',
        'Fotografi',
        'Desain',
        'Seni Pertunjukan',
        'Film',
    ];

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

    public function home(): View
    {
        $posts = collect($this->preparedPosts());
        $artworks = collect($this->preparedArtworks());
        $exhibitions = collect($this->preparedExhibitions());

        $slides = collect($this->heroSlides())
            ->map(fn (array $slide): array => [
                ...$slide,
                'image_url' => asset('images/'.$slide['image']),
            ])
            ->all();

        $news = $posts
            ->where('type', 'berita')
            ->sortByDesc('published_at')
            ->take(3)
            ->values();

        $announcements = $posts
            ->where('type', 'pengumuman')
            ->sortByDesc('published_at')
            ->take(4)
            ->values();

        $featuredArtworks = $artworks
            ->where('is_featured', true)
            ->sortBy('order')
            ->take(6)
            ->values();

        $nearExhibitions = $exhibitions
            ->whereIn('status', ['berlangsung', 'akan-datang'])
            ->sortBy('start_date')
            ->take(3)
            ->values();

        return $this->page('public.home', [
            'slides' => $slides,
            'greeting' => $this->greeting(),
            'news' => $news,
            'announcements' => $announcements,
            'featuredArtworks' => $featuredArtworks,
            'nearExhibitions' => $nearExhibitions,
            'programs' => collect($this->programsData())->take(6),
            'facilities' => collect($this->facilitiesData()),
            'testimonials' => collect($this->testimonials()),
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
        $programs = $this->paginate(collect($this->programsData()), 9, $request);

        return $this->page('public.programs', [
            'programs' => $programs,
        ]);
    }

    public function facilities(Request $request): View
    {
        $facilities = $this->paginate(collect($this->facilitiesData()), 9, $request);

        return $this->page('public.facilities', [
            'facilities' => $facilities,
        ]);
    }

    public function posts(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', '');

        if (! in_array($type, ['berita', 'pengumuman'], true)) {
            $type = '';
        }

        $allPosts = collect($this->preparedPosts());
        $needle = Str::lower($query);

        $posts = $allPosts
            ->when($type !== '', fn (Collection $items): Collection => $items->where('type', $type))
            ->when($needle !== '', fn (Collection $items): Collection => $items->filter(
                fn (array $post): bool => str_contains(Str::lower($post['title']), $needle)
                    || str_contains(Str::lower($post['excerpt']), $needle)
                    || str_contains(Str::lower($post['category']), $needle)
            ))
            ->sortByDesc('published_at')
            ->values();

        $paginatedPosts = $this->paginate($posts, 6, $request);

        return $this->page('public.posts.index', [
            'posts' => $paginatedPosts,
            'q' => $query,
            'type' => $type,
            'total' => $posts->count(),
            'typeCounts' => [
                'semua' => $allPosts->count(),
                'berita' => $allPosts->where('type', 'berita')->count(),
                'pengumuman' => $allPosts->where('type', 'pengumuman')->count(),
            ],
            'navActive' => $type === 'pengumuman' ? 'pengumuman' : 'posts',
        ]);
    }

    public function post(string $slug): View
    {
        $posts = collect($this->preparedPosts());
        $post = $posts->firstWhere('slug', $slug);

        abort_if($post === null, 404);

        $relatedPosts = $posts
            ->where('type', $post['type'])
            ->where('slug', '!=', $slug)
            ->sortByDesc('published_at')
            ->take(3)
            ->values();

        return $this->page('public.posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'navActive' => $post['type'] === 'pengumuman' ? 'pengumuman' : 'posts',
        ]);
    }

    public function gallery(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', 'Semua');
        $sort = (string) $request->query('urut', 'terbaru');

        if (! in_array($category, ['Semua', ...self::ARTWORK_CATEGORIES], true)) {
            $category = 'Semua';
        }

        if (! in_array($sort, self::ARTWORK_SORTS, true)) {
            $sort = 'terbaru';
        }

        $needle = Str::lower($query);

        $artworks = collect($this->preparedArtworks())
            ->when($category !== 'Semua', fn (Collection $items): Collection => $items->where('category', $category))
            ->when($needle !== '', fn (Collection $items): Collection => $items->filter(
                fn (array $artwork): bool => str_contains(Str::lower($artwork['title']), $needle)
                    || str_contains(Str::lower($artwork['artist']), $needle)
            ))
            ->when($sort === 'terlama', fn (Collection $items): Collection => $items->sortBy([
                ['year', 'asc'],
                ['order', 'asc'],
            ]))
            ->when($sort === 'judul', fn (Collection $items): Collection => $items->sortBy(
                fn (array $artwork): string => Str::lower($artwork['title'])
            ))
            ->when($sort === 'terbaru', fn (Collection $items): Collection => $items->sortBy([
                ['year', 'desc'],
                ['order', 'asc'],
            ]))
            ->values();

        $paginatedArtworks = $this->paginate($artworks, 12, $request);

        $lightboxItems = collect($paginatedArtworks->items())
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
            'artworks' => $paginatedArtworks,
            'q' => $query,
            'category' => $category,
            'sort' => $sort,
            'categories' => ['Semua', ...self::ARTWORK_CATEGORIES],
            'lightboxItems' => $lightboxItems,
            'total' => $artworks->count(),
        ]);
    }

    public function artwork(string $slug): View
    {
        $artworks = collect($this->preparedArtworks());
        $artwork = $artworks->firstWhere('slug', $slug);

        abort_if($artwork === null, 404);

        $exhibitions = collect($this->preparedExhibitions())
            ->filter(fn (array $exhibition): bool => in_array($slug, $exhibition['artwork_slugs'], true))
            ->sortByDesc('start_date')
            ->values();

        $relatedArtworks = $artworks
            ->where('slug', '!=', $slug)
            ->sortBy(fn (array $item): string => ($item['category'] === $artwork['category'] ? '0' : '1').'-'.sprintf('%03d', $item['order']))
            ->take(4)
            ->values();

        return $this->page('public.gallery.show', [
            'artwork' => $artwork,
            'artworkExhibitions' => $exhibitions,
            'relatedArtworks' => $relatedArtworks,
        ]);
    }

    public function exhibitions(): View
    {
        $exhibitions = collect($this->preparedExhibitions());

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
        $exhibition = collect($this->preparedExhibitions())->firstWhere('slug', $slug);

        abort_if($exhibition === null, 404);

        $artworks = collect($this->preparedArtworks())
            ->whereIn('slug', $exhibition['artwork_slugs'])
            ->sortBy('order')
            ->values();

        $otherExhibitions = collect($this->preparedExhibitions())
            ->where('slug', '!=', $slug)
            ->whereIn('status', ['berlangsung', 'akan-datang'])
            ->sortBy('start_date')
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
        return [
            ['label' => 'Portal Akademik (SIAKAD)', 'url' => 'https://siakad.insbud.ac.id'],
            ['label' => 'Penerimaan Mahasiswa Baru', 'url' => 'https://pmb.insbud.ac.id'],
            ['label' => 'Perpustakaan Digital', 'url' => 'https://perpustakaan.insbud.ac.id'],
            ['label' => 'Repositori Karya Ilmiah', 'url' => 'https://repositori.insbud.ac.id'],
            ['label' => 'E-Jurnal Seni Nusantara', 'url' => 'https://jurnal.insbud.ac.id'],
        ];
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

    /**
     * @return array<int, array<string, string>>
     */
    private function heroSlides(): array
    {
        return [
            [
                'label' => 'Pameran Tahunan 2026',
                'title' => 'Merawat Tradisi, Mencipta Masa Depan',
                'subtitle' => 'Institut Seni dan Budaya Nusantara menghadirkan ruang dialog kreatif antara warisan budaya adiluhung dan praktik seni kontemporer dunia.',
                'image' => 'hero_slide_1.jpg',
                'image_alt' => 'Ruang Pameran Galeri Utama Institut Seni dan Budaya Nusantara',
                'cta_label' => 'Jelajahi Galeri',
                'url' => route('gallery.index'),
            ],
            [
                'label' => 'Seni Pertunjukan',
                'title' => 'Panggung Gerak & Bunyi Nusantara',
                'subtitle' => 'Saksikan kolaborasi koreografer muda dan maestro karawitan dalam rangkaian pentas akhir tahun di Teater Arena.',
                'image' => 'hero_slide_2.jpg',
                'image_alt' => 'Pertunjukan Tari Kontemporer Nusantara di Teater Arena INSBUD',
                'cta_label' => 'Lihat Agenda Pameran',
                'url' => route('exhibitions.index'),
            ],
            [
                'label' => 'Studio & Laboratorium',
                'title' => 'Ruang Eksplorasi Gagasan Tanpa Batas',
                'subtitle' => 'Didukung enam program studi terakreditasi dan fasilitas studio berstandar galeri internasional bagi sivitas akademika.',
                'image' => 'hero_slide_3.jpg',
                'image_alt' => 'Suasana Studio Seni Rupa Murni INSBUD',
                'cta_label' => 'Kenali Fasilitas',
                'url' => route('facilities'),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function greeting(): array
    {
        return [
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
    }

    /**
     * @return array<string, mixed>
     */
    private function profileContent(): array
    {
        return [
            'eyebrow' => 'Profil Institusi',
            'intro' => 'Institut Seni dan Budaya Nusantara (INSBUD) adalah perguruan tinggi seni yang berakar pada tradisi Nusantara dan terbuka terhadap gagasan kontemporer. Kami menaungi enam program studi yang bergerak lintas medium—seni rupa, pertunjukan, musik, karawitan, desain, dan film.',
            'about' => [
                'Pembelajaran di INSBUD dirancang sebagai ruang eksperimen yang menghubungkan riset, praktik studio, dan keterlibatan masyarakat. Mahasiswa dibimbing oleh dosen yang aktif berkarya serta didampingi kurator dan praktisi melalui program residensi, pameran, dan pertunjukan terbuka.',
                'Dengan tiga fakultas dan ekosistem seni yang tumbuh bersama galeri, teater, laboratorium, serta mitra budaya, INSBUD mengajak sivitas akademika menjadi pencipta yang peka terhadap akar budaya dan siap berdialog di panggung global.',
            ],
            'vision' => 'Menjadi pusat unggulan pendidikan seni dan budaya Nusantara yang berdaya cipta global, berakar pada nilai luhur bangsa, dan memberi kontribusi nyata bagi peradaban.',
            'missions' => [
                'Menyelenggarakan pendidikan seni yang kolaboratif, reflektif, dan adaptif terhadap perkembangan teknologi.',
                'Mengembangkan penelitian dan penciptaan karya yang menjunjung etika budaya serta pelestarian tradisi.',
                'Menyelenggarakan pengabdian masyarakat melalui program seni yang inklusif dan berkelanjutan.',
                'Membangun ekosistem karier kreatif melalui kemitraan dengan galeri, festival, industri, dan komunitas.',
                'Menjadi ruang dialog lintas budaya yang terbuka bagi sivitas akademika dan masyarakat luas.',
            ],
            'facts' => [
                ['label' => 'Berdiri', 'value' => '1984'],
                ['label' => 'Program Studi', 'value' => '6 Prodi'],
                ['label' => 'Fakultas', 'value' => '3 Fakultas'],
                ['label' => 'Lokasi', 'value' => 'Bantul, DI Yogyakarta'],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function programsData(): array
    {
        return [
            [
                'name' => 'Seni Rupa Murni',
                'slug' => 'seni-rupa-murni',
                'degree' => 'Sarjana (S1)',
                'faculty' => 'Fakultas Seni Rupa',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'palette',
                'description' => 'Mendalami lukisan, patung, grafis, keramik, dan seni instalasi dengan pendekatan material, konsep, serta kurasi pameran.',
            ],
            [
                'name' => 'Seni Tari Nusantara',
                'slug' => 'seni-tari-nusantara',
                'degree' => 'Sarjana (S1)',
                'faculty' => 'Fakultas Seni Pertunjukan',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'sparkles',
                'description' => 'Menggali gerak tradisi Nusantara, komposisi tari, dramaturgi, dan produksi pertunjukan panggung kontemporer.',
            ],
            [
                'name' => 'Seni Musik',
                'slug' => 'seni-musik',
                'degree' => 'Sarjana (S1)',
                'faculty' => 'Fakultas Seni Pertunjukan',
                'accreditation' => 'Akreditasi Baik Sekali',
                'icon' => 'music',
                'description' => 'Mengembangkan kemampuan komposisi, aransemen, pertunjukan, dan teknologi rekaman untuk karier musik yang berkelanjutan.',
            ],
            [
                'name' => 'Film dan Televisi',
                'slug' => 'film-dan-televisi',
                'degree' => 'Sarjana Terapan (D4)',
                'faculty' => 'Fakultas Seni Media Rekam',
                'accreditation' => 'Akreditasi Baik Sekali',
                'icon' => 'film',
                'description' => 'Memproduksi film fiksi, dokumenter, dan karya layar lain melalui pembelajaran penulisan, penyutradaraan, sinematografi, dan pascaproduksi.',
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'slug' => 'desain-komunikasi-visual',
                'degree' => 'Sarjana (S1)',
                'faculty' => 'Fakultas Seni Rupa',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'photo',
                'description' => 'Menggabungkan tipografi, ilustrasi, fotografi, desain identitas, dan media digital untuk menjawab persoalan komunikasi masa kini.',
            ],
            [
                'name' => 'Seni Karawitan',
                'slug' => 'seni-karawitan',
                'degree' => 'Sarjana (S1)',
                'faculty' => 'Fakultas Seni Pertunjukan',
                'accreditation' => 'Akreditasi Unggul',
                'icon' => 'microphone',
                'description' => 'Merawat gamelan dan tradisi vokal Nusantara sambil membuka ruang eksperimen komposisi, garap, dan kolaborasi lintas disiplin.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function facilitiesData(): array
    {
        return [
            [
                'name' => 'Galeri Utama',
                'slug' => 'galeri-utama',
                'image' => 'fasilitas_1.jpg',
                'description' => 'Ruang pamer seluas 600 m² dengan pencahayaan museum untuk pameran tunggal, biennale, dan proyek kuratorial mahasiswa.',
            ],
            [
                'name' => 'Studio Seni Rupa',
                'slug' => 'studio-seni-rupa',
                'image' => 'fasilitas_2.jpg',
                'description' => 'Studio lukis, patung, keramik, dan grafis yang buka hingga malam dengan peralatan kerja profesional.',
            ],
            [
                'name' => 'Teater Arena',
                'slug' => 'teater-arena',
                'image' => 'fasilitas_3.jpg',
                'description' => 'Panggung pertunjukan berkapasitas 450 penonton dengan tata cahaya, tata suara, dan ruang kendali produksi.',
            ],
            [
                'name' => 'Laboratorium Musik',
                'slug' => 'laboratorium-musik',
                'image' => 'fasilitas_4.jpg',
                'description' => 'Ruang latihan gamelan, kuartet, dan rekaman audio dengan koleksi instrumen Nusantara serta perangkat digital.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function testimonials(): array
    {
        return [
            [
                'name' => 'Nadia Paramita',
                'status' => 'Alumni Seni Rupa 2021',
                'image' => 'testimoni_1.jpg',
                'quote' => 'Kebebasan berkarya di studio dan bimbingan kuratorial dosen membentuk karakter artistik saya hingga menembus pameran internasional.',
            ],
            [
                'name' => 'Bagas Prasetyo',
                'status' => 'Mahasiswa DKV Semester 6',
                'image' => 'testimoni_2.jpg',
                'quote' => 'Kolaborasi lintas prodi antara DKV, Film, dan Karawitan membuat setiap proyek tugas akhir terasa hidup dan relevan dengan industri kreatif.',
            ],
            [
                'name' => 'Ratna Dewi',
                'status' => 'Alumni Seni Tari 2019',
                'image' => 'testimoni_3.jpg',
                'quote' => 'Di INSBUD, tradisi tari Nusantara tidak hanya dipelajari sebagai hafalan gerak, tetapi digali maknanya untuk panggung masa kini.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function artworks(): array
    {
        return [
            [
                'order' => 1,
                'title' => 'Senja di Lembah Baliem',
                'slug' => 'senja-di-lembah-baliem',
                'artist' => 'Raden Bagus Pratomo',
                'year' => 2026,
                'medium' => 'Cat minyak & daun emas di atas kanvas',
                'dimensions' => '140 × 180 cm',
                'category' => 'Lukisan',
                'program' => 'Seni Rupa Murni (S1)',
                'image' => 'karya_1.jpg',
                'is_featured' => true,
                'description' => [
                    'Karya ini merekam peralihan cahaya senja di dataran tinggi Papua melalui sapuan kuas ekspresif berwarna terakota hangat dan oker. Lapisan tipis emas tua menjadi metafora kesakralan alam yang terus berdialog dengan waktu.',
                    'Pelukis mengolah lanskap bukan sebagai pemandangan, melainkan sebagai ruang ingatan kolektif yang menghubungkan tubuh, tanah, dan leluhur.',
                ],
            ],
            [
                'order' => 2,
                'title' => 'Penjaga Angin',
                'slug' => 'penjaga-angin',
                'artist' => 'Ni Luh Putu Sari',
                'year' => 2025,
                'medium' => 'Perunggu dan kayu jati ukir',
                'dimensions' => '85 × 40 × 40 cm',
                'category' => 'Patung',
                'program' => 'Seni Rupa Murni (S1)',
                'image' => 'karya_2.jpg',
                'is_featured' => true,
                'description' => [
                    'Sosok spiral yang bertumpu pada balok kayu jati menghadirkan gerak angin sebagai kekuatan yang tak terlihat namun selalu terasa. Perunggu dipilih karena mampu merekam detail lipatan sekaligus memberi bobot monumental pada karya.',
                ],
            ],
            [
                'order' => 3,
                'title' => 'Jejak Tenun',
                'slug' => 'jejak-tenun',
                'artist' => 'Arya Kusuma',
                'year' => 2026,
                'medium' => 'Cetak arsip di atas kertas katun',
                'dimensions' => '60 × 90 cm',
                'category' => 'Fotografi',
                'program' => 'Desain Komunikasi Visual (S1)',
                'image' => 'karya_3.jpg',
                'is_featured' => true,
                'description' => [
                    'Seri fotografis ini mendokumentasikan tangan-tangan penenun di sentra tenun tradisional. Cahaya jendela yang jatuh dari samping menegaskan tekstur benang dan ritme kerja yang sabar.',
                ],
            ],
            [
                'order' => 4,
                'title' => 'Harmoni Parang',
                'slug' => 'harmoni-parang',
                'artist' => 'Sekar Ayu Larasati',
                'year' => 2026,
                'medium' => 'Batik tulis sutra pewarna alam',
                'dimensions' => '200 × 110 cm',
                'category' => 'Desain',
                'program' => 'Desain Komunikasi Visual (S1)',
                'image' => 'karya_4.jpg',
                'is_featured' => true,
                'description' => [
                    'Motif parang yang terkenal dikomposisikan ulang dalam bidang tegak, dipadukan dengan palet soga dan indigo alami. Karya ini menawarkan bacaan baru atas batik sebagai bahasa visual yang terus hidup.',
                ],
            ],
            [
                'order' => 5,
                'title' => 'Akar Langit',
                'slug' => 'akar-langit',
                'artist' => 'I Made Wirawan',
                'year' => 2024,
                'medium' => 'Panel relief kayu jati',
                'dimensions' => '180 × 120 cm',
                'category' => 'Patung',
                'program' => 'Seni Rupa Murni (S1)',
                'image' => 'karya_5.jpg',
                'is_featured' => true,
                'description' => [
                    'Relief ini memadukan figur tumbuhan, akar, dan penari dalam satu bidang padat. Permainan kedalaman ukiran mengajak penonton melihat karya dari berbagai sudut cahaya.',
                ],
            ],
            [
                'order' => 6,
                'title' => 'Tipografi Aksara Baru',
                'slug' => 'tipografi-aksara-baru',
                'artist' => 'Nadia Paramita',
                'year' => 2026,
                'medium' => 'Cetak saring di atas kertas arsip',
                'dimensions' => '70 × 100 cm',
                'category' => 'Desain',
                'program' => 'Desain Komunikasi Visual (S1)',
                'image' => 'karya_7.jpg',
                'is_featured' => false,
                'description' => [
                    'Eksperimen tipografi yang mengambil struktur aksara daerah sebagai titik tolak. Huruf-huruf disusun seperti poster pertunjukan dengan warna tanah dan aksen merah bata.',
                ],
            ],
            [
                'order' => 7,
                'title' => 'Bejana Tanah',
                'slug' => 'bejana-tanah',
                'artist' => 'Dimas Adi Nugroho',
                'year' => 2025,
                'medium' => 'Keramik stoneware bakar tinggi',
                'dimensions' => '45 × 30 × 30 cm',
                'category' => 'Patung',
                'program' => 'Seni Rupa Murni (S1)',
                'image' => 'karya_6.jpg',
                'is_featured' => true,
                'description' => [
                    'Tiga bejana dengan bentuk dasar geometris disusun dalam dialog volume dan bayangan. Permukaan tanah yang dibiarkan kasar mengingatkan pada proses pembentukan awal dari lumpur.',
                ],
            ],
            [
                'order' => 8,
                'title' => 'Topeng & Sutra Panji',
                'slug' => 'topeng-sutra-panji',
                'artist' => 'Ratna Dewi',
                'year' => 2026,
                'medium' => 'Dokumentasi kostum & topeng kayu',
                'dimensions' => 'Dimensi variatif',
                'category' => 'Seni Pertunjukan',
                'program' => 'Seni Tari Nusantara (S1)',
                'image' => 'karya_8.jpg',
                'is_featured' => false,
                'description' => [
                    'Dokumentasi pertunjukan yang memadukan kostum sutra, topeng kayu, dan gerak tari kontemporer. Karya ini menjadi arsip visual bagi proses kreatif pementasan akhir tahun.',
                ],
            ],
            [
                'order' => 9,
                'title' => 'Fajar di Pesisir Selatan',
                'slug' => 'fajar-di-pesisir-selatan',
                'artist' => 'Bagas Prasetyo',
                'year' => 2026,
                'medium' => 'Film dokumenter 16mm / digital 4K',
                'dimensions' => 'Durasi 18 menit',
                'category' => 'Film',
                'program' => 'Film dan Televisi (D4)',
                'image' => 'karya_9.jpg',
                'is_featured' => false,
                'description' => [
                    'Film dokumenter pendek yang merekam kehidupan nelayan di pesisir selatan saat fajar. Kamera diam dan bunyi alam menjadi cara untuk menghadirkan waktu yang berjalan lambat.',
                ],
            ],
            [
                'order' => 10,
                'title' => 'Riak Waktu',
                'slug' => 'riak-waktu',
                'artist' => 'Larasati Putri',
                'year' => 2025,
                'medium' => 'Akrilik di atas kanvas',
                'dimensions' => '120 × 150 cm',
                'category' => 'Lukisan',
                'program' => 'Seni Rupa Murni (S1)',
                'image' => 'karya_1.jpg',
                'is_featured' => false,
                'description' => [
                    'Lukisan lanskap abstrak yang menyusun ulang kenangan perjalanan menjadi lapisan warna dan gestur. Riak-riak kecil di permukaan kanvas menjadi penanda waktu yang mengendap.',
                ],
            ],
            [
                'order' => 11,
                'title' => 'Kabut Pagi Danau',
                'slug' => 'kabut-pagi-danau',
                'artist' => 'Anindya Kirana',
                'year' => 2025,
                'medium' => 'Cetak Pigmen di atas kertas rag',
                'dimensions' => '50 × 75 cm',
                'category' => 'Fotografi',
                'program' => 'Desain Komunikasi Visual (S1)',
                'image' => 'karya_9.jpg',
                'is_featured' => false,
                'description' => [
                    'Kabut tipis di permukaan danau membingkai perahu kayu yang bergerak pelan menuju tengah pagi. Warna dingin dan ruang kosong memberi ketenangan pada komposisi.',
                ],
            ],
            [
                'order' => 12,
                'title' => 'Gema Bambu',
                'slug' => 'gema-bambu',
                'artist' => 'Yuga Pratama',
                'year' => 2024,
                'medium' => 'Instalasi bambu & rekaman bunyi',
                'dimensions' => '300 × 200 cm',
                'category' => 'Seni Pertunjukan',
                'program' => 'Seni Karawitan (S1)',
                'image' => 'karya_8.jpg',
                'is_featured' => false,
                'description' => [
                    'Instalasi bambu yang berfungsi sebagai instrumen sekaligus ruang pertunjukan. Penonton diajak mendengarkan gema yang lahir dari tabrakan batang bambu dan rekaman lingkungan.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function exhibitionsData(): array
    {
        return [
            [
                'title' => 'Biennale Seni Rupa Nusantara 2026',
                'slug' => 'biennale-seni-rupa-nusantara-2026',
                'description' => [
                    'Pameran dua tahunan yang mempertemukan karya mahasiswa, dosen, dan perupa tamu dari berbagai daerah. Tahun ini mengangkat tema "Arsip Hidup" dan menempati seluruh ruang Galeri Utama INSBUD.',
                    'Pengunjung dapat mengikuti tur kuratorial terjadwal, lokakarya keluarga, serta diskusi terbuka bersama seniman dan kurator setiap akhir pekan.',
                ],
                'start_date' => '2026-12-12',
                'end_date' => '2027-01-18',
                'location' => 'Galeri Utama INSBUD',
                'poster' => 'pameran_1.jpg',
                'artwork_slugs' => [
                    'senja-di-lembah-baliem',
                    'penjaga-angin',
                    'harmoni-parang',
                    'akar-langit',
                    'fajar-di-pesisir-selatan',
                ],
            ],
            [
                'title' => 'Arsip Batu & Cahaya: Fotografi Arsitektur',
                'slug' => 'arsip-batu-cahaya-fotografi-arsitektur',
                'description' => [
                    'Pameran fotografi arsitektur yang mendokumentasikan candi, masjid tua, dan rumah adat Nusantara melalui permainan cahaya alami. Karya-karya dalam pameran ini dihasilkan dari riset lapangan mahasiswa dan dosen.',
                    'Pameran berlangsung di Ruang Pamer Timur dengan katalog digital yang dapat diakses melalui portal ini.',
                ],
                'start_date' => '2026-12-18',
                'end_date' => '2027-01-05',
                'location' => 'Ruang Pamer Timur',
                'poster' => 'pameran_4.jpg',
                'artwork_slugs' => [
                    'jejak-tenun',
                    'kabut-pagi-danau',
                ],
            ],
            [
                'title' => 'Simfoni & Gerak: Malam Tari Kontemporer',
                'slug' => 'simfoni-gerak-malam-tari-kontemporer',
                'description' => [
                    'Kolaborasi mahasiswa Seni Tari, Seni Karawitan, dan Seni Musik dalam tiga babak pertunjukan yang mengeksplorasi tubuh, bunyi, dan ruang. Pementasan berlangsung di Teater Arena Kampus.',
                    'Tiket dapat dipesan melalui sekretariat prodi satu minggu sebelum pertunjukan.',
                ],
                'start_date' => '2027-01-09',
                'end_date' => '2027-01-11',
                'location' => 'Teater Arena Kampus',
                'poster' => 'pameran_2.jpg',
                'artwork_slugs' => [
                    'topeng-sutra-panji',
                    'gema-bambu',
                ],
            ],
            [
                'title' => 'Retrospektif Batik & Tekstil Muda',
                'slug' => 'retrospektif-batik-tekstil-muda',
                'description' => [
                    'Pameran yang menelusuri perkembangan batik dan tekstil karya mahasiswa selama lima tahun terakhir. Karya ditata berdasarkan tema pewarna alam, motif, dan eksperimen material.',
                    'Pengunjung dapat mengikuti demonstrasi membatik pada pembukaan pameran di Pendopo Kriya Nusantara.',
                ],
                'start_date' => '2027-01-24',
                'end_date' => '2027-02-14',
                'location' => 'Pendopo Kriya Nusantara',
                'poster' => 'pameran_3.jpg',
                'artwork_slugs' => [
                    'harmoni-parang',
                    'riak-waktu',
                ],
            ],
            [
                'title' => 'Pekan Tipografi & Desain Grafis 2027',
                'slug' => 'pekan-tipografi-desain-grafis-2027',
                'description' => [
                    'Pekan pameran desain grafis yang menampilkan poster, identitas visual, dan eksperimen tipografi mahasiswa DKV. Program ini juga menghadirkan pasar zine dan sesi portofolio bersama praktisi.',
                    'Pameran berlangsung di Galeri DKV Lantai 2 dan terbuka untuk umum tanpa biaya.',
                ],
                'start_date' => '2027-02-03',
                'end_date' => '2027-02-20',
                'location' => 'Galeri DKV Lantai 2',
                'poster' => 'karya_7.jpg',
                'artwork_slugs' => [
                    'tipografi-aksara-baru',
                    'riak-waktu',
                ],
            ],
            [
                'title' => 'Dialog Bentuk: Patung & Ruang',
                'slug' => 'dialog-bentuk-patung-ruang',
                'description' => [
                    'Pameran patung yang menempatkan karya di ruang terbuka Taman Patung INSBUD. Karya-karya hadir berdialog dengan pepohonan, cahaya, dan aktivitas harian sivitas akademika.',
                    'Pameran telah selesai dan dokumentasinya tetap dapat diakses melalui arsip digital portal ini.',
                ],
                'start_date' => '2026-10-04',
                'end_date' => '2026-10-28',
                'location' => 'Taman Patung INSBUD',
                'poster' => 'karya_2.jpg',
                'artwork_slugs' => [
                    'penjaga-angin',
                    'akar-langit',
                    'bejana-tanah',
                ],
            ],
            [
                'title' => 'Tanah & Api: Pameran Keramik',
                'slug' => 'tanah-api-pameran-keramik',
                'description' => [
                    'Pameran keramik yang menampilkan hasil eksperimen pembakaran tinggi dan glasir abu sekam. Karya-karya dalam pameran ini lahir dari kelas keramik lintas prodi.',
                    'Arsip foto dan katalog pameran tersedia untuk keperluan pembelajaran.',
                ],
                'start_date' => '2026-09-12',
                'end_date' => '2026-09-30',
                'location' => 'Galeri Utama INSBUD',
                'poster' => 'karya_6.jpg',
                'artwork_slugs' => [
                    'bejana-tanah',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function postsData(): array
    {
        return [
            [
                'title' => 'Simposium Seni Rupa Nusantara Hadirkan 40 Kurator Asia Tenggara',
                'slug' => 'simposium-seni-rupa-nusantara-40-kurator-asia-tenggara',
                'type' => 'berita',
                'category' => 'Liputan Akademik',
                'image' => 'berita_1.jpg',
                'excerpt' => 'Forum tahunan di Auditorium Utama membahas pelestarian arsip seni rupa dan praktik kuratorial kontemporer.',
                'published_at' => '2026-12-18',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Institut Seni dan Budaya Nusantara (INSBUD) sukses menyelenggarakan Simposium Seni Rupa Nusantara 2026 yang mempertemukan 40 kurator, peneliti seni, dan pengelola galeri dari Indonesia, Malaysia, Thailand, Singapura, serta Filipina. Mengusung tema "Arsip Hidup dan Praktik Kuratorial Masa Kini", forum selama tiga hari ini berlangsung di Auditorium Utama Kampus INSBUD.'],
                    ['type' => 'paragraph', 'text' => 'Dalam pidato pembukaannya, Rektor INSBUD Prof. Dr. Hendra Wijaya, M.Sn. menekankan pentingnya mendokumentasikan proses penciptaan karya seni rupa secara sistematis agar dapat dipelajari lintas generasi. Digitalisasi arsip pameran dan katalog karya menjadi salah satu fokus utama yang dibahas bersama para peserta.'],
                    ['type' => 'quote', 'text' => 'Kurasi bukan sekadar menata karya di dinding galeri, melainkan merawat ingatan kolektif dan membuka percakapan baru bagi publik.'],
                    ['type' => 'paragraph', 'text' => 'Selain diskusi panel, para peserta simposium juga diajak meninjau pameran Biennale Seni Rupa Nusantara 2026 di Galeri Utama INSBUD serta berdialog langsung dengan mahasiswa Program Studi Seni Rupa Murni dan Desain Komunikasi Visual. Hasil rumusan simposium akan diterbitkan dalam edisi khusus E-Jurnal Seni Nusantara pada awal tahun 2027.'],
                ],
            ],
            [
                'title' => 'Film Dokumenter Mahasiswa Raih Penghargaan Festival Asia',
                'slug' => 'film-dokumenter-mahasiswa-raih-penghargaan-festival-asia',
                'type' => 'berita',
                'category' => 'Prestasi',
                'image' => 'berita_2.jpg',
                'excerpt' => 'Karya dokumenter pendek Prodi Film dan Televisi terpilih sebagai film terbaik kategori pelajar internasional.',
                'published_at' => '2026-12-14',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Film dokumenter pendek berjudul "Fajar di Pesisir Selatan" karya Bagas Prasetyo, mahasiswa Program Studi Film dan Televisi, meraih penghargaan Film Terbaik kategori pelajar pada Festival Film Asia di Busan, Korea Selatan.'],
                    ['type' => 'paragraph', 'text' => 'Film berdurasi 18 menit tersebut merekam keseharian nelayan di pesisir selatan Yogyakarta selama satu siklus pasang. Juri memuji kepekaan sinematografi dan kesabaran pendekatan dokumenter yang diusung tim.'],
                    ['type' => 'paragraph', 'text' => 'Kepala Program Studi Film dan Televisi menyampaikan bahwa capaian ini merupakan hasil kolaborasi lintas mata kuliah, mulai dari riset, penulisan, produksi, hingga pascaproduksi. Karya tersebut juga dapat disaksikan melalui program pemutaran di kampus pada awal semester depan.'],
                ],
            ],
            [
                'title' => 'Lokakarya Gamelan & Musik Kamar Lahirkan Repertoar Baru',
                'slug' => 'lokakarya-gamelan-musik-kamar-lahirkan-repertoar-baru',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'image' => 'berita_3.jpg',
                'excerpt' => 'Kolaborasi komposer muda Prodi Karawitan dan Seni Musik mengeksplorasi laras pelog bersama kuartet gesek.',
                'published_at' => '2026-12-09',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Lokakarya gamelan dan musik kamar yang berlangsung selama lima hari di Laboratorium Musik INSBUD menghasilkan tiga repertoar baru. Program ini mempertemukan mahasiswa Seni Karawitan dengan pemain kuartet gesek dari komunitas musik kontemporer Yogyakarta.'],
                    ['type' => 'paragraph', 'text' => 'Para peserta bekerja dengan laras pelog dan slendro, lalu menerjemahkannya ke dalam notasi musik kamar. Hasil lokakarya dipresentasikan dalam konser terbuka di Teater Arena dan mendapat respons positif dari penonton.'],
                    ['type' => 'paragraph', 'text' => 'Repertoar baru tersebut akan menjadi bagian dari mata kuliah komposisi dan aransemen pada semester genap, sekaligus direkam dalam album dokumentasi program studi.'],
                ],
            ],
            [
                'title' => 'Pameran Tugas Akhir DKV Angkat Riset Aksara Daerah',
                'slug' => 'pameran-tugas-akhir-dkv-riset-aksara-daerah',
                'type' => 'berita',
                'category' => 'Pameran',
                'image' => 'berita_4.jpg',
                'excerpt' => 'Sebanyak 64 karya desain grafis dan perancangan huruf dipamerkan selama dua pekan di Galeri Utama.',
                'published_at' => '2026-12-02',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Program Studi Desain Komunikasi Visual membuka pameran tugas akhir bertajuk "Aksara yang Bicara" di Galeri Utama INSBUD. Pameran menampilkan 64 karya mahasiswa yang berangkat dari riset aksara dan bahasa daerah di berbagai wilayah Nusantara.'],
                    ['type' => 'paragraph', 'text' => 'Karya-karya tersebut mencakup perancangan huruf, identitas visual, poster, buku, hingga media digital. Setiap proyek dipamerkan bersama buku proses yang mendokumentasikan riset lapangan dan iterasi desain.'],
                    ['type' => 'paragraph', 'text' => 'Pameran terbuka untuk umum hingga 16 Desember 2026. Pengunjung dapat mengikuti sesi diskusi bersama perancang setiap hari Sabtu pukul 10.00 WIB.'],
                ],
            ],
            [
                'title' => 'INSBUD Jalin Kerja Sama Residensi dengan Tiga Galeri Mitra',
                'slug' => 'insbud-jalin-kerja-sama-residensi-tiga-galeri-mitra',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'image' => 'berita_5.jpg',
                'excerpt' => 'Program pertukaran perupa muda membuka kesempatan berkarya selama tiga bulan di Yogyakarta, Bali, dan Bandung.',
                'published_at' => '2026-11-25',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'INSBUD menandatangani nota kesepahaman dengan tiga galeri mitra di Yogyakarta, Bali, dan Bandung untuk menyelenggarakan program residensi seniman muda. Program ini terbuka bagi mahasiswa tingkat akhir dan alumni yang telah lulus dalam lima tahun terakhir.'],
                    ['type' => 'paragraph', 'text' => 'Setiap peserta akan menjalani residensi selama tiga bulan, bekerja di studio mitra, dan menyiapkan presentasi karya terbuka di akhir program. Biaya hunian, bahan kerja, dan pendampingan kurator ditanggung bersama oleh institusi dan galeri mitra.'],
                    ['type' => 'paragraph', 'text' => 'Pendaftaran gelombang pertama dibuka mulai Januari 2027 melalui portal akademik. Seleksi dilakukan berdasarkan portofolio dan proposal proyek yang dikirimkan.'],
                ],
            ],
            [
                'title' => 'Malam Apresiasi Tari Nusantara Sambut Delegasi Budaya',
                'slug' => 'malam-apresiasi-tari-nusantara-sambut-delegasi-budaya',
                'type' => 'berita',
                'category' => 'Seni Pertunjukan',
                'image' => 'hero_slide_2.jpg',
                'excerpt' => 'Teater Arena Kampus dipadati ratusan penonton dalam pementasan lima repertoar tari tradisi dan kontemporer.',
                'published_at' => '2026-11-19',
                'author' => 'Tim Humas INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Teater Arena Kampus INSBUD menjadi tuan rumah Malam Apresiasi Tari Nusantara yang digelar untuk menyambut delegasi budaya dari lima negara. Acara menampilkan lima repertoar tari tradisi dan kontemporer karya mahasiswa serta dosen.'],
                    ['type' => 'paragraph', 'text' => 'Pertunjukan dibuka dengan tari penyambutan dari Nusa Tenggara Timur, dilanjutkan komposisi kontemporer yang menggabungkan gerak tari dengan musik gamelan secara langsung. Penonton memberikan apresiasi hangat pada setiap babak.'],
                    ['type' => 'paragraph', 'text' => 'Delegasi budaya juga berkesempatan mengikuti lokakarya singkat gerak dan pola lantai bersama mahasiswa Seni Tari Nusantara keesokan harinya. Kegiatan ini menjadi bagian dari program diplomasi budaya kampus.'],
                ],
            ],
            [
                'title' => 'Pendaftaran Seleksi Portofolio Jalur Prestasi 2027',
                'slug' => 'pendaftaran-seleksi-portofolio-jalur-prestasi-2027',
                'type' => 'pengumuman',
                'category' => 'Penerimaan',
                'image' => 'berita_4.jpg',
                'excerpt' => 'Pendaftaran jalur prestasi seni dan akademik dibuka hingga 28 Februari 2027 melalui portal PMB.',
                'published_at' => '2026-12-20',
                'expired_at' => '2027-02-28',
                'author' => 'Panitia PMB INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Pendaftaran Seleksi Portofolio Jalur Prestasi 2027 dibuka mulai 20 Desember 2026 hingga 28 Februari 2027. Calon mahasiswa dapat mendaftar melalui portal Penerimaan Mahasiswa Baru dengan mengunggah portofolio karya dan dokumen pendukung.'],
                    ['type' => 'paragraph', 'text' => 'Portofolio dapat berisi karya seni rupa, desain, fotografi, film pendek, rekaman musik, atau dokumentasi pertunjukan. Tahapan seleksi meliputi penilaian berkas, wawancara daring, dan presentasi karya bagi peserta yang lolos.'],
                ],
            ],
            [
                'title' => 'Jadwal Unggah Karya Tugas Akhir Semester Gasal',
                'slug' => 'jadwal-unggah-karya-tugas-akhir-semester-gasal',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'image' => 'berita_2.jpg',
                'excerpt' => 'Mahasiswa tingkat akhir diimbau mengunggah karya tugas akhir ke portal paling lambat 15 Januari 2027.',
                'published_at' => '2026-12-15',
                'expired_at' => '2027-01-15',
                'author' => 'Bagian Akademik INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Seluruh mahasiswa tingkat akhir yang menempuh tugas akhir semester gasal diimbau mengunggah karya akhir, katalog, dan lembar pengesahan ke portal akademik paling lambat 15 Januari 2027 pukul 23.59 WIB.'],
                    ['type' => 'paragraph', 'text' => 'Berkas gambar disarankan beresolusi tinggi dengan ukuran maksimal 2 MB per berkas. Kendala teknis dapat dilaporkan ke helpdesk akademik pada jam kerja.'],
                ],
            ],
            [
                'title' => 'Beasiswa Residensi Seniman Muda Yayasan Nusantara',
                'slug' => 'beasiswa-residensi-seniman-muda-yayasan-nusantara',
                'type' => 'pengumuman',
                'category' => 'Beasiswa',
                'image' => 'berita_3.jpg',
                'excerpt' => 'Tersedia lima kuota residensi tiga bulan bagi mahasiswa dan alumni dengan dukungan biaya penuh.',
                'published_at' => '2026-12-10',
                'expired_at' => '2026-12-31',
                'author' => 'Bagian Kemahasiswaan INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Yayasan Nusantara membuka lima kuota Beasiswa Residensi Seniman Muda bagi mahasiswa tingkat akhir dan alumni INSBUD. Program ini mencakup biaya hidup, bahan karya, dan pendampingan kurator selama tiga bulan.'],
                    ['type' => 'paragraph', 'text' => 'Berkas pendaftaran terdiri atas portofolio, proposal proyek, dan surat rekomendasi dosen. Batas akhir pengumpulan berkas adalah 31 Desember 2026.'],
                ],
            ],
            [
                'title' => 'Jam Kunjungan Galeri Selama Libur Natal & Tahun Baru',
                'slug' => 'jam-kunjungan-galeri-selama-libur-natal-tahun-baru',
                'type' => 'pengumuman',
                'category' => 'Layanan',
                'image' => 'berita_1.jpg',
                'excerpt' => 'Galeri Utama tetap buka dengan jam kunjungan khusus selama periode libur akhir tahun 2026.',
                'published_at' => '2026-12-05',
                'expired_at' => '2027-01-05',
                'author' => 'Pengelola Galeri INSBUD',
                'content' => [
                    ['type' => 'paragraph', 'text' => 'Selama periode libur Natal dan Tahun Baru, Galeri Utama INSBUD tetap dibuka untuk umum dengan jam kunjungan khusus pukul 10.00–16.00 WIB, kecuali pada 25 Desember 2026 dan 1 Januari 2027.'],
                    ['type' => 'paragraph', 'text' => 'Pengunjung diimbau mengikuti protokol kunjungan dan menjaga ketenangan ruang pamer. Tur kuratorial terjadwal tersedia setiap Sabtu pukul 11.00 WIB.'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function preparedPosts(): array
    {
        $today = CarbonImmutable::today();

        return collect($this->postsData())
            ->filter(function (array $post) use ($today): bool {
                if ($post['type'] !== 'pengumuman' || ! isset($post['expired_at'])) {
                    return true;
                }

                return $today->lessThanOrEqualTo(CarbonImmutable::parse($post['expired_at'])->startOfDay());
            })
            ->map(function (array $post): array {
                $published = CarbonImmutable::parse($post['published_at']);

                return [
                    ...$post,
                    'image_url' => asset('images/'.$post['image']),
                    'published_label' => $published->locale('id')->translatedFormat('j F Y'),
                    'published_short' => $published->locale('id')->translatedFormat('j M Y'),
                    'expired_label' => isset($post['expired_at'])
                        ? CarbonImmutable::parse($post['expired_at'])->locale('id')->translatedFormat('j F Y')
                        : null,
                ];
            })
            ->sortByDesc('published_at')
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function preparedArtworks(): array
    {
        return collect($this->artworks())
            ->map(fn (array $artwork): array => [
                ...$artwork,
                'image_url' => asset('images/'.$artwork['image']),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function preparedExhibitions(): array
    {
        $today = CarbonImmutable::today();

        return collect($this->exhibitionsData())
            ->map(function (array $exhibition) use ($today): array {
                $start = CarbonImmutable::parse($exhibition['start_date'])->startOfDay();
                $end = CarbonImmutable::parse($exhibition['end_date'])->startOfDay();

                $status = match (true) {
                    $today->lessThan($start) => 'akan-datang',
                    $today->greaterThan($end) => 'selesai',
                    default => 'berlangsung',
                };

                return [
                    ...$exhibition,
                    'poster_url' => asset('images/'.$exhibition['poster']),
                    'status' => $status,
                    'status_label' => self::EXHIBITION_STATUS_LABELS[$status],
                    'date_range' => $start->locale('id')->translatedFormat('j M Y').' – '.$end->locale('id')->translatedFormat('j M Y'),
                ];
            })
            ->values()
            ->all();
    }

    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $lastPage = max(1, (int) ceil($items->count() / $perPage));
        $page = min(max(1, $request->integer('page', 1)), $lastPage);

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );
    }
}
