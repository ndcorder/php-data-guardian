<?php

declare(strict_types=1);

namespace DataGuardian\Validator;

use DataGuardian\Rule\RuleInterface;

final readonly class PropertyRules
{
    /**
     * @param list<RuleInterface> $rules
     */
    public function __construct(
        public string $propertyName,
        public array $rules,
        public bool $validateNested,
        public bool $isCollection,
    ) {
    }
}
