<?php

declare(strict_types=1);

namespace DataGuardian\Validator;

final readonly class ValidationPlan
{
    /**
     * @param list<PropertyRules> $properties
     */
    public function __construct(
        public string $className,
        public array $properties,
    ) {
    }
}
