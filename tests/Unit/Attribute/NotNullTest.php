<?php

declare(strict_types=1);

use DataGuardian\Attribute\NotNull;

$dummy = new stdClass();

it('fails on null', function () use ($dummy): void {
    $rule = new NotNull();
    expect($rule->validate(null, $dummy))->toBe('This value must not be null.');
});

it('passes on empty string', function () use ($dummy): void {
    $rule = new NotNull();
    expect($rule->validate('', $dummy))->toBeNull();
});

it('passes on zero', function () use ($dummy): void {
    $rule = new NotNull();
    expect($rule->validate(0, $dummy))->toBeNull();
});

it('passes on false', function () use ($dummy): void {
    $rule = new NotNull();
    expect($rule->validate(false, $dummy))->toBeNull();
});
