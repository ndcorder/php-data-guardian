<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\Email;
use DataGuardian\Attribute\NotBlank;

final class GroupedRequest
{
    public function __construct(
        #[NotBlank]
        public readonly string $name,
        #[NotBlank(groups: ['create'])]
        #[Email(groups: ['create'])]
        public readonly string $email,
        #[NotBlank(groups: ['update'])]
        public readonly string $id,
    ) {
    }
}
