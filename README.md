# php-data-guardian

**Attribute-driven validation for modern PHP — fast, typed, framework-agnostic.**

[![PHP 8.2+](https://img.shields.io/badge/php-8.2%2B-blue)](https://php.net)
[![License: MIT](https://img.shields.io/badge/license-MIT-green)](LICENSE)
[![PHPStan Level 9](https://img.shields.io/badge/phpstan-level%209-brightgreen)](phpstan.neon)

## Why?

PHP validation is fragmented. Laravel's validator is slow for invalid data. Using validation outside a framework means combining 3+ libraries. No modern library combines PHP 8.2+ features (readonly classes, enums, attributes) with type safety and zero dependencies.

**data-guardian** solves this: declare rules as attributes, get typed errors, validate nested objects — all framework-agnostic with zero runtime dependencies.

## Installation

```bash
composer require kexxt/data-guardian
```

Requires PHP 8.2 or later.

## Quick Start

```php
use DataGuardian\Attribute\NotBlank;
use DataGuardian\Attribute\Email;
use DataGuardian\Attribute\Range;
use DataGuardian\Attribute\Length;
use DataGuardian\Validator\Validator;

class CreateUserRequest
{
    public function __construct(
        #[NotBlank]
        #[Length(min: 2, max: 50)]
        public readonly string $name,

        #[NotBlank]
        #[Email]
        public readonly string $email,

        #[Range(min: 18, max: 120)]
        public readonly int $age,
    ) {}
}

$validator = new Validator();
$dto = new CreateUserRequest(name: '', email: 'invalid', age: 10);
$result = $validator->validate($dto);

if ($result->hasErrors()) {
    // Typed error objects
    foreach ($result->getErrors() as $error) {
        echo "$error->propertyPath: $error->message\n";
    }

    // Or serialize to JSON
    echo $result->toJson(JSON_PRETTY_PRINT);
}
```

Output:
```
name: This value must not be blank.
email: This value is not a valid email address.
age: This value should be 18 or more.
```

## Built-in Rules

| Attribute | Description |
|-|-|
| `#[NotBlank]` | Value must not be null, empty string, or whitespace |
| `#[NotNull]` | Value must not be null |
| `#[Email]` | Valid email address (via `filter_var`) |
| `#[Length(min, max)]` | String length bounds |
| `#[Range(min, max)]` | Numeric range bounds |
| `#[Pattern(regex)]` | Value must match regex pattern |
| `#[Type(type)]` | Value must be of given type (int, string, class, etc.) |

All rules accept an optional `message` parameter for custom error messages and a `groups` parameter for validation groups.

## Nested Validation

Use `#[Valid]` to recursively validate nested objects and collections:

```php
use DataGuardian\Attribute\Valid;
use DataGuardian\Attribute\NotBlank;

class Address
{
    public function __construct(
        #[NotBlank]
        public readonly string $street,

        #[NotBlank]
        #[Pattern(regex: '/^\d{5}$/')]
        public readonly string $zipCode,
    ) {}
}

class Order
{
    public function __construct(
        #[NotBlank]
        public readonly string $orderId,

        #[Valid]
        public readonly Address $billingAddress,

        /** @var list<Address> */
        #[Valid]
        public readonly array $shippingAddresses,
    ) {}
}
```

Errors use dot-notation paths: `billingAddress.street`, `shippingAddresses[0].zipCode`.

## Conditional Rules

```php
use DataGuardian\Attribute\RequiredIf;
use DataGuardian\Attribute\When;

class Registration
{
    public function __construct(
        #[NotBlank]
        public readonly string $type,

        // Required only when type is 'business'
        #[RequiredIf(field: 'type', value: 'business')]
        public readonly string $companyName,

        // Required when the callback method returns true
        #[When(callback: 'isAdmin')]
        public readonly string $adminCode,
    ) {}

    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }
}
```

## Validation Groups

Apply different rule sets for create vs. update scenarios:

```php
class UserRequest
{
    public function __construct(
        #[NotBlank] // Default group — always validated
        public readonly string $name,

        #[NotBlank(groups: ['create'])]
        #[Email(groups: ['create'])]
        public readonly string $email,

        #[NotBlank(groups: ['update'])]
        public readonly string $id,
    ) {}
}

$validator = new Validator();

// Only validates 'name' (default group)
$validator->validate($dto);

// Validates 'name' + 'email'
$validator->validate($dto, groups: ['default', 'create']);

// Validates 'email' only
$validator->validate($dto, groups: ['create']);
```

## Custom Rules

Create custom rules by extending `AbstractRule` and adding the `#[Attribute]` declaration:

```php
use Attribute;
use DataGuardian\Rule\AbstractRule;

#[Attribute(Attribute::TARGET_PROPERTY)]
class Uppercase extends AbstractRule
{
    public function __construct(
        public readonly string $message = 'This value must be uppercase.',
        array $groups = [],
    ) {
        $this->groups = $groups;
    }

    public function validate(mixed $value, object $object): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_string($value) || $value !== strtoupper($value)) {
            return $this->message;
        }

        return null;
    }
}

// Use it like any built-in rule
class ProductCode
{
    public function __construct(
        #[NotBlank]
        #[Uppercase]
        public readonly string $code,
    ) {}
}
```

## Caching

Validation plans are cached in memory by default. For production, use the file cache:

```php
use DataGuardian\Cache\FileCache;
use DataGuardian\Validator\Validator;

$validator = new Validator(
    cache: new FileCache('/tmp/data-guardian-cache'),
);
```

Or implement `DataGuardian\Cache\CacheInterface` for custom cache backends (Redis, APCu, etc.).

## Error API

```php
$result = $validator->validate($dto);

$result->hasErrors();       // bool
$result->getErrors();       // list<ValidationError>
$result->toArray();         // Serializable array
$result->toJson();          // JSON string
$result->toJson(JSON_PRETTY_PRINT);

// Each ValidationError has:
$error->propertyPath;   // "addresses[0].zipCode"
$error->message;        // "This value must not be blank."
$error->rule;           // "NotBlank"
$error->parameters;     // ["min" => 5]
$error->invalidValue;   // the actual failing value
```

## Framework Integration

data-guardian works with any PHP framework. No adapters needed — just instantiate and validate:

```php
// Laravel controller
public function store(Request $request): JsonResponse
{
    $dto = new CreateUserRequest(...$request->all());
    $result = (new Validator())->validate($dto);

    if ($result->hasErrors()) {
        return response()->json(['errors' => $result->toArray()], 422);
    }

    // ...
}

// Symfony controller
public function create(Request $request): JsonResponse
{
    $dto = new CreateUserRequest(...$request->toArray());
    $result = (new Validator())->validate($dto);

    if ($result->hasErrors()) {
        return new JsonResponse(['errors' => $result->toArray()], 422);
    }

    // ...
}

// Slim / raw PHP
$data = json_decode(file_get_contents('php://input'), true);
$dto = new CreateUserRequest(...$data);
$result = (new Validator())->validate($dto);
```

## Development

```bash
# Run tests
./vendor/bin/pest

# Run static analysis (level 9)
./vendor/bin/phpstan analyse

# Run code formatter
./vendor/bin/php-cs-fixer fix
```

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/my-feature`
3. Write tests for your changes
4. Ensure all tests pass: `./vendor/bin/pest`
5. Ensure PHPStan passes: `./vendor/bin/phpstan analyse`
6. Commit with conventional commits: `feat: add new rule`
7. Open a pull request

## License

MIT — see [LICENSE](LICENSE) for details.
