<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Pattern extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $regex,
        public readonly string $message = 'This value does not match the expected pattern.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_string($value) && !is_int($value) && !is_float($value)) {
            return $this->message;
        }

        if (preg_match($this->regex, (string) $value) !== 1) {
            return $this->message;
        }

        return null;
    }

    public function getParameters(): array
    {
        return ['regex' => $this->regex];
    }
}
