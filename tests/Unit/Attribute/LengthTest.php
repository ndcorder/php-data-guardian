<?php

declare(strict_types=1);

use DataGuardian\Attribute\Length;

$dummy = new stdClass();

it('passes when within bounds', function () use ($dummy): void {
    $rule = new Length(min: 2, max: 10);
    expect($rule->validate('hello', $dummy))->toBeNull();
});

it('fails when too short', function () use ($dummy): void {
    $rule = new Length(min: 5);
    expect($rule->validate('hi', $dummy))->toBe('This value is too short. It should have 5 characters or more.');
});

it('fails when too long', function () use ($dummy): void {
    $rule = new Length(max: 3);
    expect($rule->validate('hello', $dummy))->toBe('This value is too long. It should have 3 characters or less.');
});

it('passes on null', function () use ($dummy): void {
    $rule = new Length(min: 1);
    expect($rule->validate(null, $dummy))->toBeNull();
});

it('passes on empty string', function () use ($dummy): void {
    $rule = new Length(min: 1);
    expect($rule->validate('', $dummy))->toBeNull();
});

it('fails on non-string', function () use ($dummy): void {
    $rule = new Length(min: 1);
    expect($rule->validate(123, $dummy))->toBe('This value should be a string.');
});

it('handles multibyte strings', function () use ($dummy): void {
    $rule = new Length(min: 1, max: 5);
    expect($rule->validate('héllo', $dummy))->toBeNull();
});

it('returns parameters', function (): void {
    $rule = new Length(min: 2, max: 10);
    expect($rule->getParameters())->toBe(['min' => 2, 'max' => 10]);
});
