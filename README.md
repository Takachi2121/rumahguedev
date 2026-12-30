# Rumahgue

Website untuk menghitung perkiraan biaya bangun rumah (RAB) dari ukuran tanah, lalu mempertemukan pengguna dengan mitra pembangunan, interior, arsitek, dan perizinan.

## Fitur

- Simulasi pembagian ruang dan RAB untuk rumah 1 atau 2 lantai, bisa dicetak atau dikirim ke email sebagai PDF
- Daftar dengan kode OTP lewat email, login biasa, login Google, dan lupa password
- Pendaftaran mitra tiga langkah dengan logo dan wilayah layanan
- Minta penawaran: mitra yang cocok mengirim harga, pengguna memilih satu
- Halaman properti dan berita
- Tampilan untuk HP, tablet, dan laptop

Dibuat dengan Laravel 11, Blade, SQLite atau MySQL, dan DomPDF.

## Menjalankan di komputer sendiri

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Dengan `MAIL_MAILER=log`, email (termasuk kode OTP) masuk ke `storage/logs/laravel.log`.

Untuk login Google, isi `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, dan `GOOGLE_REDIRECT_URI` di `.env`.

## Mengubah isi

- Kontak, media sosial, properti, dan berita: `config/rumahgue.php`
- Harga material dan ukuran ruang: `database/seeders/SimulasiSeeder.php`, lalu jalankan `php artisan db:seed`

Properti dan harga material di repo ini adalah data contoh.

## Saat dipasang di hosting

Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` berisi domain, `DB_CONNECTION=mysql` beserta data database, dan pengaturan `MAIL_` yang asli. Arahkan domain ke folder `public`, lalu jalankan `php artisan migrate --seed --force` dan `php artisan storage:link`.

## Tes

```bash
php artisan test
```
