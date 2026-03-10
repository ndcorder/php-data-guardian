<?php

declare(strict_types=1);

use DataGuardian\Attribute\Type;

$dummy = new stdClass();

it('passes on correct int type', function () use ($dummy): void {
    $rule = new Type(type: 'int');
    expect($rule->validate(42, $dummy))->toBeNull();
});

it('fails on wrong int type', function () use ($dummy): void {
    $rule = new Type(type: 'int');
    expect($rule->validate('42', $dummy))->toBe('This value should be of type int.');
});

it('passes on correct string type', function () use ($dummy): void {
    $rule = new Type(type: 'string');
    expect($rule->validate('hello', $dummy))->toBeNull();
});

it('passes on correct bool type', function () use ($dummy): void {
    $rule = new Type(type: 'bool');
    expect($rule->validate(true, $dummy))->toBeNull();
});

it('passes on correct array type', function () use ($dummy): void {
    $rule = new Type(type: 'array');
    expect($rule->validate([1, 2], $dummy))->toBeNull();
});

it('passes on null', function () use ($dummy): void {
    $rule = new Type(type: 'int');
    expect($rule->validate(null, $dummy))->toBeNull();
});

it('passes on numeric check', function () use ($dummy): void {
    $rule = new Type(type: 'numeric');
    expect($rule->validate('42.5', $dummy))->toBeNull();
    expect($rule->validate(42, $dummy))->toBeNull();
});

it('checks class instances', function () use ($dummy): void {
    $rule = new Type(type: \stdClass::class);
    expect($rule->validate(new \stdClass(), $dummy))->toBeNull();
    expect($rule->validate('not_object', $dummy))->not->toBeNull();
});
