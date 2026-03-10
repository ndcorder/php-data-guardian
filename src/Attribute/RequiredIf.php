<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class RequiredIf extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $field,
        public readonly mixed $value,
        public readonly string $message = 'This field is required.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        $ref = new \ReflectionObject($object);

        if (!$ref->hasProperty($this->field)) {
            return null;
        }

        $prop = $ref->getProperty($this->field);
        $prop->setAccessible(true);

        if (!$prop->isInitialized($object)) {
            return null;
        }

        $fieldValue = $prop->getValue($object);

        if ($fieldValue !== $this->value) {
            return null;
        }

        // The condition is met — this field is required
        if ($value === null || $value === '' || $value === []) {
            return $this->message;
        }

        return null;
    }

    public function getParameters(): array
    {
        return [
            'field' => $this->field,
            'value' => $this->value,
        ];
    }
}
