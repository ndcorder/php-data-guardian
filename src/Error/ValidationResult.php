<?php

declare(strict_types=1);

namespace DataGuardian\Error;

final class ValidationResult implements \Countable
{
    /** @var list<ValidationError> */
    private array $errors = [];

    public function addError(ValidationError $error): void
    {
        $this->errors[] = $error;
    }

    public function merge(self $other, string $pathPrefix = ''): void
    {
        foreach ($other->getErrors() as $error) {
            $path = $pathPrefix !== ''
                ? $pathPrefix . '.' . $error->propertyPath
                : $error->propertyPath;

            $this->addError(new ValidationError(
                propertyPath: $path,
                message: $error->message,
                rule: $error->rule,
                parameters: $error->parameters,
                invalidValue: $error->invalidValue,
            ));
        }
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    /**
     * @return list<ValidationError>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * @return list<array{propertyPath: string, message: string, rule: string, parameters: array<string, mixed>, invalidValue: mixed}>
     */
    public function toArray(): array
    {
        return array_map(
            static fn (ValidationError $error): array => $error->toArray(),
            $this->errors,
        );
    }

    public function count(): int
    {
        return count($this->errors);
    }

    public function toJson(int $flags = 0): string
    {
        return json_encode($this->toArray(), $flags | JSON_THROW_ON_ERROR);
    }
}
