# Container dan services

`BravoPHP\Container\Container` menyediakan binding transient factory, instance, service provider, dan constructor injection untuk dependency yang bertipe class/interface.

```php
$container = $app->container();
$container->bind(App\Contracts\Clock::class, static fn () => new App\Services\SystemClock());
$container->instance('app.name', 'BravoPHP');
$clock = $container->get(App\Contracts\Clock::class);
```

Factory receives the container when dependencies are needed:

```php
$container->bind(App\Services\MailerService::class, static function ($container) {
    return new App\Services\MailerService($container->get(BravoPHP\Mail\Mailer::class));
});
```

Atau implementasikan `ServiceProviderInterface` dan panggil `register($container)`. Instance yang diberikan lewat `instance()` bersifat shared. Factory dan class yang di-autowire dipanggil kembali untuk tiap `get()`; tidak ada singleton cache tersembunyi.

Container membaca constructor class bertipe. Scalar tanpa default harus diberikan lewat factory; container melempar `ContainerException`. Binding/class yang tidak ditemukan menghasilkan `NotFoundException`. Circular reference juga dilaporkan dengan exception alih-alih rekursi tak terbatas.

## Config

Setiap file `config/<nama>.php` mengembalikan array sederhana; folder `config/structure/` menyimpan konfigurasi UI terpisah. `Config::fromDirectory()` membaca file PHP satu tingkat dan `get('database.connections.default.dsn')` menavigasi dotted key. `set()` mengubah nilai runtime. File config tidak boleh menjalankan side-effect, membuka database, atau mengirim email karena seluruh konfigurasi dibaca pada bootstrap.

## Environment

`Env::load()` membaca `KEY=value`, mengabaikan baris kosong/comment, dan melempar error untuk baris malformed atau file tidak dapat dibaca. Quote di luar value dilepas; tidak ada ekspansi shell atau interpolasi variabel. Gunakan secret manager environment production, bukan helper `.env`.

## Service lifetime dan server async

Di PHP-FPM, request memiliki lifecycle pendek. Server persisten dapat menyimpan instance aplikasi antarrequest; state per-request, auth, locale, request ID, query parameter, buffer output, dan transaction perlu di-reset. Implementasikan `AsyncResetInterface` hanya untuk service yang benar-benar stateful, lalu daftarkan ke `AsyncBootstrap`. Adapter server alternatif berada di luar runtime default dan perlu pengujian concurrency sebelum digunakan.
