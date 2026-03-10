<?php

declare(strict_types=1);

namespace DataGuardian\Error;

final readonly class ValidationError
{
    /**
     * @param array<string, mixed> $parameters
     */
    public function __construct(
        public string $propertyPath,
        public string $message,
        public string $rule,
        public array $parameters = [],
        public mixed $invalidValue = null,
    ) {
    }

    /**
     * @return array{propertyPath: string, message: string, rule: string, parameters: array<string, mixed>, invalidValue: mixed}
     */
    public function toArray(): array
    {
        return [
            'propertyPath' => $this->propertyPath,
            'message' => $this->message,
            'rule' => $this->rule,
            'parameters' => $this->parameters,
            'invalidValue' => $this->invalidValue,
        ];
    }
}
