<?php

declare(strict_types=1);

use DataGuardian\Tests\Fixtures\Address;
use DataGuardian\Tests\Fixtures\OrderRequest;
use DataGuardian\Validator\Validator;

it('validates nested objects', function (): void {
    $validator = new Validator();

    $order = new OrderRequest(
        orderId: 'ORD-001',
        billingAddress: new Address(street: '123 Main St', city: 'Springfield', zipCode: '12345'),
        addresses: [],
    );

    $result = $validator->validate($order);

    expect($result->hasErrors())->toBeFalse();
});

it('reports nested object errors with dot path', function (): void {
    $validator = new Validator();

    $order = new OrderRequest(
        orderId: 'ORD-001',
        billingAddress: new Address(street: '', city: 'Springfield', zipCode: '12345'),
        addresses: [],
    );

    $result = $validator->validate($order);

    expect($result->hasErrors())->toBeTrue();
    expect($result->getErrors()[0]->propertyPath)->toBe('billingAddress.street');
});

it('reports collection errors with indexed path', function (): void {
    $validator = new Validator();

    $order = new OrderRequest(
        orderId: 'ORD-001',
        billingAddress: new Address(street: '123 Main St', city: 'Springfield', zipCode: '12345'),
        addresses: [
            new Address(street: '456 Oak Ave', city: 'Shelbyville', zipCode: '67890'),
            new Address(street: '', city: '', zipCode: 'bad'),
        ],
    );

    $result = $validator->validate($order);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('addresses[1].street');
    expect($paths)->toContain('addresses[1].city');
    expect($paths)->toContain('addresses[1].zipCode');
});

it('validates deeply nested valid objects', function (): void {
    $validator = new Validator();

    $order = new OrderRequest(
        orderId: 'ORD-001',
        billingAddress: new Address(street: '123 Main', city: 'Town', zipCode: '99999'),
        addresses: [
            new Address(street: '456 Oak', city: 'City', zipCode: '11111'),
            new Address(street: '789 Elm', city: 'Village', zipCode: '22222'),
        ],
    );

    $result = $validator->validate($order);

    expect($result->hasErrors())->toBeFalse();
});
