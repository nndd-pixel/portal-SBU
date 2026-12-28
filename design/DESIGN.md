# DESIGN.md: Portal INSBUD (Institut Seni dan Budaya Nusantara)

Sumber kebenaran visual: proyek Stitch **Portal Web INSBUD** (`projects/6166164712055511596`), selaras dengan [docs/PRD.md](../docs/PRD.md) dan [docs/prompt-desain.md](../docs/prompt-desain.md).
Acuan implementasi: Laravel 13, Blade, Tailwind CSS, dan Alpine.js (dimuat lewat Vite, bukan CDN).

## 1. Prinsip Desain
- Artistik namun resmi; gambar karya menjadi pusat perhatian dengan banyak ruang kosong.
- Satu sistem desain dan komponen untuk halaman publik maupun panel admin.
- Mobile-first: rapi pada lebar 360 px dan 1366 px tanpa scroll horizontal.
- Seluruh teks antarmuka berbahasa Indonesia.

## 2. Warna

| Token Tailwind | Hex | Penggunaan |
|---|---|---|
| `ink` | `#1C1917` | Navbar, footer, sidebar admin, tombol utama, judul |
| `on-ink` | `#FFFFFF` | Teks dan ikon di atas `ink` |
| `ink-700` | `#44403C` | Hover tombol utama, border elemen gelap |
| `accent` | `#C2410C` | Aksen utama, tombol aksen, tautan aktif, garis judul, focus ring |
| `on-accent` | `#FFFFFF` | Teks dan ikon di atas `accent` |
| `accent-700` | `#9A3412` | Hover tombol aksen, teks badge akreditasi |
| `accent-light` | `#FB923C` | Hover tautan di footer/latar gelap |
| `gold` | `#B7791F` | Aksen sekunder, badge "Pilihan", bintang |
| `bg` | `#FAF7F2` | Latar halaman (krem lembut) |
| `on-bg` | `#1C1917` | Teks utama di atas `bg` |
| `surface` | `#FFFFFF` | Kartu, form, tombol sekunder, baris tabel |
| `on-surface` | `#292524` | Teks di atas `surface` |
| `sand` | `#F1EBE1` | Latar bagian selang-seling, header tabel, lingkaran ikon prodi, latar login |
| `on-sand` | `#1C1917` | Teks di atas `sand` |
| `border` | `#E7E0D5` | Garis kartu, tabel, pemisah daftar, border input |
| `text` | `#292524` | Teks isi |
| `text-muted` | `#6B645F` | Teks sekunder, tanggal, nama seniman, label muted |
| `success` | `#15803D` | Status terbit, alert sukses |
| `warning` | `#B45309` | Status peringatan |
| `danger` | `#B91C1C` | Error validasi, aksi hapus |
| `info` | `#1D4ED8` | Informasi, aksi ubah |
| `status-ongoing-bg` | `#DCFCE7` | Latar badge pameran "Berlangsung" |
| `status-ongoing-text` | `#166534` | Teks badge pameran "Berlangsung" |
| `status-upcoming-bg` | `#FEF3C7` | Latar badge pameran "Akan Datang" |
| `status-upcoming-text` | `#92400E` | Teks badge pameran "Akan Datang" |
| `status-ended-bg` | `#E7E5E4` | Latar badge pameran "Selesai" |
| `status-ended-text` | `#44403C` | Teks badge pameran "Selesai" |

Kontras: teks putih di atas `ink` dan `accent`, serta teks `ink`/`text-muted` (`#6B645F`) di atas `bg` dan `sand`, memenuhi standar keterbacaan WCAG AA.

> Catatan pembaruan dari Stitch: `text-muted` disempurnakan dari `#78716C` menjadi `#6B645F` untuk kontras lebih kuat, serta ditambahkan token `on-*` dan `status-*`.

## 3. Tipografi

