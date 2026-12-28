Rancang antarmuka web portal resmi Institut Seni dan Budaya Nusantara (INSBUD), seluruh teks dalam bahasa Indonesia. Tampilan web desktop 1366 px, dengan versi mobile 360 px untuk Beranda dan Galeri.

GAYA VISUAL
- Kesan: artistik namun tetap resmi, modern, lapang, seperti galeri seni kontemporer. Banyak ruang kosong, gambar karya menjadi pusat perhatian.
- Warna: hitam tinta hangat (#1C1917) sebagai warna utama, aksen terakota (#C2410C), aksen sekunder emas tua (#B7791F), latar krem lembut (#FAF7F2) dan putih, teks abu-abu gelap (#292524).
- Tipografi: judul memakai serif ekspresif (Playfair Display), isi memakai Inter. Judul besar dan berkarakter.
- Sudut membulat kecil (4-8 px), bayangan tipis, garis halus. Satu gaya ikon garis yang konsisten.
- Gambar contoh: lukisan, patung, fotografi, tari tradisional, ukiran, batik, dan suasana studio. Logo diberi placeholder "INSBUD".
- Komponen dan tipografi konsisten di semua halaman: tombol utama hitam tinta dengan teks putih, tombol aksen terakota, kartu dengan gambar dominan, label kategori berwarna lembut.

HALAMAN YANG DIBUAT

1. Beranda publik (desktop + mobile), urutan bagian:
   - Navbar: logo, menu (Beranda, Profil, Program Studi, Fasilitas, Galeri, Pameran, Berita, Pengumuman), kolom pencarian. Mobile memakai menu hamburger.
   - Hero slider layar penuh dengan foto karya atau kegiatan seni, judul serif besar, subjudul, tombol ajakan ("Jelajahi Galeri"), panah dan indikator titik.
   - Sambutan pimpinan: foto rektor di kiri, teks sambutan di kanan, nama dan jabatan.
   - Karya pilihan: grid 6 karya dengan gambar, judul, dan nama seniman, tombol "Lihat Semua Karya".
   - Pameran terdekat: 3 kartu poster dengan rentang tanggal, lokasi, dan label status (Berlangsung, Akan Datang).
   - Berita terbaru: 3 kartu berita, berdampingan dengan daftar Pengumuman di kolom kanan.
   - Program studi: grid kartu (Seni Rupa, Seni Tari, Seni Musik, Film dan Televisi, Desain Komunikasi Visual, Karawitan) dengan ikon, jenjang, dan akreditasi.
   - Fasilitas: grid foto (studio, galeri, teater, laboratorium musik) dengan nama di atas gambar.
   - Testimoni: slider kartu dengan foto bulat, nama, status (alumni atau mahasiswa), dan kutipan.
   - Footer gelap: logo dan alamat, tautan cepat, kolom "Sistem Informasi", media sosial, hak cipta.

2. Galeri karya: judul halaman, kolom pencarian, filter kategori berbentuk chip (Semua, Lukisan, Patung, Fotografi, Desain, Seni Pertunjukan, Film), menu pengurutan, grid masonry karya, paginasi. Tampilkan juga lightbox: gambar karya besar di tengah, judul, seniman, tahun, medium, dan tombol "Lihat Detail", dengan tombol tutup serta panah sebelumnya/berikutnya.

3. Detail karya: gambar besar di kiri, di kanan judul, nama seniman, tahun, medium/teknik, dimensi, label kategori, deskripsi. Di bawahnya bagian "Dipamerkan di" berisi kartu pameran, dan "Karya lain" berisi 4 karya terkait.

4. Agenda pameran: tab "Sedang Berlangsung", "Akan Datang", "Selesai"; grid kartu poster dengan tanggal, lokasi, dan label status. Tampilkan keadaan kosong "Belum ada pameran".

5. Detail pameran: poster besar, judul, rentang tanggal, lokasi, deskripsi, dan grid karya yang dipamerkan.

6. Daftar dan detail berita: kolom pencarian, grid kartu berita, paginasi; detail berisi gambar utama, judul, tanggal, penulis, isi, dan berita terkait.

7. Login admin: kartu di tengah dengan logo, email, password (tombol tampil/sembunyi), tombol Masuk, dan keadaan pesan error. Tanpa tombol daftar.

8. Dashboard admin: sidebar kiri gelap dengan menu (Dashboard, Hero Slider, Sambutan, Visi Misi, Berita, Pengumuman, Program Studi, Fasilitas, Testimoni, Karya, Pameran, Tautan, Pengguna), header dengan nama pengguna dan tombol keluar. Isi: 5 kartu ringkasan (berita, pengumuman, prodi, karya, pameran) dan daftar aktivitas terbaru.

9. Kelola karya (admin): tabel (gambar kecil, judul, seniman, kategori, status, aksi ubah/hapus), pencarian, tombol "Tambah Karya", paginasi. Sertakan form tambah/ubah karya: judul, seniman, tahun, medium, dimensi, kategori, deskripsi, unggah gambar dengan pratinjau, status, kotak centang "Karya pilihan", serta Simpan dan Batal. Tampilkan contoh pesan validasi dan pesan sukses.

10. Kelola pameran (admin): tabel pameran dan form dengan judul, deskripsi, tanggal mulai dan selesai, lokasi, unggah poster, serta pemilih karya yang dipamerkan (daftar kotak centang dengan miniatur dan pencarian).

CATATAN
- Gunakan satu sistem desain (warna, font, jarak, komponen) yang sama di semua halaman agar mudah diekspor ke DESIGN.md.
- Data contoh realistis dalam bahasa Indonesia (judul karya, nama seniman, nama pameran, tanggal), bukan lorem ipsum.
- Pastikan kontras teks cukup dan tombol nyaman disentuh di mobile.
