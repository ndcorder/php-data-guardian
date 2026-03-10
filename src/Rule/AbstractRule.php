<?php

declare(strict_types=1);

namespace DataGuardian\Rule;

abstract class AbstractRule implements RuleInterface
{
    /** @var list<string> */
    protected array $groups = [];

    public function getName(): string
    {
        $class = static::class;
        $parts = explode('\\', $class);

        return end($parts);
    }

    public function getParameters(): array
    {
        return [];
    }

    public function getGroups(): array
    {
        return $this->groups;
    }
}
