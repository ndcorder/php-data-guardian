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
            $nestedGroups = [];

            foreach ($property->getAttributes() as $attribute) {
                $attributeClass = $attribute->getName();

                if (!class_exists($attributeClass)) {
                    continue;
                }

                if ($attributeClass === Valid::class || is_subclass_of($attributeClass, Valid::class)) {
                    /** @var Valid $validAttr */
                    $validAttr = $attribute->newInstance();
                    $validateNested = true;
                    $isCollection = $this->isCollectionProperty($property);
                    $nestedGroups = $validAttr->groups;
                    continue;
                }

                if (!is_subclass_of($attributeClass, RuleInterface::class)) {
                    continue;
                }

                /** @var RuleInterface $rule */
                $rule = $attribute->newInstance();
                $rules[] = $rule;
            }

            if ($rules !== [] || $validateNested) {
                $properties[] = new PropertyRules(
                    propertyName: $property->getName(),
                    rules: $rules,
                    validateNested: $validateNested,
                    isCollection: $isCollection,
                    nestedGroups: $nestedGroups,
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
