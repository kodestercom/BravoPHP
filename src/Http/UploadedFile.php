<?php

declare(strict_types=1);

namespace BravoPHP\Http;

use RuntimeException;

final class UploadedFile
{
    /** @param array<string, mixed> $file */
    public function __construct(private readonly array $file)
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
            || !isset($file['tmp_name'], $file['name'])
            || !is_string($file['tmp_name'])
            || !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('The uploaded file is invalid or incomplete.');
        }
    }

    public function originalName(): string
    {
        return basename((string) $this->file['name']);
    }

    public function size(): int
    {
        return (int) ($this->file['size'] ?? 0);
    }

    public function detectedMimeType(): string
    {
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        return $finfo->file((string) $this->file['tmp_name']) ?: 'application/octet-stream';
    }

    public function moveTo(string $directory, ?string $name = null): string
    {
        if (!is_dir($directory) && !mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException("Unable to create upload directory: {$directory}");
        }
        $targetName = $name ?? bin2hex(random_bytes(16));
        if ($targetName === '' || basename($targetName) !== $targetName) {
            throw new RuntimeException('Upload destination must be a plain filename.');
        }
        $target = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $targetName;
        if (!move_uploaded_file((string) $this->file['tmp_name'], $target)) {
            throw new RuntimeException('Unable to move uploaded file.');
        }
        return $target;
    }
}
