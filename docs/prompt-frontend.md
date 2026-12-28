Baca AGENTS.md, docs/PRD.md, dan folder design/ (termasuk design/DESIGN.md).

Tugas: bangun FRONTEND halaman publik saja.

Halaman:
- Beranda (hero slider, sambutan pimpinan, karya pilihan, pameran terdekat, berita, pengumuman, program studi, fasilitas, testimoni)
- Profil (visi dan misi)
- Program studi (daftar dan detail)
- Fasilitas
- Galeri karya (grid, filter kategori, pencarian, lightbox) dan detail karya
- Pameran (tab Berlangsung, Akan Datang, Selesai) dan detail pameran
- Berita (daftar, pencarian, detail) dan pengumuman

Ketentuan:
- Layout Blade dengan komponen: navbar, footer, card berita, card karya, card pameran, dan judul bagian.
- Tailwind CSS dan Alpine.js (hero slider, menu mobile, lightbox, tab pameran, slider testimoni) melalui Vite, bukan CDN.
- Ikuti design/DESIGN.md dan HTML di design/.
- Data contoh disiapkan di controller (array): minimal 12 karya, 4 pameran dengan tanggal berbeda status, 6 berita. Belum ada migration.
- Teks antarmuka bahasa Indonesia.
- Responsif pada 360 px dan 1366 px, tanpa scroll horizontal.

Tampilkan rencana dulu. Setelah saya setujui, kerjakan, jalankan npm run build, dan periksa semua route. Jangan membuat migration, model, atau fitur admin.
