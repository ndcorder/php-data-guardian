# php-data-guardian — Project Specification

**11. php-data-guardian**

*Attribute-driven validation for modern PHP --- fast, typed,
framework-agnostic.*

  --------------------- -------------------------------------------------
  **Language**          PHP 8.2+

  **Distribution**      Packagist (composer require
                        yourvendor/data-guardian)

  **Build Time**        10--14 days

  **License**           MIT

  **Category**          Validation Library / PHP
  --------------------- -------------------------------------------------

**Problem**

PHP validation is fragmented. Laravel's validator is 61.8× slower for
invalid data than alternatives. Using comprehensive validation outside
Laravel requires combining 3+ libraries (azjezz/psl, respect/validation,
PHPStan extensions). No modern, framework-agnostic library combines PHP
8.2+ features (readonly classes, enums, named arguments, attributes)
with type safety and competitive performance.

**Solution**

A validation library using PHP attributes to declare rules directly on
class properties. Validates DTOs, form inputs, and API payloads with
type-safe error reporting, nested object validation, and conditional
rules --- all without coupling to any framework.

**Core Features**

- **Attribute-based rules:** #[NotBlank], #[Email], #[Range(min: 1,
  max: 100)], #[Pattern(regex: '/...')], and custom rules defined
  as attributes.

- **Type-safe errors:** Validation errors are typed objects (not
  strings) with structured paths, rule names, and parameters.
  Serializable to JSON.

- **Nested validation:** Automatically validates nested objects and
  collections with path-aware error reporting (e.g.,
  addresses[0].zipCode).

- **Conditional rules:** #[RequiredIf(field: 'type', value:
  'business')], #[When(callback: 'isAdmin')] for dynamic
  validation logic.

- **Composable groups:** Validation groups allow different rule sets for
  create vs. update scenarios.

- **Custom rules:** Implement RuleInterface with a single validate()
  method to create custom rules. Auto-discovered via attributes.

**Technical Architecture**

Reflection-based attribute reader builds a validation plan per class
(cached after first use). The validator walks the plan, applying each
rule and collecting typed error objects. Rules are stateless and
side-effect-free. Validation plans are cacheable in production (APCu or
file cache). Heavy use of readonly classes and enums internally.
Benchmarked against Laravel, Respect, and Symfony validators.

**CLI / API Surface**

> // Define a validated DTO
>
> class CreateUserRequest {
>
> public function \_\_construct(
>
> #[NotBlank] #[Length(min: 2, max: 50)]
>
> public readonly string $name,
>
> #[NotBlank] #[Email]
>
> public readonly string $email,
>
> #[Range(min: 18, max: 120)]
>
> public readonly int $age,
>
> ) {}
>
> }
>
> $result = $validator->validate($dto);
>
> if ($result->hasErrors()) { ... }

**Key Dependencies**

- None (zero runtime dependencies). Dev: phpstan, pest.

**Scope Boundaries**

**In scope:** Attribute-driven validation, typed errors, nested objects,
conditional rules, groups, custom rules, caching. Framework-agnostic.

**Out of scope:** Form rendering, HTML generation, database-aware rules
(unique checks), client-side validation generation.

**Success Criteria**

- Benchmarks faster than Laravel validator for invalid input

- PHPStan level 9 clean

- Works with raw PHP, Laravel, Symfony, and Slim

- README includes benchmark table and migration examples