# Instalasi dan konfigurasi

BravoPHP / Bravo Framework PHP © Kodester — <https://kodester.com/>

## Persyaratan

- PHP 8.2 atau lebih baru.
- Composer 2 atau lebih baru.
- PDO untuk database; driver PDO dipilih sesuai backend (SQLite untuk starter, MySQL opsional).
- OpenSSL untuk enkripsi dan token JWT.
- Fileinfo hanya diperlukan jika aplikasi membaca MIME type dari upload.

Core tidak meminta dependency Composer runtime. Composer membuat autoloader dari project PSR-4; tidak ada framework/library pihak ketiga yang diunduh. Ekstensi database hanya perlu aktif jika menjalankan fitur persistence.

## Instalasi dari arsip source

Ekstrak arsip dari sumber tepercaya, lalu jalankan perintah berikut dari direktori proyek:

```sh
composer install --no-interaction
php bravo app:setup
php bravo db:migrate
ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='GANTI_DENGAN_PASSWORD_UNIK_MINIMAL_16_KARAKTER' php bravo db:seed
php bravo serve
```

Pada pemasangan pertama, `app:setup` membuat `.env` berisi secret acak 256-bit untuk key aplikasi dan JWT, menyiapkan direktori runtime, serta membatasi izin `.env` ke pemilik berkas. Perintah ini tidak menimpa `.env` yang sudah ada. Berkas `.env` menyimpan secret aplikasi. Pada production, secret dikelola melalui pengelola secret yang sesuai.

Sebelum menjalankan seeder, ganti nilai contoh dengan alamat email dan kata sandi administrator yang unik dan kuat, minimal 16 karakter. Jangan gunakan nilai contoh sebagai kredensial sebenarnya dan simpan kata sandi dengan aman.

Buka `http://127.0.0.1:8000`. Endpoint `/` menampilkan halaman identitas, `/hello/Bravo` mendemonstrasikan route parameter, dan `/api/v1/health` mengembalikan health response tanpa membuka database.

## Variabel lingkungan

`.env.example` berisi nilai non-rahasia. `php bravo app:setup` membuat file `.env` dengan secret aktual jika berkas tersebut belum ada. Simpan `.env` di luar web root dan gunakan berkas terpisah untuk setiap lingkungan.

Konfigurasi dimuat dari `config/*.php`, contoh:

```php
$config = BravoPHP\Config\Config::fromDirectory(__DIR__ . '/../config');
$debug = $config->get('app.debug', false);
$dsn = $config->get('database.connections.default.dsn');
```

Environment database:

```dotenv
DB_DSN=sqlite:/path/absolut/storage/bravophp.sqlite
DB_USERNAME=
DB_PASSWORD=
```

Untuk MySQL, gunakan DSN seperti `mysql:host=127.0.0.1;dbname=bravo;charset=utf8mb4`, isi username/password lewat environment rahasia, dan pastikan `pdo_mysql` aktif.

## Project root dan web root

Framework memakai `Application::basePath()` agar file konfigurasi, view, dan storage tetap berlokasi relatif pada project, bukan pada current working directory. Konfigurasikan document root hanya ke `public/`; front controller-nya `public/index.php`. Jangan mengekspos `.env`, `app/`, `config/`, `database/`, `src/`, atau `storage/`.

## Memperbarui source

Setelah source diperbarui, buat cadangan database, jalankan `composer install`, lalu ulangi pengujian dan migrasi yang tersedia:

```sh
composer validate --strict
composer test
php bravo db:migrate
```

Migrator hanya menerapkan file baru; rilis ini tidak menjalankan rollback otomatis.

## Troubleshooting

- `could not find driver`: aktifkan driver PDO (contoh `pdo_sqlite`) di PHP CLI dan PHP-FPM/container.
- `APP_KEY`/`JWT_SECRET` kosong: jalankan setup baru atau isi secret random dari secret manager; jangan memakai placeholder atau secret bawaan bersama.
- Route view 500: lihat log server dan periksa bahwa `vendor/autoload.php` telah dibuat Composer.
- Permission denied: berikan write access terbatas hanya pada folder `storage/`; jangan membuat seluruh source writable.
