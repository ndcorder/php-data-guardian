<?php

declare(strict_types=1);

use DataGuardian\Error\ValidationError;

it('creates immutable error objects', function (): void {
    $error = new ValidationError(
        propertyPath: 'email',
        message: 'Invalid email',
        rule: 'Email',
        parameters: [],
        invalidValue: 'bad',
    );

    expect($error->propertyPath)->toBe('email');
    expect($error->message)->toBe('Invalid email');
    expect($error->rule)->toBe('Email');
    expect($error->invalidValue)->toBe('bad');
});

it('serializes to array', function (): void {
    $error = new ValidationError(
        propertyPath: 'age',
        message: 'Too young',
        rule: 'Range',
        parameters: ['min' => 18],
        invalidValue: 10,
    );

    $array = $error->toArray();

    expect($array)->toBe([
        'propertyPath' => 'age',
        'message' => 'Too young',
        'rule' => 'Range',
        'parameters' => ['min' => 18],
        'invalidValue' => 10,
    ]);
});
