# PRD Portal Institusi Institut Seni dan Budaya Nusantara (INSBUD)

Versi 1.0 · 22 Desember 2026 · Penyusun: Nanda Novianty Fitria (SIKC 3B) · UAS Praktik Web, Project No. 7

Catatan: nama institusi adalah nama studi kasus rekaan dan dapat diganti.

## 1. Latar belakang dan tujuan

INSBUD membutuhkan portal profil resmi sebagai pusat informasi bagi calon mahasiswa, mahasiswa, orang tua, pecinta seni, dan mitra. Selain informasi kampus, portal menjadi etalase karya mahasiswa dan dosen serta pusat informasi pameran. Seluruh konten dikelola admin dan editor lewat panel admin.

Tujuan:
1. Menyajikan profil, program studi, fasilitas, berita, dan pengumuman secara resmi.
2. Memamerkan **galeri karya** secara online dan menginformasikan **agenda pameran**.
3. Memudahkan admin dan editor mengelola konten tanpa mengubah kode.

Ukuran keberhasilan:
- Konten yang disimpan admin tampil di halaman publik.
- Tampilan rapi pada 360 px dan 1366 px.
- Aplikasi berjalan di MySQL (lokal) dan PostgreSQL (Supabase) tanpa mengubah kode.

## 2. Pengguna

| Peran | Siapa | Kebutuhan utama |
|---|---|---|
| Pengunjung | Calon mahasiswa, mahasiswa, orang tua, pecinta seni, mitra | Mencari informasi prodi, melihat karya, mengetahui jadwal pameran |
| Editor | Staf humas | Mengelola berita dan pengumuman saja |
| Admin | Pengelola portal | Mengelola semua konten, galeri, pameran, dan pengguna |

Pengunjung tidak perlu login. Tidak ada registrasi publik.

## 3. Fitur publik

| Kode | Fitur | Kriteria selesai |
|---|---|---|
| P1 | Beranda: navbar, hero slider, sambutan pimpinan, berita, pengumuman, karya pilihan, pameran terdekat, program studi, fasilitas, testimoni, footer | Semua bagian tampil dari data admin; bagian tanpa data disembunyikan, tidak error |
| P2 | Profil: visi dan misi | Perubahan dari admin langsung tampil |
| P3 | Program studi (daftar dan detail) | Slug unik; slug tidak ada menampilkan 404 |
| P4 | Fasilitas | Kartu berisi foto, nama, deskripsi |
| P5 | Berita: daftar berpaginasi (9 per halaman), pencarian, detail | Hanya berita terbit tampil; pencarian tidak peka huruf besar-kecil |
| P6 | Pengumuman | Urut terbaru; yang kedaluwarsa tidak tampil |
| P7 | Footer tautan sistem informasi | Tautan dari `site_links`, terbuka di tab baru |
| P8 | **Galeri karya** (modul khusus) | Lihat 3.1 |
| P9 | **Agenda pameran** (modul khusus) | Lihat 3.2 |

### 3.1 Galeri karya (`/galeri`)

- Grid karya (masonry atau 3–4 kolom) dengan gambar, judul, dan nama seniman; 12 karya per halaman.
- Filter kategori (Lukisan, Patung, Fotografi, Desain, Seni Pertunjukan, Film), pencarian judul atau seniman, dan pengurutan (terbaru, tahun).
- Klik karya membuka lightbox (Alpine.js) dengan gambar besar dan info singkat, serta tautan ke halaman detail `/galeri/{slug}`.
- Detail karya: gambar, judul, seniman, tahun, medium/teknik, dimensi, kategori, deskripsi, dan daftar pameran tempat karya tampil.
- Hanya karya berstatus terbit yang tampil. Slug tidak ada menampilkan 404.
- Karya bertanda "pilihan" tampil di beranda (maks 6).

### 3.2 Agenda pameran (`/pameran`)

- Tab "Sedang berlangsung", "Akan datang", dan "Selesai", dihitung dari tanggal hari ini.
- Kartu pameran: poster, judul, rentang tanggal, lokasi, dan status.
- Detail `/pameran/{slug}`: poster, deskripsi, tanggal, lokasi, dan galeri karya yang dipamerkan.
- Beranda menampilkan 3 pameran terdekat (berlangsung atau akan datang).

## 4. Fitur admin

| Kode | Fitur | Kriteria selesai |
|---|---|---|
| A1 | Login dan logout | Kredensial salah menampilkan error; 5 kali gagal ditahan sementara |
| A2 | Dashboard | Jumlah berita, pengumuman, prodi, karya, pameran; 5 aktivitas terbaru |
| A3 | CRUD hero slider | Judul, gambar, tautan, urutan, status aktif |
| A4 | Sambutan pimpinan | Nama, jabatan, foto, teks |
| A5 | Visi dan misi | Satu halaman yang dapat disunting |
| A6 | CRUD berita | Slug otomatis dan unik, gambar, status draf/terbit |
| A7 | CRUD pengumuman | Tanggal terbit dan tanggal berakhir |
| A8 | CRUD program studi | Nama, jenjang, akreditasi, deskripsi, slug unik |
| A9 | CRUD fasilitas | Nama, deskripsi, foto |
| A10 | CRUD testimoni | Nama, status, isi, foto |
| A11 | CRUD tautan sistem informasi | Label, URL, urutan |
| A12 | **CRUD karya** | Judul, slug unik, seniman, tahun, medium, dimensi, kategori, deskripsi, gambar (wajib, maks 2 MB), status draf/terbit, tanda pilihan |
| A13 | **CRUD pameran** | Judul, slug unik, deskripsi, tanggal mulai dan selesai, lokasi, poster, status; memilih karya yang dipamerkan (banyak karya) |
| A14 | Manajemen pengguna | Tambah, ubah, nonaktifkan, tentukan peran |

