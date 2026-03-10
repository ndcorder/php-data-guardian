<?php

declare(strict_types=1);

use DataGuardian\Attribute\Pattern;

$dummy = new stdClass();

it('passes on matching pattern', function () use ($dummy): void {
    $rule = new Pattern(regex: '/^\d{3}-\d{4}$/');
    expect($rule->validate('123-4567', $dummy))->toBeNull();
});

it('fails on non-matching pattern', function () use ($dummy): void {
    $rule = new Pattern(regex: '/^\d{3}-\d{4}$/');
    expect($rule->validate('abc', $dummy))->toBe('This value does not match the expected pattern.');
});

it('passes on null', function () use ($dummy): void {
    $rule = new Pattern(regex: '/^\d+$/');
    expect($rule->validate(null, $dummy))->toBeNull();
});

it('passes on empty string', function () use ($dummy): void {
    $rule = new Pattern(regex: '/^\d+$/');
    expect($rule->validate('', $dummy))->toBeNull();
});

it('accepts integer values', function () use ($dummy): void {
    $rule = new Pattern(regex: '/^\d+$/');
    expect($rule->validate(123, $dummy))->toBeNull();
});

it('returns parameters', function (): void {
    $rule = new Pattern(regex: '/^\d+$/');
    expect($rule->getParameters())->toBe(['regex' => '/^\d+$/']);
});
