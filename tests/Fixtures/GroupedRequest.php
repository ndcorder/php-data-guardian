<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\Email;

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
    ) {}
}
