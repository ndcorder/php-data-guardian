<?php

declare(strict_types=1);

use DataGuardian\Tests\Fixtures\CreateUserRequest;
use DataGuardian\Validator\Validator;

it('validates a valid DTO with no errors', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: 'John Doe', email: 'john@example.com', age: 25);

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeFalse();
    expect($result->getErrors())->toBeEmpty();
});

it('validates a DTO with multiple errors', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: '', email: 'invalid', age: 10);

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeTrue();
    expect($result->getErrors())->toHaveCount(3);
});

it('reports correct property paths', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: '', email: 'invalid', age: 10);

    $result = $validator->validate($dto);
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());

    expect($paths)->toContain('name', 'email', 'age');
});

it('reports correct rule names', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: '', email: 'bad', age: 10);

    $result = $validator->validate($dto);
    $rules = array_map(fn ($e) => $e->rule, $result->getErrors());

    expect($rules)->toContain('NotBlank', 'Email', 'Range');
});

it('serializes errors to array', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: '', email: 'john@example.com', age: 25);

    $result = $validator->validate($dto);
    $array = $result->toArray();

    expect($array)->toHaveCount(1);
    expect($array[0])->toHaveKeys(['propertyPath', 'message', 'rule', 'parameters', 'invalidValue']);
});

it('serializes errors to JSON', function (): void {
    $validator = new Validator();
    $dto = new CreateUserRequest(name: '', email: 'john@example.com', age: 25);

    $result = $validator->validate($dto);
    $json = $result->toJson();

    expect(json_decode($json, true))->toBeArray()->toHaveCount(1);
});

it('caches validation plans', function (): void {
    $validator = new Validator();
    $dto1 = new CreateUserRequest(name: 'Alice', email: 'alice@example.com', age: 30);
    $dto2 = new CreateUserRequest(name: 'Bob', email: 'bob@example.com', age: 25);

    $result1 = $validator->validate($dto1);
    $result2 = $validator->validate($dto2);

    expect($result1->hasErrors())->toBeFalse();
    expect($result2->hasErrors())->toBeFalse();
});
