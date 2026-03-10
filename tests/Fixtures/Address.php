<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\Pattern;

final class Address
{
    public function __construct(
        #[NotBlank]
        public readonly string $street,
        #[NotBlank]
        public readonly string $city,
        #[NotBlank]
        #[Pattern(regex: '/^\d{5}$/')]
        public readonly string $zipCode,
    ) {
    }
}
