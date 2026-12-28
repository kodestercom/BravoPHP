# Console, CLI, dan async

CLI executable `bravo` memakai `ConsoleBootstrap` dan tidak membutuhkan package CLI terpisah.

```sh
php bravo help
php bravo app:setup
php bravo route:list
php bravo serve
php bravo make:controller Api/InvoiceController
php bravo make:migration create_invoices_table
php bravo db:migrate
php bravo db:seed
php bravo cache:clear
php bravo queue:work
```

Generator memakai stub dari `resources/stubs/`, memvalidasi nama target, dan menolak overwrite. Periksa file yang dihasilkan—terutama migration SQL—sebelum menjalankannya.

`serve` memanggil built-in server PHP di `127.0.0.1:8000`, development only. Untuk production gunakan PHP-FPM + Apache/Nginx/Caddy; contoh konfigurasi ada pada root project.

## Job queue

Pilih `FileQueue` untuk deployment satu host sederhana, atau `DatabaseQueue` ketika perlu storage bersama dengan DSN yang mendukung transaksi. Driver mengantrekan type + JSON payload, bukan men-serialize object PHP sembarang.

```php
$id = $queue->push('welcome-email', ['name' => 'Ada', 'email' => 'ada@example.test']);
$worker = new BravoPHP\Queue\QueueWorker($queue, [
    'welcome-email' => static fn (array $payload) => $job->handle($payload),
]);
$worker->runOnce();
```

Worker meng-ack job setelah handler berhasil; jika gagal, job dilepas kembali dan exception dilaporkan. Atur retry/backoff/monitoring sesuai beban deployment; file queue contoh bukan distributed broker.

`php bravo queue:work` adalah daemon long-running. Kelola melalui systemd/Supervisor/container scheduler, log output dan restart setelah deploy. Jangan jalankan worker dari request web.

## Async server

RoadRunner, Swoole, dan Workerman bukan dependencies wajib. File `.rr.yaml.example`, `swoole-server.php`, dan `workerman-server.php` memperlihatkan titik integrasi; install ekstensi/package melalui mekanisme aplikasi sendiri, lalu uji reset request state, session concurrency, dan resource lifecycle. Jangan beralih ke mode persistent sebelum memastikan semua service request-scoped di-reset.
