<?php

declare(strict_types=1);

namespace BravoPHP\Security;

use BravoPHP\Contracts\RateLimiterInterface;
use RuntimeException;

final class RateLimiter implements RateLimiterInterface
{
    public function __construct(private readonly string $directory)
    {
    }

    public function allow(string $key, int $limit, int $windowSeconds): bool
    {
        if ($limit < 1 || $windowSeconds < 1) {
            throw new RuntimeException('Rate limit and window must be positive.');
        }
        if (!is_dir($this->directory) && !mkdir($this->directory, 0750, true) && !is_dir($this->directory)) {
            throw new RuntimeException('Unable to create rate-limit storage directory.');
        }
        $file = rtrim($this->directory, DIRECTORY_SEPARATOR) . '/'
            . hash('sha256', $key) . '.json';
        $handle = fopen($file, 'c+');
        if ($handle === false) {
            throw new RuntimeException('Unable to open rate-limit record.');
        }
        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('Unable to lock rate-limit record.');
            }
            $contents = stream_get_contents($handle);
            if (!is_string($contents)) {
                throw new RuntimeException('Unable to read rate-limit record.');
            }
            $record = $contents === '' ? null : json_decode($contents, true);
            if ($contents !== '' && (json_last_error() !== JSON_ERROR_NONE || !is_array($record))) {
                throw new RuntimeException('Rate-limit record is corrupt.');
            }
            $now = time();
            if ($record === null) {
                $record = ['start' => $now, 'count' => 0];
            } elseif (!is_array($record) || !isset($record['start'], $record['count'])
                || !is_int($record['start']) || !is_int($record['count'])
                || $record['count'] < 0) {
                throw new RuntimeException('Rate-limit record is corrupt.');
            } elseif ($now - $record['start'] >= $windowSeconds) {
                $record = ['start' => $now, 'count' => 0];
            }
            $allowed = (int) $record['count'] < $limit;
            if ($allowed) {
                ++$record['count'];
            }
            rewind($handle);
            if (!ftruncate($handle, 0)) {
                throw new RuntimeException('Unable to truncate rate-limit record.');
            }
            $encoded = json_encode($record, JSON_THROW_ON_ERROR);
            if (fwrite($handle, $encoded) !== strlen($encoded) || !fflush($handle)) {
                throw new RuntimeException('Unable to write rate-limit record.');
            }
            flock($handle, LOCK_UN);
            return $allowed;
        } finally {
            fclose($handle);
        }
    }
}