| Peran | Font | Cadangan | Bobot |
|---|---|---|---|
| Judul (`font-hero`, `font-headline`) | Playfair Display | Georgia, serif | 600, 700 (serta 400 italic untuk kutipan) |
| Isi dan antarmuka (`font-body`, `font-label`) | Inter | system-ui, sans-serif | 400, 500, 600 |

Saat implementasi Laravel, muat font lewat Vite menggunakan paket `@fontsource/playfair-display` dan `@fontsource/inter` (bukan Google Fonts CDN).

| Token Tailwind | Ukuran | Tinggi baris | Bobot | Penggunaan |
|---|---|---|---|---|
| `hero` | 56 px | 1.15 | 700 | Judul hero desktop |
| `hero-mobile` | 32 px | 1.15 | 700 | Judul hero mobile |
| `headline-lg` | 40 px | 1.2 | 700 | H1 halaman desktop |
| `headline-lg-mobile` | 30 px | 1.2 | 700 | H1 halaman mobile |
| `headline-md` | 32 px | 1.25 | 700 | H2 judul bagian desktop |
| `headline-md-mobile` | 26 px | 1.25 | 700 | H2 judul bagian mobile |
| `headline-sm` | 20 px | 1.35 | 600 | H3 judul kartu desktop |
| `headline-sm-mobile` | 18 px | 1.35 | 600 | H3 judul kartu mobile |
| `body-md` | 16 px | 1.7 | 400 | Teks paragraf utama |
| `body-sm` | 14 px | 1.5 | 400 | Teks sekunder, isi kartu, tabel |
| `label-lg` | 14 px | 1.4 | 600 | Label tombol, tautan aksi |
| `label-sm` | 12 px | 1.4 | 500 | Badge, tanggal, metadata |

Aturan tipografi:
- Judul bagian (H2, serif) disertai garis pendek `accent` berukuran `48 × 3 px` (`w-12 h-[3px] bg-accent mt-3`) di bawahnya.
- Judul karya pada kartu memakai Playfair Display, nama seniman memakai Inter `text-muted`.

## 4. Jarak, Tata Letak, dan Token Bentuk

### Skala Jarak (`spacing`)
Basis kelipatan 4 px: `4, 8, 12, 16, 24, 32, 48, 64, 96` px.

| Token | Nilai | Penggunaan umum |
|---|---|---|
| `gutter-xs` | `4px` | Jarak mikro antar label |
| `gutter-sm` | `8px` | Jarak ikon dan teks, gap rapat |
| `gutter-md` | `12px` | Padding kompak, gap antar item |
| `gutter-base` | `16px` | Padding samping mobile, gap masonry galeri |
| `gutter-lg` | `24px` | Padding samping desktop, gap grid, padding konten admin |
| `gutter-xl` | `32px` | Jarak antar blok dalam bagian |
| `section-sm` | `48px` | Padding vertikal bagian kompak |
| `section-md` | `64px` | Jarak antarbagian beranda mobile |
| `section-lg` | `96px` | Jarak antarbagian beranda desktop |

### Tata Letak
- **Kontainer**: `max-w-[1200px]` dengan padding samping `16px` (mobile) dan `24px` (desktop).
- **Latar beranda**: berselang-seling antara `bg` (`#FAF7F2`) dan `sand` (`#F1EBE1`).
- **Grid umum**: 1 kolom (`< 640px`), 2 kolom (`640–1023px`), 3–4 kolom (`≥ 1024px`), gap `24px`.
- **Grid galeri karya**: masonry (CSS columns) 2 kolom (mobile), 3 kolom (desktop), gap `16px`.
- **Breakpoint**: `sm` 640 px, `md` 768 px, `lg` 1024 px, `xl` 1280 px.

### Sudut (`borderRadius`), Bayangan, dan Transisi
- **Sudut**: `rounded-sm` (`4px`) untuk gambar karya & input; `rounded` (`8px`) untuk kartu & tombol; `rounded-full` (`9999px`) untuk avatar, chip filter, dan badge.
- **Bayangan kartu**:
  - Default: `0 1px 2px rgba(28, 25, 23, 0.08)` (`shadow-[0_1px_2px_rgba(28,25,23,0.08)]`)
  - Hover: `0 10px 28px rgba(28, 25, 23, 0.14)` (`shadow-[0_10px_28px_rgba(28,25,23,0.14)]`)
