<p align="center">
  <a href="https://kodester.com">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="public/assets/branding/kodester-live-circle-dark.svg">
      <img src="public/assets/branding/kodester-live-circle-light.svg" alt="Kodester.com" width="554" height="71" style="max-width: 100%; height: auto;">
    </picture>
  </a>
</p>

<hr>

# BravoPHP

[![Version](https://img.shields.io/packagist/v/kodester/bravophp?color=blue)](https://packagist.org/packages/kodester/bravophp)
[![Downloads](https://img.shields.io/packagist/dt/kodester/bravophp?color=088755)](https://packagist.org/packages/kodester/bravophp)
[![License: MIT (Free)](https://img.shields.io/badge/License-MIT%20(Free)-brightgreen)](LICENSE)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
[![Tests](https://github.com/kodestercom/BravoPHP/actions/workflows/ci.yml/badge.svg)](https://github.com/kodestercom/BravoPHP/actions/workflows/ci.yml)
[![Releases](https://img.shields.io/github/v/release/kodestercom/BravoPHP)](https://github.com/kodestercom/BravoPHP/releases)

**BravoPHP** (Bravo Framework PHP) adalah *framework* PHP ringan dan mandiri untuk membangun aplikasi web dan API. Dikembangkan dari nol atas inisiatif menghadirkan *framework* yang sederhana, ringan, dan cepat dengan filosofi *zero-bloat*, BravoPHP memanfaatkan fitur bawaan PHP dan tidak mewajibkan *dependency Composer saat runtime*. Dengan demikian, proyek tetap ringkas dan pengembang dapat memilih komponen sesuai kebutuhan. *Framework* ini menyediakan fondasi HTTP, *routing* dan *middleware*, *dependency container*, konfigurasi, *view* PHP, validasi, akses database berbasis PDO, migrasi dan seeder, autentikasi sesi dan JWT, perlindungan CSRF, *cache*, *queue*, *logging*, serta utilitas CLI. BravoPHP dikembangkan dan dikelola oleh Kodester.

**English:** BravoPHP (Bravo Framework PHP) is a lightweight, standalone PHP framework for building web applications and APIs. Developed from scratch to provide a simple, lightweight, and fast framework guided by a zero-bloat philosophy, BravoPHP leverages native PHP features and requires no runtime Composer dependencies. This keeps projects lean while allowing developers to choose only the components they need. BravoPHP provides an HTTP foundation, routing and middleware, a dependency container, configuration, PHP views, validation, PDO-based database access, migrations and seeders, session and JWT authentication, CSRF protection, caching, queues, logging, and CLI utilities. It is developed and maintained by Kodester.

## Quick Start

```bash
composer create-project kodester/bravophp my-app
cd my-app
composer serve
```

<table width="100%">
  <tr>
    <td width="48%" valign="top">
      <table width="100%">
        <thead>
          <tr>
            <th width="60%">Informasi</th>
            <th width="40%">Nilai</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Pengembang dan pemegang hak cipta atas seluruh kode sumber, logo, dan aset visual.</td><td>Kodester</td></tr>
          <tr><td>Website</td><td><a href="https://kodester.com">https://kodester.com</a></td></tr>
          <tr><td>Warna identitas</td><td><code>#088755</code></td></tr>
          <tr><td>Versi</td><td><code>0.2.0</code></td></tr>
          <tr><td>PHP minimum</td><td>8.2</td></tr>
          <tr><td>Lisensi source code</td><td>MIT</td></tr>
          <tr><td>Dependency runtime Composer</td><td>Tidak ada</td></tr>
        </tbody>
      </table>
    </td>
    <td width="52%" valign="top">
      <table width="100%">
        <thead>
          <tr>
            <th colspan="5">Logo &amp; Ikon</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-bracket-accent.svg" alt="Bracket Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-bracket-dark.svg" alt="Bracket Dark" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-bracket-white.svg" alt="Bracket White" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-chat-code-accent.svg" alt="Chat Code Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-chat-code-dark.svg" alt="Chat Code Dark" width="24" height="24"></td>
          </tr>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-chat-code-slate.svg" alt="Chat Code Slate" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-chat-code-white.svg" alt="Chat Code White" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-circle-dot-accent.svg" alt="Circle Dot Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-circle-dot-dark.svg" alt="Circle Dot Dark" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-circle-dot-slate.svg" alt="Circle Dot Slate" width="24" height="24"></td>
          </tr>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-circle-dot-white.svg" alt="Circle Dot White" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-live-circle-dark.svg" alt="Live Circle Dark" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-live-circle-light.svg" alt="Live Circle Light" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-mini-ide-dark.svg" alt="Mini IDE Dark" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-mini-ide-light.svg" alt="Mini IDE Light" width="24" height="24"></td>
          </tr>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-scan-dark-extra-solid.svg" alt="Scan Dark Extra Solid" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-dark-thick.svg" alt="Scan Dark Thick" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-dark-thin.svg" alt="Scan Dark Thin" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-frame-accent.svg" alt="Scan Frame Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-frame-dark.svg" alt="Scan Frame Dark" width="24" height="24"></td>
          </tr>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-scan-frame-slate.svg" alt="Scan Frame Slate" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-frame-white.svg" alt="Scan Frame White" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-light-extra-solid.svg" alt="Scan Light Extra Solid" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-light-thick.svg" alt="Scan Light Thick" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-scan-light-thin.svg" alt="Scan Light Thin" width="24" height="24"></td>
          </tr>
          <tr>
            <td align="center"><img src="public/assets/branding/icon-window-code-accent.svg" alt="Window Code Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/icon-window-code-white.svg" alt="Window Code White" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/symbol-accent.svg" alt="Symbol Accent" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/symbol-dark.svg" alt="Symbol Dark" width="24" height="24"></td>
            <td align="center"><img src="public/assets/branding/symbol-white.svg" alt="Symbol White" width="24" height="24"></td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>

## Status

BravoPHP 0.2.0 saat ini tersedia sebagai **beta** untuk evaluasi dan pengembangan aplikasi. Sebanyak 30 tes unit/fitur dan tes integrasi MySQL 8.4.13 lulus pada PHP 8.2, 8.3, 8.4, dan 8.5. Tes MySQL mencakup migration, foreign key, query builder, database queue, serta rate limiter bersama. Kelulusan tes bukan sertifikasi keamanan atau jaminan bahwa aplikasi pengguna siap production.

**Status:** BravoPHP 0.2.0 is currently available as a **beta** for evaluation and application development. All 30 unit/feature tests and MySQL 8.4.13 integration tests passed on PHP 8.2, 8.3, 8.4, and 8.5. MySQL coverage includes migrations, foreign keys, the query builder, database queue, and shared rate limiter. Passing tests is not a security certification or a guarantee that an application built with the framework is production-ready.

<hr>

<p align="center">
  <a href="https://kodester.com">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="public/assets/branding/kodester-bracket-dark.svg">
      <img src="public/assets/branding/kodester-bracket-light.svg" alt="Kodester.com" width="601" height="71" style="max-width: 100%; height: auto;">
    </picture>
  </a>
</p>

<hr>

## Prinsip Zero-Bloat

- Framework core tidak mengharuskan paket runtime Composer pihak ketiga.
- Fitur tambahan memakai komponen PHP standar atau adapter opsional.
- Composer hanya membangun autoloader PSR-4; tidak mengunduh dependency framework.
- Database, queue, cache, mail, dan server alternatif hanya digunakan ketika dipanggil.
- PHP template tetap PHP biasa, tanpa parser template berat.
- Aset browser yang disertakan berupa CSS dan JavaScript kecil tanpa bundler.

Fitur inti pada rilis ini mencakup HTTP request/response, route dengan parameter dan group prefix, middleware, dependency container, konfigurasi, `.env`, PHP view, validasi, PDO query builder, migrasi/seeder, cache file, autentikasi sesi dan JWT, CSRF, rate limit berbasis file atau database, enkripsi AES-GCM, logger, event, queue file/database, mail melalui konfigurasi `mail()` PHP, CLI generator, bilingual messages, serta helper pengujian.

## Persyaratan

- PHP **8.2+**
- Composer **2+**
- Ekstensi `PDO` dan driver database pilihan untuk fitur database (`pdo_sqlite` atau `pdo_mysql`)
- Ekstensi OpenSSL untuk enkripsi dan JWT
- Web server yang mendukung front controller PHP; Apache rewrite tersedia melalui `.htaccess`

Database tidak diperlukan untuk membuka landing page, memeriksa health API, atau menjalankan tes unit umum.

## Instalasi dari arsip source

Ekstrak arsip, lalu jalankan perintah berikut dari direktori proyek:

```sh
composer install
php bravo app:setup
php bravo db:migrate
```

Pada pemasangan pertama, `app:setup` membuat `.env` berisi secret acak untuk aplikasi dan JWT, menyiapkan direktori runtime, serta membatasi izin `.env` ke pemilik berkas. Perintah ini tidak menimpa `.env` yang sudah ada. Berkas `.env` menyimpan secret aplikasi. Pada production, secret dikelola melalui pengelola secret yang sesuai.

Sebelum membuat akun administrator, ganti nilai contoh berikut dengan alamat email dan kata sandi yang unik, kuat, serta minimal 16 karakter. Jangan gunakan nilai contoh sebagai kredensial sebenarnya; simpan kata sandi dengan aman:

```sh
ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='GANTI_DENGAN_PASSWORD_UNIK_MINIMAL_16_KARAKTER' php bravo db:seed
php bravo serve
```

Buka <http://127.0.0.1:8000>. Server bawaan PHP hanya untuk pengembangan.

## Deployment production dan HTTPS

Production harus berada di belakang HTTPS terminator (reverse proxy/load balancer). Jangan mengekspos backend PHP secara langsung ke internet.

- Letakkan domain pada proxy TLS (`nginx.conf.example` atau `Caddyfile.example`).
- Alihkan semua trafik HTTP ke HTTPS.
- Izinkan backend hanya dari loopback atau jaringan privat Docker; `docker-compose.yml` memublikasikan port sebagai `127.0.0.1:8080:80`.
- Isi `SESSION_SECURE=true` untuk produksi HTTPS. Untuk proxy yang meneruskan `X-Forwarded-Proto: https`, gunakan `SESSION_SECURE=auto` dan isi `TRUSTED_PROXIES` dengan CIDR/IP proxy yang tepercaya, misalnya `127.0.0.1,172.16.0.0/12`.
- Jangan menambah `*` atau seluruh proxy publik ke `TRUSTED_PROXIES`; header forwarded dapat dipalsukan jika sumber tidak tepercaya.
- Di production, limiter autentikasi otomatis memakai backend database; jalankan migrasi sebelum menerima trafik. Backend `file` hanya berbagi hitungan jika direktori storage berada di filesystem bersama yang mendukung locking antar-node.
- Gunakan `APP_ENV=production`, `APP_DEBUG=false`, secret acak, dan pengelola secret untuk `.env`.
- Untuk deployment multi-node, semua node harus memakai database yang sama agar rate limit SQL dibagikan. Session PHP secara default masih disimpan lokal; gunakan sticky sessions atau session handler bersama yang dikonfigurasi dan diuji terpisah.

## Menjalankan dan menguji

```sh
php bravo help
php bravo route:list
composer test
```

Tes menggunakan runner internal tanpa PHPUnit atau package tambahan. PHPUnit dapat dipakai sebagai tooling pengembangan terpisah; `phpunit.xml.dist` menunjukkan susunan suite.

Tes integrasi MySQL membutuhkan database test **kosong dan disposable**; migration membuat tabel dan data uji di dalamnya:

```sh
BRAVO_MYSQL_DSN='mysql:host=127.0.0.1;dbname=bravolite_test;charset=utf8mb4' \
BRAVO_MYSQL_USER=bravo_test \
BRAVO_MYSQL_PASSWORD='PASSWORD_DATABASE_TEST' \
php tests/mysql-integration.php
```

## Routing

`routes/web.php` menerima `Application` dan mendaftarkan route. Handler mendapat `Request` dan map parameter:

```php
$app->router()->get('/hello/{name}', static function (
    BravoPHP\Http\Request $request,
    array $params
): BravoPHP\Http\Response {
    return BravoPHP\Http\Response::json(['message' => 'Hello ' . $params['name']]);
});

$app->router()->group('/api/v1', static function ($routes): void {
    $routes->get('/status', static fn () => BravoPHP\Http\Response::json(['status' => 'ok']));
});
```

Router mendukung `GET`, `POST`, `PUT`, dan `DELETE`, parameter path yang di-decode dengan aman, route `HEAD` melalui `GET`, dan menghasilkan 404 saat tidak ada route yang cocok.

## Request, response, middleware

`Request::fromGlobals()` menangani query, form, header, dan body JSON. Gunakan `input()`, `query()`, `header()`, `allInput()`, `method()`, dan `path()`. Hasil handler dapat berupa `Response` atau string sederhana.

Tambahkan middleware global melalui `$app->use($middleware)`. Middleware mengimplementasikan `BravoPHP\Contracts\MiddlewareInterface`:

```php
public function process(Request $request, callable $next): Response
{
    $response = $next($request);
    return new Response($response->body(), $response->status(), [
        ...$response->headers(),
        'X-Example' => 'enabled',
    ]);
}
```

Contoh middleware security header, CORS allow-list, autentikasi sesi, role check, CSRF, locale, dan rate limit tersedia di `app/Middlewares/`. Middleware sensitif harus dipasang pada route/method yang sesuai; jangan menonaktifkan CSRF untuk form browser.

## Controller, service, view, dan module

Letakkan kode aplikasi di `app/`. Route dapat menunjuk method controller, service dapat menerima dependency lewat constructor, dan model/repository mengakses database dengan PDO.

View menggunakan file PHP biasa:

```php
$view = new BravoPHP\View\View(__DIR__ . '/../resources/views');
$html = $view->render('home', ['title' => 'Beranda']);
```

Di dalam template gunakan `$this->e($value)` untuk escaping HTML. Jangan memasukkan input mentah pengguna ke HTML atau atribut.

Module contoh Blog di `app/Modules/Blog/` menunjukkan pemisahan controller, model, route, dan view. Tidak ada class discovery otomatis di boot default; daftarkan route modul dengan eksplisit agar proyek kecil tidak membayar biaya scan filesystem.

## Container dan konfigurasi

Container mendukung instance, factory, provider, dan constructor injection untuk class-typed dependencies:

```php
$container->bind(App\Contracts\Clock::class, static fn () => new App\Services\SystemClock());
$clock = $container->get(App\Contracts\Clock::class);
```

Dependency scalar dikonfigurasi eksplisit melalui factory. Siklus dependency dan binding/class yang tidak ditemukan menghasilkan exception.

File `config/*.php` mengembalikan array. Muat seluruh konfigurasi dengan `Config::fromDirectory('config')`, lalu baca dot key seperti `database.connections.default.dsn`. `.env` hanya dibaca oleh bootstrap; secret aplikasi dikelola melalui variabel lingkungan atau pengelola secret.

## Database, migrasi, seeder

Database memakai PDO tanpa ORM eksternal:

```php
$config = BravoPHP\Config\Config::fromDirectory(__DIR__ . '/../config');
$manager = new BravoPHP\Database\ConnectionManager($config->get('database.connections'));
$db = $manager->connection();
$user = $db->execute('SELECT id, email FROM users WHERE id = :id', ['id' => 1])->fetch();
```

Query builder hanya menerima identifier sederhana dan binding parameter untuk value. Jalankan migrasi dan seeder dengan:

```sh
php bravo db:migrate
ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='GANTI_DENGAN_PASSWORD_UNIK_MINIMAL_16_KARAKTER' php bravo db:seed
```

File migrasi mengembalikan callable yang menerima `PDO`; migrator mencatat file yang telah diaplikasikan. SQLite menjalankan tiap migration dalam transaksi; MySQL melakukan implicit commit pada DDL, sehingga migration MySQL bersifat forward-only dan dapat meninggalkan schema parsial jika gagal. Uji pada database staging, backup sebelum migrasi production, dan siapkan langkah pemulihan manual. Schema tersedia untuk SQLite dan MySQL.

## Auth, session, CSRF, API token

Core menyediakan `PasswordHasher`, session manager dengan cookie `HttpOnly`/`SameSite`, `AuthManager`, CSRF token berbasis session, dan HS256 `JwtManager`. Form `/login` dan `/register` memerlukan token CSRF. API token tersedia di `POST /api/v1/auth/token`; endpoint ini memerlukan pengguna yang sudah dimigrasikan dan `JWT_SECRET` hasil `app:setup`. Rute user API hanya mengizinkan token untuk ID subjek yang sama.

Autentikasi bukan pengganti kebijakan aplikasi. Lindungi secret, gunakan HTTPS, pasang middleware role secara eksplisit, atur kebijakan rotasi token, dan lakukan threat modeling sebelum menerima data sensitif.

## Cache, events, jobs, logs, mail

- `Cache\FileCache` menyimpan value serialized lokal dengan TTL dan key yang di-hash.
- `EventDispatcher` mengirim event ke listener bertipe.
- `FileQueue` memakai claim file atomik; `DatabaseQueue` menggunakan tabel queue.
- `QueueWorker` menjalankan handler yang didaftarkan; contoh job email memakai payload eksplisit.
- `FileLogger` menulis JSON lines, sementara `LogRotator` mengelola retensi.
- `Mailer` memakai transport `mail()` PHP yang dikonfigurasi pada server; SMTP eksternal dapat dipasang sebagai adapter proyek.

Queue worker dijalankan lama sebagai proses terpisah: `php bravo queue:work`. Pastikan pengelola proses server melakukan restart dan logging worker.

## CLI generators

```sh
php bravo make:controller Admin/ReportController
php bravo make:middleware VerifyRequest
php bravo make:model AuditEntry
php bravo make:service BillingService
php bravo make:validator CheckoutValidator
php bravo make:command CleanupCommand
php bravo make:module Catalog
php bravo make:migration create_audit_entries_table
```

Generator menolak nama tidak valid dan tidak menimpa berkas yang sudah ada. Periksa migration/stub hasil generate sebelum dijalankan.

## Production dan deployment

Document root **harus** `public/`; source, `.env`, `storage/`, `vendor/`, dan konfigurasi tidak boleh dapat diunduh. Contoh tersedia untuk Docker + Apache, Nginx, Caddy, RoadRunner, Swoole, dan Workerman. Adapter Swoole/Workerman opsional dan memerlukan extension/package milik aplikasi. Middleware security headers didaftarkan oleh `WebBootstrap`; semua server adapter yang digunakan harus memanggil bootstrap tersebut dan meneruskan alamat peer serta `X-Forwarded-Proto` secara benar. Untuk adapter di balik TLS proxy, konfigurasi `TRUSTED_PROXIES` wajib dibatasi ke alamat/CIDR proxy sebenarnya.

- Set `APP_DEBUG=false`; pakai HTTPS.
- Beri write access hanya ke `storage/` dan batasi upload.
- Atur CORS ke origin yang diizinkan, bukan wildcard untuk credentialed API.
- Gunakan database user dengan hak minimum dan backup rutin.
- Pasang supervisor untuk queue/worker dan log rotation.
- Jangan gunakan built-in server PHP di production.

## Memindahkan aplikasi PHP yang sudah ada

BravoPHP **bukan pengganti drop-in**: framework tidak otomatis menjalankan atau mengonversi aplikasi lama, route, session, skema database, addon, maupun integrasi API-nya. Untuk memindahkan aplikasi yang sudah berjalan, lakukan bertahap dan pertahankan kontrak yang terlihat pengguna. Lihat [Panduan migrasi aplikasi lama](docs/08-migrasi-dari-aplikasi-lama.md) sebelum merencanakan pemindahan.

## Struktur direktori

Direktori `src/` berisi core, `app/` berisi contoh aplikasi, dan direktori `routes/`, `config/`, `database/`, `resources/`, `public/`, `storage/`, `tests/`, serta `docs/` memuat bagian proyek lainnya. Konfigurasi CI tersedia di `.github/`.

## Copyright dan lisensi

Copyright © 2026 [Kodester.com](https://kodester.com). Source code didistribusikan di bawah MIT; salin, modifikasi, dan distribusikan sesuai ketentuan `LICENSE` dengan tetap membawa pemberitahuan copyright dan lisensi. Identitas merek/logo BravoPHP dan Kodester tetap mengidentifikasi pemilik proyek.
