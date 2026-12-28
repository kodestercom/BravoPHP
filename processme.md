# Local development checklist

Run these checks before preparing a release:

1. `composer validate --strict`
2. `composer test`
3. `find src app routes config database public resources tests -name '*.php' -print0 | xargs -0 -n1 php -l`
4. Verify the default web route and `/api/v1/health` using the local development server.
5. On a disposable database, run `php bravo db:migrate`, seed with a temporary high-entropy admin password, and verify login/CSRF behavior.
6. Review generated files, deployment configuration, `LICENSE`, and docs; remove secrets and local storage files from the archive.

Optional database drivers, Swoole/Workerman/RoadRunner adapters, and production web-server settings must be validated in their target environments. A passing local unit suite is not a production security certification.