- **Transisi**: `duration-state-change` (`200ms`), `delay: 0ms`, `ease-state-change` (`ease-out`). Hormati `prefers-reduced-motion`.

Konfigurasi Tailwind lengkap hasil ekspor Stitch tersimpan di [tailwind.config.js](./tailwind.config.js).

## 5. Komponen Sistem Desain

Implementasi kanonis potongan komponen tersimpan di folder `design/components/`:
- **Tombol** → [components/button.html](./components/button.html): `button-primary`, `button-accent`, `button-secondary`, `button-primary-disabled`, `button-icon`, `button-with-icon`
- **Badge** → [components/badge.html](./components/badge.html): `badge-status-ongoing`, `badge-status-upcoming`, `badge-status-ended`, `badge-featured`, `badge-accreditation`
- **Kartu** → [components/card.html](./components/card.html): `card-elevated` (berita), `card-interactive` (karya), `card-action` (program studi)
- **Tipografi** → [components/typography.html](./components/typography.html): `typography-display`, `typography-section-heading`, `typography-body`, `typography-label`

### 5.1 Komponen Publik
- **Navbar**: tinggi `72px` (`h-[72px]`), latar `bg`, sticky, garis bawah `border`. Kiri logo "INSBUD", tengah menu (Beranda, Profil, Program Studi, Fasilitas, Galeri, Pameran, Berita, Pengumuman), kanan ikon pencarian. Item aktif teks `accent` dengan garis bawah `2px`. Mobile: menu hamburger membuka panel navigasi (Alpine.js).
- **Hero slider**: tinggi `600px` (desktop) / `440px` (mobile), foto penuh dengan gradasi gelap `ink` dari kiri ke transparan, judul serif putih, subjudul, tombol aksen, panah kiri/kanan, indikator titik (aktif `accent`), ganti otomatis tiap 6 detik (jeda saat hover).
- **Tombol**: tinggi sentuh minimal `44px` (`min-h-[44px]`), sudut `8px`, focus ring `2px accent` dengan offset. Varian: Utama (`ink`), Aksen (`accent`), Sekunder (`surface` + border `ink`), Bahaya (`danger`), dan Nonaktif (`opacity-50`).
- **Sambutan pimpinan**: dua kolom — foto rasio `4:5` dengan bingkai aksen `accent` bergeser `12px`, teks sambutan (kalimat pembuka berkarakter serif), nama dan jabatan pimpinan di bawah.
- **Kartu karya (galeri)**: gambar rasio asli tanpa bingkai luar, sudut `4px`, `loading="lazy"`. Hover menampilkan lapisan gelap `ink/55`, judul serif putih, nama seniman, dan ikon perbesar. Di mobile, judul & seniman tampil di bawah gambar. Karya pilihan memiliki badge `gold` "Pilihan" di kiri atas.
- **Chip filter kategori**: tinggi `36px`, sudut penuh (`rounded-full`), bingkai `border`; status aktif berlatar `ink` teks putih; dapat digulir horizontal di mobile.
- **Lightbox galeri**: dialog lapisan `ink/92`, gambar di tengah (maks 80% tinggi layar, `object-contain`), panel info (judul serif, seniman, tahun, medium), tombol "Lihat Detail", tombol tutup kanan atas, navigasi kiri/kanan, tutup dengan `Esc`, fokus terjebak (Alpine.js).
- **Halaman detail karya**: dua kolom — gambar besar (7/12) dan info (5/12) berisi label kategori, H1 serif, seniman, tabel metadata dua kolom bergaris (tahun, medium, dimensi), deskripsi. Di bawahnya: "Dipamerkan di" (kartu pameran) dan "Karya lain" (4 kartu).
- **Tab pameran**: tiga tab ("Sedang Berlangsung", "Akan Datang", "Selesai") dengan jumlah item dalam kurung dan garis bawah `accent` pada tab aktif.
- **Kartu pameran**: poster rasio `3:4` di atas, badge status di sudut poster, diikuti rentang tanggal (muted), judul serif, dan lokasi dengan ikon pin. Pameran selesai memakai opasitas poster `70%`.
- **Kartu berita**: gambar `16:9`, padding `20px` (`p-5`), tanggal muted, judul H3 (maks 2 baris), ringkasan (maks 3 baris), tautan "Baca selengkapnya" berwarna `accent`.
- **Daftar pengumuman**: ditempatkan di kolom kanan (`<aside>`) berdampingan dengan berita (rasio 2:1); ikon megafon, judul (maks 2 baris), tanggal muted, pemisah garis `border`.
- **Kartu program studi**: ikon dalam lingkaran `sand` (`w-12 h-12`), nama (H3), jenjang & fakultas, badge akreditasi (`bg-sand text-accent-700`).
- **Kartu fasilitas**: foto rasio `4:3`, nama di atas gradasi gelap bagian bawah dengan teks putih.
- **Kartu testimoni**: foto bulat `64px`, nama tebal, status muted, kutipan miring, tanda petik serif besar warna `accent`, navigasi slider dengan titik indikator.
- **Paginasi**: tombol angka `40px`; aktif berlatar `ink` teks putih; tombol sebelumnya/berikutnya berbingkai.
- **Footer**: latar `ink`, teks putih; tautan putih 70% dengan hover `accent-light` (`#FB923C`). Kolom: identitas & alamat, tautan cepat, Sistem Informasi (`site_links`), media sosial. Baris bawah hak cipta dengan pemisah putih 15%.

