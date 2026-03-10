<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class Type extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $type,
        public readonly string $message = 'This value should be of type {{ type }}.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null) {
            return null;
        }

        $valid = match ($this->type) {
            'int', 'integer' => is_int($value),
            'float', 'double' => is_float($value),
            'string' => is_string($value),
            'bool', 'boolean' => is_bool($value),
            'array' => is_array($value),
            'object' => is_object($value),
            'numeric' => is_numeric($value),
            'callable' => is_callable($value),
            default => $value instanceof $this->type,
        };

        if (!$valid) {
            return str_replace('{{ type }}', $this->type, $this->message);
        }

        return null;
    }

    public function getParameters(): array
    {
        return ['type' => $this->type];
    }
}
