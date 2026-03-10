<?php

declare(strict_types=1);

use DataGuardian\Cache\ArrayCache;

it('stores and retrieves values', function (): void {
    $cache = new ArrayCache();
    $cache->set('key', 'value');

    expect($cache->has('key'))->toBeTrue();
    expect($cache->get('key'))->toBe('value');
});

it('returns null for missing keys', function (): void {
    $cache = new ArrayCache();

    expect($cache->has('missing'))->toBeFalse();
    expect($cache->get('missing'))->toBeNull();
});

it('overwrites existing values', function (): void {
    $cache = new ArrayCache();
    $cache->set('key', 'first');
    $cache->set('key', 'second');

    expect($cache->get('key'))->toBe('second');
});
