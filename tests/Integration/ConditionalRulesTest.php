<?php

declare(strict_types=1);

use DataGuardian\Tests\Fixtures\ConditionalRequest;
use DataGuardian\Validator\Validator;

it('does not require company name for personal type', function (): void {
    $validator = new Validator();
    $dto = new ConditionalRequest(type: 'personal', companyName: '', adminCode: '');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeFalse();
});

it('requires company name for business type', function (): void {
    $validator = new Validator();
    $dto = new ConditionalRequest(type: 'business', companyName: '', adminCode: '');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('companyName');
});

it('passes when business has company name', function (): void {
    $validator = new Validator();
    $dto = new ConditionalRequest(type: 'business', companyName: 'Acme Inc', adminCode: '');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeFalse();
});

it('requires admin code when callback returns true', function (): void {
    $validator = new Validator();
    $dto = new ConditionalRequest(type: 'admin', companyName: '', adminCode: '');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeTrue();
    $paths = array_map(fn ($e) => $e->propertyPath, $result->getErrors());
    expect($paths)->toContain('adminCode');
});

it('does not require admin code for non-admin', function (): void {
    $validator = new Validator();
    $dto = new ConditionalRequest(type: 'personal', companyName: '', adminCode: '');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeFalse();
});
