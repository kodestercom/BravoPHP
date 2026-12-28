# Database, migration, dan seeder

Database layer bersifat opsional dan memakai PDO bawaan PHP; tidak ada ORM dependency. Driver yang dipakai ditentukan oleh DSN di `config/database.php`/environment. Starter memberi contoh DSN SQLite; MySQL schema juga disediakan.

## Koneksi dan parameter binding

```php
$manager = new BravoPHP\Database\ConnectionManager($config->get('database.connections'));
$db = $manager->connection();
$rows = $db->execute(
    'SELECT id, email FROM users WHERE email = :email',
    ['email' => $email],
)->fetchAll();
```

Value selalu dipasang melalui PDO prepared statement. Jangan konkatenasi input pengguna ke query atau identifier. `QueryBuilder` memvalidasi nama tabel/kolom sebagai identifier alfanumerik/underscore, mengikat value, dan menyediakan `select`, `where`, `orderBy`, `limit`, `get`, dan `first`.

```php
$users = (new BravoPHP\Database\QueryBuilder($db, 'users'))
    ->select(['id', 'email'])
    ->where('role_id', '=', 2)
    ->orderBy('id', 'DESC')
    ->limit(20)
    ->get();
```

Identifier dinamis harus dipilih dari allow-list kode aplikasi. `Connection::transaction()` meng-commit jika callback berhasil dan rollback lalu melempar ulang exception jika gagal.

## Migrations

Buat migration skeleton dengan `php bravo make:migration create_audit_entries_table`, edit SQL sesuai database target, kemudian jalankan:

```sh
php bravo db:migrate
```

Migration mengembalikan callable `PDO`, tidak perlu mewarisi base class:

```php
return static function (PDO $pdo): void {
    $pdo->exec('CREATE TABLE audit_entries (id INTEGER PRIMARY KEY, message TEXT NOT NULL)');
};
```

Migrator mencatat basename file pada tabel `bravo_migrations` dan menerapkan file yang belum tercatat secara urut. SQLite menjalankan tiap migration dalam transaksi. MySQL melakukan implicit commit pada DDL, sehingga migration MySQL tidak atomik dan dapat meninggalkan schema parsial jika gagal. Migration bersifat forward-only; uji di staging, siapkan pemulihan untuk kegagalan parsial, dan backup sebelum deployment.

## Seeder

`Database\Seeders\RoleSeeder` menambahkan peran secara idempoten. `AdminUserSeeder` mensyaratkan `ADMIN_PASSWORD` minimal 16 karakter dan tidak menimpa pengguna yang sudah ada. Sebelum menjalankan `php bravo db:seed`, ganti contoh berikut dengan alamat email dan kata sandi administrator yang unik dan kuat:

```sh
ADMIN_EMAIL=admin@contoh.test ADMIN_PASSWORD='GANTI_DENGAN_PASSWORD_UNIK_MINIMAL_16_KARAKTER' php bravo db:seed
```

Jangan gunakan nilai contoh sebagai kredensial sebenarnya atau menyimpan kata sandi administrator di source code.

## Schema support

`database/schemas/bravophp_sqlite.sql` untuk SQLite dan `bravophp_mysql.sql` untuk MySQL. SQLite membutuhkan `pdo_sqlite`; MySQL membutuhkan `pdo_mysql`. Tipe identifier dan batas transaksi bisa berbeda antardriver, jadi jalankan migration di backend staging yang sama sebelum production.

Jalankan tes integrasi MySQL hanya terhadap database test yang kosong dan disposable:

```sh
BRAVO_MYSQL_DSN='mysql:host=127.0.0.1;dbname=bravolite_test;charset=utf8mb4' \
BRAVO_MYSQL_USER=bravo_test \
BRAVO_MYSQL_PASSWORD='PASSWORD_DATABASE_TEST' \
php tests/mysql-integration.php
```

## Pagination

`Pagination` menyimpan items, total, per-page, dan current page serta menghitung jumlah halaman. Query paginated production harus menghitung total dengan query terpisah dan memvalidasi batas page size di layer aplikasi; jangan percaya nilai limit dari request.
