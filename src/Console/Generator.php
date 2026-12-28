<?php

declare(strict_types=1);

namespace BravoPHP\Console;

use RuntimeException;

final class Generator
{
    private const TARGETS = [
        'controller' => ['app/Controllers', 'controller.stub'],
        'middleware' => ['app/Middlewares', 'middleware.stub'],
        'model' => ['app/Models', 'model.stub'],
        'service' => ['app/Services', 'service.stub'],
        'validator' => ['app/Validators', 'validator.stub'],
        'command' => ['app/Commands', 'command.stub'],
    ];

    public function __construct(private readonly string $root)
    {
    }

    public function make(string $kind, string $name): string
    {
        if ($kind === 'migration') {
            return $this->makeMigration($name);
        }
        if ($kind === 'module') {
            return $this->makeModule($name);
        }
        if (!isset(self::TARGETS[$kind])) {
            throw new RuntimeException("Unsupported generator target: {$kind}");
        }
        if (!preg_match('/^[A-Z][A-Za-z0-9]*(?:\/[A-Z][A-Za-z0-9]*)*$/', $name)) {
            throw new RuntimeException('Use a class name beginning with uppercase letters; nested names use /.');
        }
        [$base, $stub] = self::TARGETS[$kind];
        $parts = explode('/', $name);
        $class = array_pop($parts);
        $directory = $this->root . '/' . $base
            . ($parts === [] ? '' : '/' . implode('/', $parts));
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException("Unable to create target directory: {$directory}");
        }
        $target = $directory . '/' . $class . '.php';
        if (file_exists($target)) {
            throw new RuntimeException("Refusing to overwrite existing file: {$target}");
        }
        $template = file_get_contents($this->root . '/resources/stubs/' . $stub);
        if (!is_string($template)) {
            throw new RuntimeException("Unable to read generator stub: {$stub}");
        }
        $namespace = 'App\\' . str_replace('/', '\\', trim(substr($base, 4), '/'))
            . ($parts === [] ? '' : '\\' . implode('\\', $parts));
        $table = strtolower((string) preg_replace('/(?<!^)[A-Z]/', '_$0', $class));
        $table = match (true) {
            preg_match('/[^aeiou]y$/', $table) === 1 => substr($table, 0, -1) . 'ies',
            preg_match('/(?:s|x|z|ch|sh)$/', $table) === 1 => $table . 'es',
            default => $table . 's',
        };
        $contents = str_replace(
            ['{{namespace}}', '{{class}}', '{{table}}'],
            [$namespace, $class, $table],
            $template,
        );
        if (file_put_contents($target, $contents, LOCK_EX) === false) {
            throw new RuntimeException("Unable to create generated file: {$target}");
        }
        return $target;
    }

    private function makeMigration(string $name): string
    {
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $name)) {
            throw new RuntimeException('Migration name must be lowercase letters, digits, or underscores.');
        }
        $directory = $this->root . '/database/migrations';
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Unable to create migrations directory.');
        }
        $file = $directory . '/' . date('Y_m_d_His') . '_' . $name . '.php';
        if (file_exists($file)) {
            throw new RuntimeException('Migration already exists for this second; retry shortly.');
        }
        $table = preg_replace('/^create_(.+)_table$/', '$1', $name) ?? $name;
        $template = file_get_contents($this->root . '/resources/stubs/migration.stub');
        if (!is_string($template)
            || file_put_contents($file, str_replace('{{table}}', $table, $template), LOCK_EX) === false) {
            throw new RuntimeException('Unable to generate migration.');
        }
        return $file;
    }

    private function makeModule(string $name): string
    {
        if (!preg_match('/^[A-Z][A-Za-z0-9]*$/', $name)) {
            throw new RuntimeException('Module name must be a PascalCase identifier.');
        }
        $moduleRoot = $this->root . '/app/Modules/' . $name;
        foreach (['Controllers', 'Models', 'Views'] as $folder) {
            $directory = $moduleRoot . '/' . $folder;
            if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
                throw new RuntimeException("Unable to create module directory: {$directory}");
            }
        }
        $directory = $moduleRoot . '/Controllers';
        $controller = $directory . '/' . $name . 'Controller.php';
        if (file_exists($controller)) {
            throw new RuntimeException("Module already exists: {$name}");
        }
        $template = file_get_contents($this->root . '/resources/stubs/module.stub');
        if (!is_string($template)
            || file_put_contents($controller, str_replace('{{class}}', $name, $template), LOCK_EX) === false) {
            throw new RuntimeException('Unable to generate module controller.');
        }
        $route = $moduleRoot . '/routes.php';
        $controllerClass = $name . 'Controller';
        $routeContents = "<?php\n\ndeclare(strict_types=1);\n\nuse App\\Modules\\{$name}\\Controllers\\{$controllerClass};\n"
            . "use BravoPHP\\Routing\\Router;\n\nreturn static function (Router \$router, {$controllerClass} \$controller): void {\n"
            . "    \$router->group('/" . strtolower($name) . "', static function (Router \$routes) use (\$controller): void {\n"
            . "        \$routes->get('/', [\$controller, 'index']);\n    });\n};\n";
        if (file_put_contents($route, $routeContents, LOCK_EX) === false) {
            throw new RuntimeException('Unable to generate module routes.');
        }
        return $controller;
    }
}
