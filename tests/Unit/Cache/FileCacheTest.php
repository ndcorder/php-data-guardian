<?php

declare(strict_types=1);

use DataGuardian\Cache\FileCache;

it('stores and retrieves values from files', function (): void {
    $dir = sys_get_temp_dir() . '/data-guardian-test-' . uniqid();
    $cache = new FileCache($dir);

    $cache->set('key', ['test' => 'data']);

    expect($cache->has('key'))->toBeTrue();
    expect($cache->get('key'))->toBe(['test' => 'data']);

    // Cleanup
    array_map('unlink', glob($dir . '/*') ?: []);
    rmdir($dir);
});

it('returns null for missing keys', function (): void {
    $dir = sys_get_temp_dir() . '/data-guardian-test-' . uniqid();
    $cache = new FileCache($dir);

    expect($cache->has('missing'))->toBeFalse();
    expect($cache->get('missing'))->toBeNull();

    rmdir($dir);
});

it('creates directory if it does not exist', function (): void {
    $dir = sys_get_temp_dir() . '/data-guardian-test-' . uniqid() . '/subdir';
    $cache = new FileCache($dir);

    expect(is_dir($dir))->toBeTrue();

    rmdir($dir);
});
