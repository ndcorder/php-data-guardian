<?php

declare(strict_types=1);

namespace DataGuardian\Validator;

use DataGuardian\Attribute\Valid;
use DataGuardian\Rule\RuleInterface;
use ReflectionClass;

final class PlanBuilder
{
    /**
     * Build a validation plan for the given class.
     *
     * @param class-string $className
     */
    public function build(string $className): ValidationPlan
    {
        $reflection = new ReflectionClass($className);
        $properties = [];

        foreach ($reflection->getProperties() as $property) {
            $rules = [];
            $validateNested = false;
            $isCollection = false;

            foreach ($property->getAttributes() as $attribute) {
                $instance = $attribute->newInstance();

                if ($instance instanceof Valid) {
                    $validateNested = true;
                    $isCollection = $this->isCollectionProperty($property);
                    continue;
                }

                if ($instance instanceof RuleInterface) {
                    $rules[] = $instance;
                }
            }

            if ($rules !== [] || $validateNested) {
                $properties[] = new PropertyRules(
                    propertyName: $property->getName(),
                    rules: $rules,
                    validateNested: $validateNested,
                    isCollection: $isCollection,
                );
            }
        }

        return new ValidationPlan(
            className: $className,
            properties: $properties,
        );
    }

    private function isCollectionProperty(\ReflectionProperty $property): bool
    {
        $type = $property->getType();

        if ($type instanceof \ReflectionNamedType) {
            return $type->getName() === 'array';
        }

        return false;
    }
}
