# Controller, modul, dan view

## Controller

Controller disimpan di `app/Controllers/` dengan namespace `App\Controllers`. Gunakan method kecil yang menerima `Request` dan route params lalu mengembalikan `Response`.

```php
final class ReportController
{
    public function show(Request $request, array $params): Response
    {
        return Response::json(['report' => $params['id']]);
    }
}
```

Daftarkan instance di route atau inject dependency melalui constructor container. `BaseController` menyediakan helper response JSON dan redirect; penggunaan base class bersifat opsional.

## PHP views

Letakkan template di `resources/views/`, render menggunakan `BravoPHP\View\View`:

```php
$view = new BravoPHP\View\View($app->basePath('resources/views'));
$html = $view->render('admin/dashboard', [
    'userName' => $user->name,
]);
return new BravoPHP\Http\Response($html);
```

Nama view menggunakan `/` untuk subdirectory. View menolak nama path traversal, mengeluarkan exception jika template tidak ada, dan tidak mengubah data secara diam-diam. Dalam template, `$this->e($value)` memakai `htmlspecialchars()` dengan UTF-8. Escape semua teks/atribut dinamis; hanya masukkan HTML mentah dari template yang dipercaya.

Template memakai PHP native, jadi conditional, loop, layout, dan partial adalah sintaks PHP biasa. Core tidak mem-parse DSL atau mengkompilasi template. `TemplateEngine` adalah facade tipis atas `View`, bukan dependency tambahan.

Contoh starter menyediakan layout umum/admin, form auth, error pages, komponen alert/debugbar/pagination, email, navbar/footer, dan halaman home. Variabel template harus diberikan melalui array data; `extract()` menggunakan `EXTR_SKIP` agar data tidak menimpa variabel internal.

## Modules

Modul Blog contoh menunjukkan pola:

```text
app/Modules/Blog/
  Controllers/
  Models/
  Views/
  routes.php
```

Daftarkan modul secara eksplisit di route bootstrap, jangan melakukan scan rekursif otomatis. Dengan begitu modul optional tidak menambah boot cost untuk aplikasi yang tidak memakainya. Aktifkan hanya modul yang diperlukan melalui konfigurasi aplikasi.

## Static assets

Asset publik hanya berada di `public/assets/`. CSS memakai warna Kodester `#088755`; JavaScript tidak membutuhkan npm/bundler. Simpan file yang dapat diakses browser di folder ini saja—jangan taruh konfigurasi atau upload pribadi di document root.
