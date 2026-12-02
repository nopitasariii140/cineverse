# Laporan Praktikum Web Service
## Mengakses API Publik dengan Laravel 12

**Nama:** [Isi nama]  
**NIM:** [Isi NIM]  
**Kelas:** [Isi kelas]  
**Proyek:** CineVerse — TV Series Explorer

### 1. Tujuan
Mengembangkan aplikasi katalog serial TV yang mampu mengambil data publik dari TVmaze melalui HTTP Client Laravel, menampilkan hasil pencarian dan detail serial dengan Blade serta Bootstrap, dan menangani masukan serta kondisi gagal.

### 2. Implementasi
Aplikasi menggunakan dua route GET, yaitu `/` untuk pencarian dan `/serial/{id}` untuk detail. SerialController memvalidasi masukan, mengirim permintaan ke API, memeriksa respons, lalu meneruskan data kepada view. Hasil pencarian berupa daftar yang setiap itemnya memiliki objek show; detail langsung berupa satu objek serial. Aplikasi tidak membutuhkan database karena data diambil dari API. Sesi dan cache dikonfigurasi menggunakan file. Bootstrap 5.3.6 disimpan secara lokal.

### 3. Fitur tambahan
Filter genre membatasi hasil berdasarkan genre serial. Pengguna memilih genre dari daftar yang dibentuk berdasarkan hasil API. Proses menggunakan GET dan tidak mengirim permintaan saat setiap huruf diketik. Data yang tidak tersedia diberi tampilan pengganti. Tautan kembali mempertahankan kata kunci dan filter sebelumnya.

### 4. Hasil pengujian
Isi kolom hasil aktual setelah menjalankan aplikasi pada komputer sendiri. Tabel ini belum menyatakan hasil pengujian lulus.

| No | Skenario | Hasil yang diharapkan | Hasil aktual |
|---|---|---|---|
| 1 | Buka / | Petunjuk pencarian tampil | Belum diuji |
| 2 | Cari office | Kartu serial dari TVmaze tampil | Belum diuji |
| 3 | Cari a | Validasi minimal 2 karakter | Belum diuji |
| 4 | Cari teks acak yang tidak cocok | Pesan serial tidak ditemukan | Belum diuji |
| 5 | Buka /serial/526 | Detail serial sesuai ID | Belum diuji |
| 6 | Buka /serial/0 | 404 jika ID tidak ada pada TVmaze | Belum diuji |
| 7 | Buka /serial/abc | 404 dari route | Belum diuji |
| 8 | Matikan internet, cari judul baru | Pesan koneksi gagal | Belum diuji |
| 9 | Filter genre pada hasil office | Kartu hanya memuat genre terpilih | Belum diuji |
| 10 | Ubah lebar browser ke layar kecil | Kartu dan form tetap responsif | Belum diuji |

### 5. Bukti tangkapan layar
- [Tempel screenshot halaman utama.]
- [Tempel screenshot hasil pencarian pada laptop.]
- [Tempel screenshot hasil pencarian pada layar kecil (DevTools).]
- [Tempel screenshot validasi satu karakter.]
- [Tempel screenshot detail serial.]
- [Tempel screenshot kondisi kosong dan gangguan koneksi.]
- [Tempel screenshot filter genre dan footer atribusi.]

### 6. Pertanyaan diskusi
1. Mengapa q pada form harus sama dengan q pada controller? Karena atribut name pada form menentukan nama parameter GET yang dibaca controller. Jika berbeda, controller tidak menerima kata kunci yang dimaksud.
2. Mengapa JSON pencarian memerlukan show sebelum name? Karena data pencarian berbentuk daftar item berisi score dan objek show, sedangkan name berada di dalam objek show. Controller CineVerse memetakan item tersebut menjadi daftar objek show sebelum mengirimnya ke Blade.
3. Apa perbedaan daftar kosong dan kegagalan jaringan? Daftar kosong adalah respons API yang berhasil tetapi tidak memiliki kecocokan, sedangkan kegagalan jaringan berarti aplikasi tidak berhasil menerima respons karena gangguan koneksi atau waktu tunggu.

### 7. Kesimpulan
Implementasi menunjukkan rancangan alur akses API publik dari browser, Laravel, hingga TVmaze dan kembali ke halaman Blade. Validasi input dan penanganan kondisi gagal disiapkan agar pengguna mendapatkan informasi yang sesuai. Keberhasilan implementasi harus dikonfirmasi melalui hasil pengujian aktual di atas.

**Kontribusi anggota (jika berkelompok):** [Isi sesuai pekerjaan yang dilakukan.]