### 5.2 Komponen Admin
- **Layout admin**: sidebar kiri lebar `256px` berlatar `ink` teks putih; menu aktif berlatar putih 10% dengan garis kiri `accent` `4px`. Header tinggi `64px` (judul halaman, nama & peran pengguna, tombol Keluar). Mobile: sidebar menjadi laci (drawer). Area isi berlatar `bg` dengan padding `24px`. Role `editor` hanya melihat Dashboard, Berita, dan Pengumuman.
- **Kartu ringkasan dashboard**: 5 kartu sebaris di desktop (berita, pengumuman, prodi, karya, pameran) dengan ikon, angka besar `30px`, dan label muted; diikuti daftar 5 aktivitas terbaru.
- **Tabel CRUD**: header latar `sand` teks `ink` tebal; baris putih, garis `border`, hover `bg`; kolom gambar berupa miniatur `48px`; aksi ubah (`info`) dan hapus (`danger`). Di atas tabel: kolom pencarian (kiri) dan tombol "Tambah" (kanan); di bawah: paginasi 10 per halaman. Mobile: scroll horizontal.
- **Form**: label di atas input, tinggi input `44px`, border `border`, fokus border `accent`. Error validasi di bawah input berwarna `danger` dengan bingkai merah. Unggah gambar berupa area tarik-letak putus-putus dengan pratinjau (maks 2 MB, jpg/png/webp).
- **Pemilih karya (form pameran)**: pencarian, daftar kotak centang dengan miniatur gambar, judul, seniman, serta penghitung "N karya dipilih".
- **Alert**: bilah berikon dengan latar warna 10% dan garis kiri `4px`, dapat ditutup atau hilang otomatis dalam 5 detik.
- **Dialog hapus**: modal tengah dengan lapisan gelap 50%, judul "Hapus data?", tombol Batal dan Hapus (`danger`).
- **Login admin**: kartu `400px` di tengah latar `sand`, logo INSBUD, input email & password (tombol tampil/sembunyi), tombol Masuk selebar kartu, keadaan pesan error, tanpa tautan pendaftaran.

