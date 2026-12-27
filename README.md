# Portal INSBUD - Galeri Karya dan Agenda Pameran

Portal web **Institut Seni dan Budaya Nusantara (INSBUD)**, institusi fiktif untuk keperluan UAS Praktik Web (Ujian Berbasis Proyek), **Project No. 7**, dengan modul khusus **Galeri Karya** dan **Agenda Pameran**.

| | |
|---|---|
| Website (online) | https://portal-senibudaya-07.vercel.app/ |
| Kode sumber      | https://github.com/nndd-pixel/portal-SBU |
| Video demo       | https://youtu.be/Hyao4Ct80XM    |

## Identitas

- Nama: Nanda Novianty Fitria
- NIM: C050425016
- Kelas: SIKC 3B
- Program Studi: D4 Sistem Informasi Kota Cerdas
- Jurusan: Teknik Elektro, Politeknik Negeri Banjarmasin (POLIBAN)

## Fitur

**Halaman publik**
- Beranda, profil, program, berita, dan pengumuman
- Galeri Karya: filter kategori, pencarian, dan lightbox
- Agenda Pameran: tab Berlangsung, Akan Datang, dan Selesai berdasarkan tanggal hari ini, beserta daftar karya tiap pameran
- Tampilan responsif (diuji sampai lebar 360 px)

**Panel admin**
- Login dengan pembatasan 5 kali gagal
- CRUD berita, pengumuman, karya, pameran, dan pengguna
- Upload gambar ke Supabase Storage
- Validasi input dengan Form Request

**Hak akses**

| Peran | Akses |
|---|---|
| Admin | Semua modul |
| Editor | Hanya berita dan pengumuman. Modul lain mengembalikan **403 Forbidden** |

## Teknologi

- Laravel 13 (PHP 8.3), Blade
- Tailwind CSS 4 dan Alpine.js (via Vite)
- MySQL 8 (lokal), PostgreSQL Supabase (online)
- Supabase Storage (S3 driver)
- Deployment: Vercel (container FrankenPHP)

Daftar lengkap pustaka ada di [`libraries.txt`](libraries.txt).

## Struktur data modul khusus

- `artworks`: data karya
- `exhibitions`: data pameran
- `artwork_exhibition`: tabel pivot (satu karya bisa tampil di banyak pameran)

## Menjalankan secara lokal

Prasyarat: PHP 8.3, Composer, Node.js, MySQL (misalnya lewat Laragon).

```bash
git clone https://github.com/nndd-pixel/portal-SBU.git
cd portal-SBU

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (`DB_*`), lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Untuk mode pengembangan: `composer run dev`.

Untuk menyimpan gambar di Supabase Storage, isi variabel `FILESYSTEM_DISK=s3` dan `AWS_*` di `.env` sesuai bucket kamu. **Jangan pernah commit file `.env`.**

## Menjalankan test

```bash
php artisan test
```

## Akun uji

Akun admin dan editor untuk penilaian dikirim terpisah melalui Edlink, tidak dicantumkan di repositori ini.

## Dokumen proyek

- `docs/PRD.md`: kebutuhan produk
- `docs/prompt-desain.md`: prompt desain Google Stitch
- `AGENTS.md`: aturan proyek untuk AI agent
- `design/DESIGN.md`: panduan desain (warna, tipografi)