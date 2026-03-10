<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class NotNull extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $message = 'This value must not be null.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null) {
            return $this->message;
        }

        return null;
    }
}
