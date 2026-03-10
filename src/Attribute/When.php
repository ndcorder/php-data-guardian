<?php

declare(strict_types=1);

namespace DataGuardian\Attribute;

use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class When extends AbstractRule
{
    /**
     * @param list<string> $groups
     */
    public function __construct(
        public readonly string $callback,
        public readonly string $message = 'This field is required.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        $callable = [$object, $this->callback];

        if (!is_callable($callable)) {
            return null;
        }

        /** @var bool $conditionMet */
        $conditionMet = $callable();

        if (!$conditionMet) {
            return null;
        }

        if ($value === null || $value === '' || $value === []) {
            return $this->message;
        }

        return null;
    }

    public function getParameters(): array
    {
        return ['callback' => $this->callback];
    }
}
