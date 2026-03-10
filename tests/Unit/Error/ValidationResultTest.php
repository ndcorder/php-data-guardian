<?php

declare(strict_types=1);

use DataGuardian\Error\ValidationError;
use DataGuardian\Error\ValidationResult;

it('starts with no errors', function (): void {
    $result = new ValidationResult();
    expect($result->hasErrors())->toBeFalse();
    expect($result->getErrors())->toBeEmpty();
});

it('tracks added errors', function (): void {
    $result = new ValidationResult();
    $result->addError(new ValidationError('name', 'Required', 'NotBlank'));

    expect($result->hasErrors())->toBeTrue();
    expect($result->getErrors())->toHaveCount(1);
});

it('merges results with path prefix', function (): void {
    $parent = new ValidationResult();
    $child = new ValidationResult();
    $child->addError(new ValidationError('street', 'Required', 'NotBlank'));

    $parent->merge($child, 'address');

    expect($parent->getErrors()[0]->propertyPath)->toBe('address.street');
});

it('merges results without prefix', function (): void {
    $parent = new ValidationResult();
    $child = new ValidationResult();
    $child->addError(new ValidationError('name', 'Required', 'NotBlank'));

    $parent->merge($child);

    expect($parent->getErrors()[0]->propertyPath)->toBe('name');
});

it('is countable', function (): void {
    $result = new ValidationResult();
    expect(count($result))->toBe(0);

    $result->addError(new ValidationError('a', 'msg', 'Rule'));
    $result->addError(new ValidationError('b', 'msg', 'Rule'));

    expect(count($result))->toBe(2);
});

it('converts to JSON', function (): void {
    $result = new ValidationResult();
    $result->addError(new ValidationError('name', 'Required', 'NotBlank'));

    $json = $result->toJson(JSON_PRETTY_PRINT);
    $decoded = json_decode($json, true);

    expect($decoded)->toBeArray();
    expect($decoded[0]['propertyPath'])->toBe('name');
});
