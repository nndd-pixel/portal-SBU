# Prompt backend (jalankan satu per satu, uji dan commit tiap tahap)

Sebelum mulai: buat database `portal_institusi` di MySQL dan isi .env (DB_*, ADMIN_EMAIL, ADMIN_PASSWORD, FILESYSTEM_DISK=public).

## Tahap 1: Database

Baca AGENTS.md dan docs/PRD.md. Berdasarkan bagian 6 PRD, buat migration, model, relasi, factory, dan seeder untuk: users (role, is_active), posts (type berita/pengumuman), pages, study_programs, facilities, hero_slides, testimonials, site_links, artworks, exhibitions, dan pivot artwork_exhibition (relasi belongsToMany).
- Slug unik pada posts, study_programs, artworks, exhibitions.
- Seeder: akun admin dari ADMIN_EMAIL dan ADMIN_PASSWORD di .env, satu akun editor, minimal 12 karya, 4 pameran (berlangsung, akan datang, selesai), 6 berita, 3 pengumuman, 6 program studi, 4 fasilitas, 3 testimoni.
- Kode harus berjalan di MySQL dan PostgreSQL: tanpa raw SQL atau fungsi khusus MySQL.
Tampilkan rencana dulu, lalu kerjakan dan jalankan php artisan migrate:fresh --seed.

## Tahap 2: Login dan hak akses

Buat login dan logout untuk admin dan editor, tanpa registrasi publik. Batasi percobaan login (5 kali). Buat middleware dan Policy: admin boleh semua modul; editor hanya berita dan pengumuman, selain itu 403. Menu sidebar admin menyesuaikan peran. Buat feature test:
1. editor mendapat 403 pada manajemen pengguna;
2. editor mendapat 403 pada CRUD karya;
3. admin berhasil membuka CRUD karya.

## Tahap 3: CRUD admin dan modul khusus

Buat CRUD admin sesuai design/ untuk semua modul di bagian 4 PRD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan, pengguna, serta modul khusus karya dan pameran.
- Form Request untuk validasi di server; paginasi 10 per halaman; pencarian memakai whereLike; slug otomatis dan unik.
- Karya: kategori, tahun (1900 sampai tahun berjalan), gambar wajib maks 2 MB, status draf/terbit, tanda pilihan.
- Pameran: tanggal selesai tidak boleh lebih awal dari tanggal mulai; pilih banyak karya yang dipamerkan (sync pada pivot).
- Unggah gambar lewat Storage dengan disk dari konfigurasi, bukan path tetap.
- Konfirmasi sebelum hapus dan pesan sukses/gagal.
Setelah CRUD jadi, ganti data contoh di halaman publik dengan data database: galeri hanya menampilkan karya terbit, halaman pameran mengelompokkan berdasarkan tanggal hari ini.
Tambahkan feature test: karya draf tidak tampil di publik, validasi pameran menolak tanggal terbalik, dan karya terbit tampil di /galeri.

Verifikasi:
```
php artisan migrate:fresh --seed
php artisan storage:link
php artisan test
```
