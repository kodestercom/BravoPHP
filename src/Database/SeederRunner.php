<?php

declare(strict_types=1);

namespace BravoPHP\Database;

use PDO;

final class SeederRunner
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @param list<callable(PDO): void> $seeders */
    public function run(array $seeders): void
    {
        foreach ($seeders as $seeder) {
            $seeder($this->pdo);
        }
    }
}
