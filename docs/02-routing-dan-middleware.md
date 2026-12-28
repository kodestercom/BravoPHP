# Routing dan middleware

Routes dipisahkan ke `routes/web.php`, `auth.php`, `api.php`, `admin.php`, dan `console.php`. `routes/web.php` menerima `Application`; Router juga dapat dipakai langsung pada unit test.

```php
$app->router()->get('/users/{id}', static function (
    BravoPHP\Http\Request $request,
    array $params
): BravoPHP\Http\Response {
    return BravoPHP\Http\Response::json(['id' => $params['id']]);
});

$app->router()->group('/api/v1', static function ($routes): void {
    $routes->get('/health', static fn () => ['status' => 'ok']);
});
```

Route parameter dideklarasikan dengan `{name}` dan dikembalikan sebagai map string. Router URL-decode nilai parameter setelah mencocokkan segmen; route tidak mengevaluasi kode dari URL. `GET`, `POST`, `PUT`, `DELETE`, dan `HEAD` tersedia; HEAD memakai route GET tetapi menghilangkan body. Path memiliki slash akhir opsional. Jika tidak ada route yang cocok, framework memberi 404.

Handler menerima `Request` dan map parameter. Return `Response` untuk mengatur status/header, string untuk HTML sederhana, atau gunakan factory:

```php
Response::json(['saved' => true], 201);
Response::text('Invalid input', 422);
Response::redirect('/login');
```

## Middleware

Interface:

```php
public function process(Request $request, callable $next): Response;
```

Register pada `Application` dengan `$app->use($middleware)`. Middleware terdaftar dieksekusi berurutan pada incoming request dan dapat memodifikasi response setelah `$next`. Security header middleware dipasang oleh front controller contoh.

Contoh allow-list middleware:

```php
final class RequireJson implements \BravoPHP\Contracts\MiddlewareInterface
{
    public function process(Request $request, callable $next): Response
    {
        if (!str_contains((string) $request->header('Accept'), 'application/json')) {
            return Response::text('Unsupported representation', 406);
        }
        return $next($request);
    }
}
```

Middleware aplikasi contoh ada di `app/Middlewares/`: auth, role, CORS, CSRF, locale, rate limit, security headers, dan pass-through. Controller/route harus memilih middleware yang sesuai; framework tidak menerapkan auth atau CORS implisit ke semua route. Hindari wildcard CORS untuk request credentialed. CSRF sebaiknya memeriksa semua mutation route browser berbasis cookie.

`Request::fromGlobals()` membaca query/form dan JSON body. Untuk integration test, `BravoPHP\Testing\HttpTestClient` membuat request tanpa membuka port. Jalankan `php bravo route:list` untuk melihat route terdaftar.
