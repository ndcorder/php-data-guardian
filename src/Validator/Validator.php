<?php

declare(strict_types=1);

namespace DataGuardian\Validator;

use DataGuardian\Cache\ArrayCache;
use DataGuardian\Cache\CacheInterface;
use DataGuardian\Error\ValidationError;
use DataGuardian\Error\ValidationResult;

final class Validator
{
    private readonly PlanBuilder $planBuilder;
    private readonly CacheInterface $cache;

    public function __construct(
        ?CacheInterface $cache = null,
    ) {
        $this->planBuilder = new PlanBuilder();
        $this->cache = $cache ?? new ArrayCache();
    }

    /**
     * @param list<string> $groups
     */
    public function validate(object $object, array $groups = []): ValidationResult
    {
        $result = new ValidationResult();
        $plan = $this->getPlan($object::class);

        foreach ($plan->properties as $propertyRules) {
            $value = $this->getPropertyValue($object, $propertyRules->propertyName);

            // Apply rules
            foreach ($propertyRules->rules as $rule) {
                if (!$this->matchesGroups($rule->getGroups(), $groups)) {
                    continue;
                }

                $message = $rule->validate($value, $object);

                if ($message !== null) {
                    $result->addError(new ValidationError(
                        propertyPath: $propertyRules->propertyName,
                        message: $message,
                        rule: $rule->getName(),
                        parameters: $rule->getParameters(),
                        invalidValue: $value,
                    ));
                }
            }

            // Nested validation
            if ($propertyRules->validateNested && $value !== null) {
                if ($this->matchesGroups($propertyRules->nestedGroups, $groups)) {
                    $this->validateNested(
                        $value,
                        $propertyRules->propertyName,
                        $propertyRules->isCollection,
                        $groups,
                        $result,
                    );
                }
            }
        }

        return $result;
    }

    /**
     * @param class-string $className
     */
    private function getPlan(string $className): ValidationPlan
    {
        $cacheKey = 'plan:' . $className;

        if ($this->cache->has($cacheKey)) {
            /** @var ValidationPlan */
            return $this->cache->get($cacheKey);
        }

        $plan = $this->planBuilder->build($className);
        $this->cache->set($cacheKey, $plan);

        return $plan;
    }

    private function getPropertyValue(object $object, string $propertyName): mixed
    {
        $ref = new \ReflectionProperty($object, $propertyName);

        if (!$ref->isInitialized($object)) {
            return null;
        }

        return $ref->getValue($object);
    }

    /**
     * @param list<string> $ruleGroups
     * @param list<string> $validationGroups
     */
    private function matchesGroups(array $ruleGroups, array $validationGroups): bool
    {
        // No groups specified on validation call — run all rules in default group
        if ($validationGroups === []) {
            return $ruleGroups === [] || in_array('default', $ruleGroups, true);
        }

        // Rule has no groups — it belongs to default group
        if ($ruleGroups === []) {
            return in_array('default', $validationGroups, true);
        }

        return array_intersect($ruleGroups, $validationGroups) !== [];
    }

    /**
     * @param list<string> $groups
     */
    private function validateNested(
        mixed $value,
        string $path,
        bool $isCollection,
        array $groups,
        ValidationResult $result,
    ): void {
        if ($isCollection) {
            if (!is_array($value)) {
                return;
            }

            foreach ($value as $index => $item) {
                if (is_object($item)) {
                    $nestedResult = $this->validate($item, $groups);
                    $result->merge($nestedResult, $path . '[' . $index . ']');
                }
            }
        } elseif (is_object($value)) {
            $nestedResult = $this->validate($value, $groups);
            $result->merge($nestedResult, $path);
        }
    }
}
