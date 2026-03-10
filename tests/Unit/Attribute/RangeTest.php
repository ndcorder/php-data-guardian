<?php

declare(strict_types=1);

use DataGuardian\Attribute\Range;

$dummy = new stdClass();

it('passes when within range', function () use ($dummy): void {
    $rule = new Range(min: 1, max: 100);
    expect($rule->validate(50, $dummy))->toBeNull();
});

it('fails when below min', function () use ($dummy): void {
    $rule = new Range(min: 18);
    expect($rule->validate(10, $dummy))->toBe('This value should be 18 or more.');
});

it('fails when above max', function () use ($dummy): void {
    $rule = new Range(max: 120);
    expect($rule->validate(200, $dummy))->toBe('This value should be 120 or less.');
});

it('passes on null', function () use ($dummy): void {
    $rule = new Range(min: 1);
    expect($rule->validate(null, $dummy))->toBeNull();
});

it('accepts floats', function () use ($dummy): void {
    $rule = new Range(min: 0.5, max: 9.9);
    expect($rule->validate(5.5, $dummy))->toBeNull();
});

it('fails on non-numeric', function () use ($dummy): void {
    $rule = new Range(min: 1);
    expect($rule->validate('abc', $dummy))->toBe('This value should be a number.');
});

it('passes at exact boundaries', function () use ($dummy): void {
    $rule = new Range(min: 1, max: 10);
    expect($rule->validate(1, $dummy))->toBeNull();
    expect($rule->validate(10, $dummy))->toBeNull();
});