Aturan CRUD: tabel berpaginasi (10 per halaman), pencarian, konfirmasi hapus, pesan sukses/gagal, validasi dengan Form Request. Validasi khusus: tanggal selesai pameran tidak boleh lebih awal dari tanggal mulai; tahun karya antara 1900 dan tahun berjalan.

## 5. Hak akses

| Modul | Admin | Editor |
|---|---|---|
| Berita (A6), Pengumuman (A7) | Ya | Ya |
| Semua modul lain (A3–A5, A8–A14) | Ya | Tidak (403) |

Dashboard dibuka keduanya; editor hanya melihat ringkasan berita dan pengumuman.

## 6. Data

| Tabel | Isi utama |
|---|---|
| users | nama, email, password (hash), role (admin/editor), is_active |
| posts | judul, slug, gambar, isi, type (berita/pengumuman), status, published_at, expired_at, user_id |
| pages | key (visi-misi, sambutan), judul, isi, gambar, nama dan jabatan pimpinan |
| study_programs | nama, slug, jenjang, akreditasi, deskripsi, gambar |
| facilities | nama, deskripsi, gambar |
| hero_slides | judul, subjudul, gambar, tautan, urutan, is_active |
| testimonials | nama, status, isi, foto |
| site_links | label, url, urutan |
| **artworks** | judul, slug, seniman, tahun, medium, dimensi, kategori, deskripsi, gambar, is_featured, status |
| **exhibitions** | judul, slug, deskripsi, start_date, end_date, lokasi, poster, status |
| **artwork_exhibition** | artwork_id, exhibition_id (tabel pivot, relasi banyak-ke-banyak) |

Total 10 tabel utama selain users (syarat minimal 4). Akun admin awal dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`. Seeder mengisi minimal 12 karya dan 4 pameran contoh.

## 7. Kebutuhan non-fungsional

- Responsif: 360 px dan 1366 px; menu mobile dengan Alpine.js.
- Keamanan: validasi server, CSRF, password di-hash, throttle login, tanpa kredensial di kode.
- Kinerja: paginasi di semua daftar; gambar maks 2 MB (jpg, png, webp); `loading="lazy"` pada grid galeri.
- Slug unik pada berita, prodi, karya, dan pameran.
- Portabilitas MySQL dan PostgreSQL: Eloquent, tanpa raw SQL; pencarian dengan `whereLike`.
- Gambar lewat Storage dengan disk dari konfigurasi (`public` lokal, `s3` untuk Supabase Storage).
- Teks antarmuka berbahasa Indonesia.

## 8. Teknologi

Laravel 13, Blade, Tailwind CSS, Alpine.js (via Vite, bukan CDN), MySQL 8 lokal, PostgreSQL (Supabase) untuk online, Vercel untuk deployment.

## 9. Di luar lingkup

PMB online, SIAKAD, pembayaran, penjualan karya, komentar dan suka karya, registrasi publik, multi-bahasa.

## 10. Kriteria selesai (uji penerimaan)

| No | Skenario | Hasil |
|---|---|---|
| 1 | Admin menyimpan karya terbit | Tampil di `/galeri` dan, bila pilihan, di beranda |
| 2 | Karya berstatus draf | Tidak tampil di publik |
| 3 | Filter kategori "Lukisan" di galeri | Hanya karya lukisan tampil |
| 4 | Cari "BATIK" (huruf kapital) | Karya berjudul "batik" tetap muncul |
| 5 | Admin menautkan 3 karya ke satu pameran | Detail pameran menampilkan ketiganya; detail tiap karya menampilkan pameran tersebut |
| 6 | Pameran dengan tanggal selesai lebih awal dari mulai | Ditolak dengan pesan validasi |
| 7 | Pameran yang tanggal selesainya kemarin | Muncul di tab "Selesai" |
| 8 | Editor membuka manajemen pengguna, CRUD karya, atau CRUD pameran | 403 |
| 9 | Editor membuka CRUD berita | Berhasil |
| 10 | Login salah 5 kali | Dibatasi sementara |
| 11 | Halaman publik pada 360 px dan 1366 px | Tidak terpotong, tanpa scroll horizontal |
| 12 | `migrate:fresh --seed` di MySQL dan PostgreSQL | Sukses di keduanya |
| 13 | Unggah gambar karya di Vercel | Tersimpan di Supabase Storage dan tetap tampil setelah deploy ulang |

### Feature test minimal (syarat UAS: 5 buah)

1. Editor mendapat 403 pada manajemen pengguna.
2. Editor mendapat 403 pada CRUD karya.
3. Admin dapat membuat karya dan tampil di `/galeri`.
4. Karya draf tidak tampil di halaman publik.
5. Validasi pameran menolak tanggal selesai sebelum tanggal mulai.
6. Halaman `/pameran` mengelompokkan pameran sesuai tanggal.

## 11. Tahapan pengerjaan

1. PRD dan prompt → 2. Desain Stitch (revisi minimal 2 kali) → 3. Ekspor via MCP ke `design/` → 4. Frontend dengan data contoh → 5. Backend (migration, auth, role, CRUD termasuk karya dan pameran) → 6. Migrasi PostgreSQL dan Supabase Storage → 7. Deploy Vercel. Setiap tahap diuji dan di-commit.
