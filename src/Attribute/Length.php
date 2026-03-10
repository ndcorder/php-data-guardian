<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Length extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly ?int $min = null,
        public readonly ?int $max = null,
        public readonly string $minMessage = 'This value is too short. It should have {{ min }} characters or more.',
        public readonly string $maxMessage = 'This value is too long. It should have {{ max }} characters or less.',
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
            return 'This value should be a string.';
        }

        $length = mb_strlen($value);

        if ($this->min !== null && $length < $this->min) {
            return str_replace('{{ min }}', (string) $this->min, $this->minMessage);
        }

        if ($this->max !== null && $length > $this->max) {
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
