<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Valid
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly array $groups = [],
    ) {
    }
}
