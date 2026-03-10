<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\NotBlank;

final class CustomRuleDto
{
    public function __construct(
        #[NotBlank]
        #[Uppercase]
        public readonly string $code,
    ) {
    }
}
