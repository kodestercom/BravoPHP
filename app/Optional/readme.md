# Optional integrations

BravoPHP keeps the default request path small. Optional adapters live in this directory and are not loaded automatically:

- `Async/StateResetHook.php` resets explicitly registered stateful services after a long-lived worker handles a request.
- `Extensions/CustomTemplateHelpers.php` demonstrates an application-defined helper object; it does not patch the framework template engine.
- `Shell/ExampleShellCommand.php` demonstrates a small CLI task.

The Swoole, Workerman, and RoadRunner examples at the project root are integration points, not required Composer packages. Install and review those tools in the consuming application and test request isolation before production use.
