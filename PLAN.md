# Implementation Plan

## Critical Path

1. Core interfaces and base types
2. Built-in rule attributes
3. Validation plan builder (reflection)
4. Validator engine
5. Typed error objects
6. Nested object/collection validation
7. Conditional rules
8. Validation groups
9. Custom rule support
10. Caching layer
11. Tests + PHPStan compliance

## Task Breakdown

### Task 1: Core Interfaces & Types
- `RuleInterface` — contract for all rules
- `ValidationError` — typed error value object
- `ValidationResult` — collection of errors with `hasErrors()`, `getErrors()`
- `ValidationGroup` enum or class

### Task 2: Built-in Rule Attributes
- `#[NotBlank]` — value must not be empty/null
- `#[Email]` — valid email format
- `#[Length(min, max)]` — string length bounds
- `#[Range(min, max)]` — numeric range bounds
- `#[Pattern(regex)]` — regex match
- `#[NotNull]` — value must not be null
- `#[Type(type)]` — type check

### Task 3: Validation Plan Builder
- Reflect on class attributes to build a `ValidationPlan`
- `ValidationPlan` holds property→rules mappings
- Cache plan after first build per class

### Task 4: Validator Engine
- `Validator` class — main entry point
- Accepts an object, builds/retrieves plan, executes rules
- Returns `ValidationResult`

### Task 5: Nested Object Validation
- `#[Valid]` attribute to trigger recursive validation
- Support nested objects and typed collections (arrays)
- Path-aware error reporting: `addresses[0].zipCode`

### Task 6: Conditional Rules
- `#[RequiredIf(field, value)]` — conditional required
- `#[When(callback)]` — callback-based condition

### Task 7: Validation Groups
- Rules accept a `groups` parameter
- Validator accepts groups to apply
- Default group applies when none specified

### Task 8: Custom Rules
- Users implement `RuleInterface` as an attribute
- Validator auto-discovers custom rule attributes

### Task 9: Caching
- `CacheInterface` (PSR-16 compatible)
- `ArrayCache` (in-memory, default)
- `FileCache` for production use

### Task 10: Integration & Polish
- Ensure all public APIs are consistent
- PHPStan level 9 clean
- Comprehensive test suite

## Architecture Decisions

- **Stateless rules**: Rules don't hold state; they receive value + context
- **Readonly value objects**: ValidationError, ValidationResult are immutable
- **Reflection caching**: Plans built once per class, stored in cache
- **No framework coupling**: Zero runtime deps, PSR-16 for optional cache
- **Attributes as rules**: Each rule is both an Attribute and implements RuleInterface

## API Surface

```php
// Main entry point
$validator = new Validator();
$result = $validator->validate($object);
$result = $validator->validate($object, groups: ['create']);

// Result inspection
$result->hasErrors(): bool
$result->getErrors(): array<ValidationError>
$result->toArray(): array
$result->toJson(): string

// Error structure
$error->propertyPath  // e.g. "addresses[0].zipCode"
$error->message       // human-readable message
$error->rule          // rule class name
$error->parameters    // rule parameters
$error->invalidValue  // the failing value
```
