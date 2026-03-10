<?php

declare(strict_types=1);

use DataGuardian\Tests\Fixtures\GroupedRequest;
use DataGuardian\Validator\Validator;

it('validates default group only when no groups specified', function (): void {
    $validator = new Validator();
    // name has no group (default), email has create group, id has update group
    $dto = new GroupedRequest(name: '', email: '', id: '');

    $result = $validator->validate($dto);

    // Only name should fail (default group)
    expect($result->hasErrors())->toBeTrue();
    expect($result->getErrors())->toHaveCount(1);
    expect($result->getErrors()[0]->propertyPath)->toBe('name');
});

it('validates create group', function (): void {
    $validator = new Validator();
    $dto = new GroupedRequest(name: 'John', email: '', id: '');

    $result = $validator->validate($dto, groups: ['create']);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('email');
    expect($paths)->not->toContain('id');
});

it('validates update group', function (): void {
    $validator = new Validator();
    $dto = new GroupedRequest(name: 'John', email: '', id: '');

    $result = $validator->validate($dto, groups: ['update']);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('id');
    expect($paths)->not->toContain('email');
});

it('validates multiple groups', function (): void {
    $validator = new Validator();
    $dto = new GroupedRequest(name: 'John', email: '', id: '');

    $result = $validator->validate($dto, groups: ['create', 'update']);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('email');
    expect($paths)->toContain('id');
});

it('includes default group when explicitly requested', function (): void {
    $validator = new Validator();
    $dto = new GroupedRequest(name: '', email: '', id: '');

    $result = $validator->validate($dto, groups: ['default', 'create']);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('name');
    expect($paths)->toContain('email');
});
