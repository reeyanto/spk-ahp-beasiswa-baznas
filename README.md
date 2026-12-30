## Aplikasi Penentuan Penerima Beasiswa BAZNAS Kabupaten Pelalawan Menggunakan Metode Analytics Hierarchy Process (AHP)
AHP merupakan suatu model pendukung keputusan yang dikembangkan oleh Thomas L. Saaty. Model pendukung keputusan ini akan menguraikan masalah multi faktor atau multi kriteria yang kompleks menjadi suatu hirarki, menurut Saaty (1993), hirarki didefinisikan sebagai suatu representasi dari sebuah permasalahan yang kompleks dalam suatu struktur multi-level dimana level pertama adalah tujuan, yang diikuti level faktor, kriteria, sub kriteria, dan seterusnya ke bawah hingga level terakhir dari alternatif. Dengan hirarki, suatu masalah yang kompleks dapat diuraikan ke dalam kelompok-kelompoknya yang kemudian diatur menjadi suatu bentuk hirarki sehingga permasalahan akan tampak lebih terstruktur dan sistematis (Syaifullah, 2010).  

### Hak Cipta  
Dalam rangka perlindungan ciptaan di bidang ilmu pengetahuan, seni dan sastra berdasarkan Undang-undang Nomor 28 Tahun 2014 tentang Hak Cipta, Aplikasi Penentuan Penerima Beasiswa BAZNAS Kabupaten Pelalawan Menggunakan Metode Analytics Hierarchy Process (AHP) telah didaftarkan pada Kementerian Hukum dan Hak Asasi Manusia.

### Pratinjau:
### Halaman Login
<img width="1440" alt="Screen Shot 2024-10-21 at 12 59 14" src="https://github.com/user-attachments/assets/309f2311-d637-42e4-8880-a431aa822128">

### Halaman Dashboard
<img width="1440" alt="Screen Shot 2024-11-04 at 20 07 42" src="https://github.com/user-attachments/assets/4f639c9b-2a56-4379-8738-68b1a005d5d9">

### Halaman Kelola Periode
<img width="1440" alt="Screen Shot 2024-11-04 at 20 07 57" src="https://github.com/user-attachments/assets/8d0584b8-2076-4c16-b1db-fd512f1fef23">

### Halaman Kelola Kriteria
<img width="1440" alt="Screen Shot 2024-11-04 at 20 08 10" src="https://github.com/user-attachments/assets/96618bf4-ca85-471c-a9a1-6118f085a24a">

### Halaman Kelola Sub Kriteria
<img width="1440" alt="Screen Shot 2024-11-04 at 20 08 26" src="https://github.com/user-attachments/assets/bf4a8792-7215-4a5a-89a3-936401be6da0">

### Halaman Kelola Alternatif
<img width="1440" alt="Screen Shot 2024-11-04 at 20 09 02" src="https://github.com/user-attachments/assets/3b3224f5-3a8f-483f-9ebf-3fcbe7192a7b">

### Halaman Kriteria Alternatif
<img width="1440" alt="Screen Shot 2024-11-04 at 20 09 19" src="https://github.com/user-attachments/assets/bb8ef445-6408-4218-bb46-e82169f1ffae">

### Halaman Perhitungan Perbandingan Kriteria
<img width="1440" alt="Screen Shot 2024-11-04 at 20 09 33" src="https://github.com/user-attachments/assets/9acb89fe-edc4-4a23-a1ed-6a2102792451">

### Halaman Perhitungan Perbandingan Sub Kriteria
<img width="1440" alt="Screen Shot 2024-11-04 at 20 10 11" src="https://github.com/user-attachments/assets/43151049-1a64-4a95-8803-4f6d2f48c437">

### Halaman Hasil Perhitungan
<img width="1440" alt="Screen Shot 2024-11-27 at 07 40 59" src="https://github.com/user-attachments/assets/84b6232a-6a21-42c3-a794-e8478746574e">

### Halaman Ubah Password
<img width="1440" alt="Screen Shot 2024-11-04 at 20 10 23" src="https://github.com/user-attachments/assets/993bf081-481b-4ca5-a64c-d1056d1aad70">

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
