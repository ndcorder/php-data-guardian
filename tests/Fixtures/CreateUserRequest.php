<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\Email;
use DataGuardian\Attribute\Length;
use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\Range;

final class CreateUserRequest
{
    public function __construct(
        #[NotBlank]
        #[Length(min: 2, max: 50)]
        public readonly string $name,
        #[NotBlank]
        #[Email]
        public readonly string $email,
        #[Range(min: 18, max: 120)]
        public readonly int $age,
    ) {
    }
}