## 6. Ikon, Rasio Gambar, dan Aksesibilitas
- **Ikon**: Heroicons outline, `stroke-width="1.5"`, ukuran `20px` atau `24px`.
- **Rasio gambar**: hero `16:9`, berita `16:9`, fasilitas `4:3`, poster pameran `3:4`, foto pimpinan `4:5`, avatar `1:1`, karya mengikuti rasio asli.
- **Penyesuaian gambar**: `object-cover` untuk kartu/banner, `object-contain` di dalam lightbox karya. Selalu sertakan atribut `alt`.
- **Keadaan khusus**: galeri kosong ("Karya tidak ditemukan"), tab pameran kosong ("Belum ada pameran"), halaman `403` ("Akses ditolak"), `404` ("Halaman tidak ditemukan"), skeleton loading saat memuat, serta sembunyikan bagian beranda jika datanya kosong.

## 7. Daftar Halaman yang Diekspor dari Stitch

| Halaman | Berkas HTML | Tangkapan Layar (1366 px) | Catatan |
|---|---|---|---|
| Beranda | [beranda.html](./beranda.html) | [beranda.webp](./screenshots/beranda.webp) | 8 bagian + sidebar pengumuman |
| Galeri Karya | [galeri-karya.html](./galeri-karya.html) | [galeri-karya.webp](./screenshots/galeri-karya.webp) | Termasuk chip filter, masonry, dan lightbox |
| Detail Karya | [detail-karya.html](./detail-karya.html) | [detail-karya.webp](./screenshots/detail-karya.webp) | Metadata 2 kolom, "Dipamerkan di", "Karya lain" |
| Agenda Pameran | [agenda-pameran.html](./agenda-pameran.html) | [agenda-pameran.webp](./screenshots/agenda-pameran.webp) | Tab status, kartu poster, keadaan kosong |
| Daftar Berita | [daftar-berita.html](./daftar-berita.html) | [daftar-berita.webp](./screenshots/daftar-berita.webp) | Pencarian, grid kartu berita, paginasi |
| Detail Berita | [detail-berita.html](./detail-berita.html) | [detail-berita.webp](./screenshots/detail-berita.webp) | Artikel lengkap & berita terkait |
| Login Admin | [admin-login.html](./admin-login.html) | [admin-login.webp](./screenshots/admin-login.webp) | Tanpa tautan registrasi |
| Dashboard Admin | [admin-dashboard.html](./admin-dashboard.html) | [admin-dashboard.webp](./screenshots/admin-dashboard.webp) | 5 kartu ringkasan & aktivitas terbaru |
| Kelola Karya (Admin) | [admin-kelola-karya.html](./admin-kelola-karya.html) | [admin-kelola-karya.webp](./screenshots/admin-kelola-karya.webp) | Tabel CRUD & form tambah/ubah karya |
| Kelola Pameran (Admin) | [admin-kelola-pameran.html](./admin-kelola-pameran.html) | [admin-kelola-pameran.webp](./screenshots/admin-kelola-pameran.webp) | Tabel CRUD, form, & pemilih karya |

> Catatan berkas referensi: Proyek Stitch memiliki 10 layar HTML desktop (`1366 px`) di atas. Halaman Detail Pameran, Profil (Visi & Misi), Program Studi, Fasilitas, dan Pengumuman belum menjadi layar terpisah di Stitch dan pada tahap Laravel mengikuti pola komponen di dokumen ini serta `docs/PRD.md`.
> Catatan path aset HTML: Path pada 10 berkas HTML di `design/` telah disesuaikan dari struktur internal Stitch menjadi relatif datar (`./tailwind.config.js`, `./images/*.jpg`, dan tautan antar halaman `./*.html`) agar CSS dan navigasi tampil benar saat dibuka langsung. Untuk melihat pratinjau lengkap beserta foto, buka tangkapan layar di `design/screenshots/*.webp`. Saat implementasi Laravel, seluruh gambar akan dikelola melalui `Storage` (`FILESYSTEM_DISK`) dan aset CSS/JS melalui Vite.
