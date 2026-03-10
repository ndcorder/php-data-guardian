<?php

declare(strict_types=1);

namespace DataGuardian\Rule;

interface RuleInterface
{
    /**
     * Validate a value against this rule.
     *
     * @param mixed $value The value to validate
     * @param object $object The object being validated
     * @return string|null Error message if validation fails, null if it passes
     */
    public function validate(mixed $value, object $object): ?string;

    /**
     * Get the rule name identifier.
     */
    public function getName(): string;

    /**
     * Get the rule parameters for error reporting.
     *
     * @return array<string, mixed>
     */
    public function getParameters(): array;

    /**
     * Get the validation groups this rule belongs to.
     *
     * @return list<string>
     */
    public function getGroups(): array;
}
