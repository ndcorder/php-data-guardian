<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\RequiredIf;
use DataGuardian\Attribute\When;

final class ConditionalRequest
{
    public function __construct(
        #[NotBlank]
        public readonly string $type,
        #[RequiredIf(field: 'type', value: 'business')]
        public readonly string $companyName,
        #[When(callback: 'isAdmin')]
        public readonly string $adminCode,
    ) {
    }

    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }
}
