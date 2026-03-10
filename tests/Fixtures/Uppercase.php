<?php

declare(strict_types=1);

namespace DataGuardian\Tests\Fixtures;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Uppercase extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $message = 'This value must be uppercase.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_string($value)) {
            return $this->message;
        }

        if ($value !== strtoupper($value)) {
            return $this->message;
        }

        return null;
    }
}
