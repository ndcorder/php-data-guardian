<?php

declare(strict_types=1);

namespace DataGuardian\Cache;

final class FileCache implements CacheInterface
{
    public function __construct(
        private readonly string $directory,
    ) {
        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0o755, true);
        }
    }

    public function has(string $key): bool
    {
        return file_exists($this->getPath($key));
    }

    public function get(string $key): mixed
    {
        $path = $this->getPath($key);

        if (!file_exists($path)) {
            return null;
        }

        $content = file_get_contents($path);

        if ($content === false) {
            return null;
        }

        return unserialize($content);
    }

    public function set(string $key, mixed $value): void
    {
        $result = file_put_contents($this->getPath($key), serialize($value), LOCK_EX);

        if ($result === false) {
            throw new \RuntimeException('Failed to write cache file: ' . $this->getPath($key));
        }
    }

    private function getPath(string $key): string
    {
        return $this->directory . '/' . md5($key) . '.cache';
    }
}
