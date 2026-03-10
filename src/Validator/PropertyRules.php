<?php

declare(strict_types=1);

namespace DataGuardian\Validator;

use DataGuardian\Rule\RuleInterface;

final readonly class PropertyRules
{
    /**
     * @param list<RuleInterface> $rules
     * @param list<string> $nestedGroups
     */
    public function __construct(
        public string $propertyName,
        public array $rules,
        public bool $validateNested,
        public bool $isCollection,
        public array $nestedGroups = [],
    ) {
    }
}
