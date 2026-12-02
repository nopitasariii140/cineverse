# CineVerse — TV Series Explorer

Aplikasi praktikum Mengakses API Publik, Laravel 12 dan Bootstrap 5.3, berdasarkan modul proyek Cari Serial. Nama, tampilan, dan filter genre dikembangkan sebagai tugas mahasiswa. Data aktual bersumber dari TVmaze API.

## Persyaratan
- PHP 8.2 atau lebih baru yang kompatibel dengan Laravel 12, Composer 2, dan internet.
- Ekstensi PHP yang diperlukan Laravel/Composer (antara lain ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer, XML). Gunakan terminal Laragon bila PHP/Composer belum terdaftar di PATH Windows.
- Tidak menggunakan MySQL, migrasi, Node.js, NPM, atau API key.

## Jalankan di Windows (Laragon)
1. Ekstrak ZIP, pindahkan folder `cineverse` ke `C:\laragon\www\cineverse`.
2. Buka Terminal Laragon. Jika menggunakan PowerShell:
   ```powershell
   Set-Location C:\laragon\www\cineverse
   .\JALANKAN.bat
   ```
   Bisa juga klik dua kali `JALANKAN.bat` apabila PHP dan Composer tersedia di PATH Windows.
3. Saat server berjalan, buka http://127.0.0.1:8000. Hentikan dengan Ctrl+C.

Instalasi pertama mengunduh dependensi Laravel; versi konkret ditentukan Composer dari `^12.0`. File `composer.lock` akan dihasilkan saat instalasi. Simpan file lock tersebut pada source code final pengumpulan agar versi dapat direproduksi.

### Cara manual (alternatif)
Dari folder proyek, jalankan perintah PowerShell ini. Jangan menimpa `.env` yang sudah berisi konfigurasi atau APP_KEY.
```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
if (Select-String -Path .env -Pattern '^APP_KEY=$' -Quiet) { php artisan key:generate }
php artisan optimize:clear
php artisan --version
php artisan serve
```
Apabila port 8000 dipakai, jalankan `php artisan serve --port=8001` dan buka alamat yang dicetak terminal.

## Fitur
- Pencarian judul minimal 2 dan maksimal 60 karakter (GET, parameter q).
- Kartu serial Bootstrap yang responsif, dengan poster, bahasa, status, rating, dan genre.
- Detail berdasarkan ID, ringkasan aman (strip_tags dan escaping Blade), tautan sumber, serta kembali ke pencarian sebelumnya.
- Penanganan masukan invalid, daftar kosong, data poster/rating null, koneksi gagal, status 429, kesalahan server, format respons tidak sesuai, dan ID tidak ada.
- Filter genre di server terhadap hasil pencarian yang diterima; filter mengirim GET ulang dengan kata kunci dan genre. Tidak ada permintaan API tiap huruf diketik.
- Atribusi TVmaze dan lisensi CC BY-SA 4.0 pada footer.

Bootstrap 5.3.6 disertakan secara lokal (MIT; pemberitahuan lisensi ada di header CSS), bukan CDN 5.3.9 pada contoh modul. CSS tetap tersedia ketika internet putus; poster dan data tetap membutuhkan internet.

## Alur data
Browser -> GET /?q=office -> routes/web.php -> SerialController::index -> HTTP Client -> TVmaze /search/shows -> JSON -> validasi struktur dan filter -> Blade serial.index -> HTML. Detail memakai GET /serial/{id} dan TVmaze /shows/{id}, lalu view serial.show. Panggilan API dilakukan Laravel, bukan JavaScript browser.

## Pengujian
Jalankan `php artisan test` sesudah instalasi. Test menggunakan HTTP fake, sehingga tidak membanjiri API. Uji manual sesuai `LAPORAN-PRAKTIKUM.md`, isi hasil aktual dan sertakan tangkapan layar. Jangan mengklaim lulus sebelum dijalankan.

## Troubleshooting
- `php`/`composer` tidak dikenali: buka terminal Laragon dan periksa `php -v` / `composer --version`.
- `Could not open input file: artisan`: pastikan terminal ada di folder `cineverse`.
- Error APP_KEY: buat .env dari .env.example jika belum ada, lalu `php artisan key:generate` dan `php artisan config:clear`.
- Error sertifikat cURL 60: perbarui CA certificate PHP (`curl.cainfo` dan `openssl.cafile` pada php.ini yang ditampilkan oleh `php --ini`). Jangan matikan verifikasi TLS.
- API gagal: periksa https://api.tvmaze.com/search/shows?q=office pada browser. Jangan mengirim banyak permintaan untuk memicu 429.
- Error database: pastikan SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync di .env, kemudian `php artisan optimize:clear`.

## Pengumpulan
Sertakan source code, .env.example, README.md, composer.lock (setelah instalasi), dan laporan dengan screenshot. Jangan menyertakan vendor, .env, atau node_modules. Jika berkelompok, isi kontribusi anggota.

## Sumber
- https://www.tvmaze.com/api
- https://laravel.com/docs/12.x/http-client
- https://getbootstrap.com/docs/5.3/
- https://creativecommons.org/licenses/by-sa/4.0/
