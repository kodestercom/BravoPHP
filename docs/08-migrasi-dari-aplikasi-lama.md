# Memindahkan aplikasi PHP yang sudah ada

BravoPHP adalah framework baru untuk aplikasi PHP; framework ini **bukan pengganti drop-in** untuk aplikasi lama. Tidak ada konverter otomatis untuk routing, controller, konfigurasi, session, skema database, addon, atau integrasi pihak ketiga. Migrasi bertahap berarti memindahkan dan memverifikasi fungsi aplikasi sedikit demi sedikit sampai aplikasi lama tidak lagi melayani trafik.

## Rencana migrasi bertahap

1. **Inventarisasi aplikasi.** Catat halaman dan endpoint, aturan URL/rewrite, tabel dan relasi database, format session/login, file upload, tugas terjadwal, queue, email, pembayaran/webhook, lisensi, unduhan, addon, dan integrasi eksternal.
2. **Buat baseline.** Simpan backup source/database/file, rekam perilaku penting dengan acceptance test atau contract test, dan siapkan lingkungan staging yang setara dengan production. Jangan jadikan perubahan framework sebagai kesempatan untuk mengubah kontrak API tanpa rencana versi.
3. **Siapkan aplikasi BravoPHP terpisah.** Pasang framework di staging atau subdomain/path yang belum melayani trafik utama. Pastikan document root menunjuk ke `public/`, konfigurasi `.env` dan secret berbeda dari production, serta migration aman di database salinan.
4. **Pilih modul kecil berisiko rendah.** Pindahkan satu halaman atau endpoint sederhana. Implementasikan ulang menggunakan route, middleware, controller/service, view, dan repository BravoPHP; jangan sekadar memanggil file PHP lama lalu menganggap modul telah dimigrasikan.
5. **Pertahankan data dengan hati-hati.** Petakan tabel lama ke repository dan query prepared statement. Jangan mengganti atau menjalankan ulang schema pada database production secara langsung. Buat migration baru yang forward-only, uji pada salinan database, dan sediakan backup serta rencana rollback.
6. **Migrasikan identitas dan sesi secara eksplisit.** Password hash hanya bisa dipertahankan jika algoritme/format lama dapat diverifikasi oleh PHP `password_verify()`; uji sebelum cutover dan sediakan alur reset password. Session lama tidak otomatis terbaca oleh BravoPHP; rencanakan login ulang atau mekanisme handoff yang ditinjau keamanannya.
7. **Pindahkan proses yang punya efek samping secara terpisah.** Pembayaran, webhook, lisensi, download ber-token, email, dan queue perlu idempotency, validasi signature/authorization, serta contract test. Jangan menjalankan handler lama dan baru bersamaan untuk efek yang sama tanpa deduplikasi.
8. **Alihkan trafik per route.** Gunakan reverse proxy atau aturan web server untuk mengarahkan route yang sudah selesai ke aplikasi baru, sementara route yang belum dipindahkan tetap dilayani aplikasi lama. Pastikan cookie path/domain, CSRF, redirect login, URL absolut, dan callback eksternal tidak berbenturan.
9. **Pantau dan siapkan rollback.** Bandingkan hasil halaman/API, error log, metrik, dan perilaku database. Alihkan route kembali jika ada regresi; simpan data yang ditulis aplikasi baru dalam format yang tetap dapat dibaca aplikasi lama selama masa transisi.
10. **Selesaikan cutover.** Pindahkan sisa modul, cron/worker, file publik/private, dan integrasi. Hentikan aplikasi lama hanya setelah seluruh route dan proses latar belakang terinventarisasi, diuji, dan rencana rollback tidak lagi diperlukan.

## Batasan yang perlu direncanakan

- Rute lama seperti `admin/foo.php` atau rewrite `.htaccess` tidak otomatis menjadi route BravoPHP.
- Koneksi PDO, konfigurasi database, transaksi, dan bentuk skema perlu dipetakan; migration BravoPHP tidak mengonversi schema lama.
- Middleware auth, role, CSRF, CORS, rate limit, dan security headers harus dipasang pada jalur yang tepat. Jangan mengandalkan proteksi implisit.
- Integrasi server-specific, dependency Composer, ekstensi PHP, proses worker, dan kebijakan upload harus diuji di versi/runtime target.
- Lulusnya suite framework bukan bukti bahwa semua fitur aplikasi yang dimigrasikan setara atau aman. Jalankan test aplikasi dan deployment staging sendiri.

## Checklist sebelum tiap route dipindahkan

- [ ] Perilaku lama dan kontrak input/output dicatat dan punya test.
- [ ] Authorization, validasi, CSRF/CORS, serta batas rate sesuai jalur penggunaan.
- [ ] Query menggunakan binding parameter dan output view di-escape.
- [ ] File/upload, session, log, dan secret tidak terekspos oleh document root.
- [ ] Efek samping aman terhadap retry/permintaan ganda.
- [ ] Migration dan rollback diuji pada salinan database.
- [ ] TLS, cookie Secure, trusted proxy, dan redirect diuji pada staging.
