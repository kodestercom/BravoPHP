# Keamanan, auth, dan deployment

## Authentication

Password disimpan memakai `password_hash(PASSWORD_DEFAULT)` dan diperiksa dengan `password_verify()`. `AuthManager` menyimpan ID user di session dan melakukan session ID regeneration ketika login/logout. Cookie default `HttpOnly`, `SameSite=Lax`, path `/`; HTTPS perlu diaktifkan agar cookie secure.

`/login`, `/register`, dan `/logout` adalah contoh flow, bukan pengganti threat review aplikasi. Tambahkan lockout/rate limiting login, password reset aman, email verification, audit trail, role policy, expiry/revocation token, dan MFA sesuai risiko produk. User API demo membatasi JWT subject ke ID miliknya; aplikasi perlu authorization per-resource yang lengkap.

HS256 JWT membutuhkan secret random minimal 32 bytes. `php bravo app:setup` menghasilkan secret lokal. Simpan secret dengan secret manager production, rotasi dengan rencana invalidasi token, dan jangan pernah log access token.

## CSRF, XSS, SQL injection

- Form HTML berbasis cookie menyertakan `_token`; CSRF guard membandingkan token session menggunakan `hash_equals()`. Terapkan pada setiap route browser yang mengubah state, termasuk endpoint logout.
- View escaping memakai `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`; gunakan `$this->e()` untuk output text/attribute. Jangan menganggap `strip_tags()` sebagai sanitizer HTML rich-text.
- Query database menggunakan prepared statements untuk values. Identifier dari input user tidak aman; gunakan allow-list.
- Validasi input di server dengan `Validator`; validasi browser hanya untuk UX.

## Cryptography & rate limiting

`Encrypter` menggunakan AES-256-GCM (random 96-bit nonce dan authentication tag); key harus tepat 32 bytes atau hex 64 karakter. Key rotation dan penyimpanan ciphertext perlu dirancang aplikasi. Jangan gunakan fungsi ini untuk password—gunakan `PasswordHasher`.

`RateLimiter` memiliki backend `file` dan `database`. Default lokal adalah `file`; pada `APP_ENV=production`, backend default adalah `database`. Atur `RATE_LIMIT_DRIVER` hanya jika ingin mengganti default, dan jalankan `php bravo db:migrate` sebelum menerima trafik. Backend database yang sama membagikan hitungan rate-limit antar-node; backend file hanya cocok untuk satu host kecuali filesystem bersama benar-benar mendukung locking antar-node.

Rate limiter bersama **tidak** membuat session bersama. Session PHP default disimpan oleh handler PHP di filesystem lokal. Untuk multi-node, gunakan sticky sessions pada load balancer atau konfigurasi session handler bersama yang teruji; jangan menganggap database aplikasi otomatis menyimpan session.

Di balik TLS proxy, `SESSION_SECURE=auto` hanya mempercayai `X-Forwarded-Proto` jika alamat peer ada di `TRUSTED_PROXIES`. Batasi nilai itu ke alamat/CIDR proxy sebenarnya dan pastikan proxy menimpa header forwarded dari klien. Alternatifnya, tetapkan `SESSION_SECURE=true`. Uji cookie `Secure` dan HSTS dari jalur HTTPS deployment yang sebenarnya.

## Deployment checklist

- Document root hanya `public/`; deny dotfiles, `.env`, config/source, dan `storage/`.
- `APP_DEBUG=false`, HTTPS aktif, secret unik, cookie secure.
- Batasi permission storage dan jalankan worker dengan user non-root.
- CORS allow-list spesifik; hindari `*` pada API dengan cookie credential.
- Atur upload size/MIME policy, storage non-public, dan antivirus bila perlu.
- Database user memiliki hak minimum; backup dan restore diuji.
- Pantau error rate, queue lag, disk log, dan backup retention.
- Jalankan test dan migration staging sebelum production.

Contoh Apache, Nginx/PHP-FPM, Caddy, serta Docker ada di root project. Built-in server PHP tidak aman/dirancang untuk melayani production traffic. Dockerfile menggunakan Apache dengan document root `public/`; review image base tag, patch cadence, and secret handling sebelum deploy.
