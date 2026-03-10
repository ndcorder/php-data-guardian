<?php

declare(strict_types=1);

namespace DataGuardian\Cache;

interface CacheInterface
{
    public function has(string $key): bool;

    public function get(string $key): mixed;

    public function set(string $key, mixed $value): void;
}
