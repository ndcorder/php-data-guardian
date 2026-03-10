<?php

declare(strict_types=1);

use DataGuardian\Tests\Fixtures\CustomRuleDto;
use DataGuardian\Validator\Validator;

it('validates with custom rule attribute', function (): void {
    $validator = new Validator();
    $dto = new CustomRuleDto(code: 'ABC');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeFalse();
});

it('fails custom rule when value is lowercase', function (): void {
    $validator = new Validator();
    $dto = new CustomRuleDto(code: 'abc');

    $result = $validator->validate($dto);

    expect($result->hasErrors())->toBeTrue();
    expect($result->getErrors()[0]->rule)->toBe('Uppercase');
    expect($result->getErrors()[0]->message)->toBe('This value must be uppercase.');
});
