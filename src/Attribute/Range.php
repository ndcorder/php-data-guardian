<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Range extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly int|float|null $min = null,
        public readonly int|float|null $max = null,
        public readonly string $minMessage = 'This value should be {{ min }} or more.',
        public readonly string $maxMessage = 'This value should be {{ max }} or less.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null) {
            return null;
        }

        if (!is_int($value) && !is_float($value)) {
            return 'This value should be a number.';
        }

        if ($this->min !== null && $value < $this->min) {
            return str_replace('{{ min }}', (string) $this->min, $this->minMessage);
        }

        if ($this->max !== null && $value > $this->max) {
            return str_replace('{{ max }}', (string) $this->max, $this->maxMessage);
        }

        return null;
    }

    public function getParameters(): array
    {
        return array_filter([
            'min' => $this->min,
            'max' => $this->max,
        ], static fn (mixed $v): bool => $v !== null);
    }
}
