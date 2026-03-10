<?php

declare(strict_types=1);

use DataGuardian\Attribute\Email;

$dummy = new stdClass();

it('passes on valid email', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate('user@example.com', $dummy))->toBeNull();
});

it('fails on invalid email', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate('not-an-email', $dummy))->toBe('This value is not a valid email address.');
});

it('passes on null (nullable)', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate(null, $dummy))->toBeNull();
});

it('passes on empty string', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate('', $dummy))->toBeNull();
});

it('fails on non-string', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate(123, $dummy))->toBe('This value is not a valid email address.');
});

it('fails on email without domain', function () use ($dummy): void {
    $rule = new Email();
    expect($rule->validate('user@', $dummy))->not->toBeNull();
});
