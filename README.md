## Aplikasi Penentuan Penerima Beasiswa BAZNAS Kabupaten Pelalawan Menggunakan Metode Analytics Hierarchy Process (AHP)
AHP merupakan suatu model pendukung keputusan yang dikembangkan oleh Thomas L. Saaty. Model pendukung keputusan ini akan menguraikan masalah multi faktor atau multi kriteria yang kompleks menjadi suatu hirarki, menurut Saaty (1993), hirarki didefinisikan sebagai suatu representasi dari sebuah permasalahan yang kompleks dalam suatu struktur multi-level dimana level pertama adalah tujuan, yang diikuti level faktor, kriteria, sub kriteria, dan seterusnya ke bawah hingga level terakhir dari alternatif. Dengan hirarki, suatu masalah yang kompleks dapat diuraikan ke dalam kelompok-kelompoknya yang kemudian diatur menjadi suatu bentuk hirarki sehingga permasalahan akan tampak lebih terstruktur dan sistematis (Syaifullah, 2010).  

### Hak Cipta  
Dalam rangka perlindungan ciptaan di bidang ilmu pengetahuan, seni dan sastra berdasarkan Undang-undang Nomor 28 Tahun 2014 tentang Hak Cipta, Aplikasi Penentuan Penerima Beasiswa BAZNAS Kabupaten Pelalawan Menggunakan Metode Analytics Hierarchy Process (AHP) telah didaftarkan pada Kementerian Hukum dan Hak Asasi Manusia.

### Teknologi
| Komponen | Versi |
|---|---|
| PHP | ^8.3 |
| Laravel Framework | 13.50 |
| Laravel Sanctum | 4.5 |
| Vite | 8.4 |
| MySQL | 8.x / MariaDB |

### Fitur
- Kelola data master: periode, kriteria, sub kriteria, alternatif
- Pembobotan AHP: perbandingan berpasangan kriteria dan sub kriteria, uji konsistensi (CR)
- Perhitungan dan perangkingan penerima beasiswa per periode

### Instalasi
```bash
git clone https://github.com/reeyanto/spk-ahp-beasiswa-baznas.git
cd spk-ahp-beasiswa-baznas
composer install
npm install
cp .env.example .env
php artisan key:generate
# sesuaikan konfigurasi database pada file .env
php artisan migrate --seed
npm run build
php artisan serve
```

Login bawaan hasil seeder: username `admin`, password `password`.

### Riwayat Pemeliharaan
- **30 Desember 2026** — Upgrade framework Laravel 10 → 13.50 dan Vite 4 → 8.4.6 (beserta seluruh dependensi PHP/JS), menutup 41 kerentanan yang dilaporkan Dependabot di antaranya 1 kerentanan tingkat *critical* (RCE pada dev server Vite). Migrasi skeleton aplikasi ke struktur Laravel 13 (`bootstrap/app.php`, penghapusan HTTP/Console Kernel, Handler, dan provider klasik).
- **27 Oktober 2026** — Pembaruan dependensi rutin.
