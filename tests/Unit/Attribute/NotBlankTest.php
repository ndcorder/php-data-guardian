<?php

declare(strict_types=1);

use DataGuardian\Attribute\NotBlank;

$dummy = new stdClass();

it('fails on null', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate(null, $dummy))->toBe('This value must not be blank.');
});

it('fails on empty string', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate('', $dummy))->toBe('This value must not be blank.');
});

it('fails on whitespace-only string', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate('   ', $dummy))->toBe('This value must not be blank.');
});

it('fails on empty array', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate([], $dummy))->toBe('This value must not be blank.');
});

it('passes on non-blank string', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate('hello', $dummy))->toBeNull();
});

it('passes on zero', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate(0, $dummy))->toBeNull();
});

it('passes on false', function () use ($dummy): void {
    $rule = new NotBlank();
    expect($rule->validate(false, $dummy))->toBeNull();
});

it('uses custom message', function () use ($dummy): void {
    $rule = new NotBlank(message: 'Required!');
    expect($rule->validate('', $dummy))->toBe('Required!');
});

it('returns correct name', function (): void {
    expect((new NotBlank())->getName())->toBe('NotBlank');
});
