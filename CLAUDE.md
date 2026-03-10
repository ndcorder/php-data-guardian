# php-data-guardian — Project Conventions

## Coding Style

- PHP 8.2+ features: readonly classes, enums, named arguments, attributes
- PSR-12 coding standard
- Strict types declared in every file: `declare(strict_types=1);`
- Final classes by default unless extension is explicitly needed
- Readonly properties preferred over mutable state
- No runtime dependencies — zero coupling to frameworks

## Namespace

- Root: `DataGuardian\`
- Source: `src/`
- Tests: `tests/` with namespace `DataGuardian\Tests\`

## Commit Format

- Conventional commits: `type: description`
- Types: `feat`, `fix`, `refactor`, `test`, `docs`, `chore`
- Lowercase, imperative mood, no period at end

## Test Patterns

- Testing framework: Pest v3
- Unit tests in `tests/Unit/`, integration tests in `tests/Integration/`
- Test file naming: `*Test.php`
- One assertion focus per test, descriptive `it('...')` labels
- Run: `./vendor/bin/pest`

## Static Analysis

- PHPStan level 9
- Config: `phpstan.neon`
- Run: `./vendor/bin/phpstan analyse`

## Architecture

- Attributes define validation rules on class properties
- Rules are stateless and implement `RuleInterface`
- Validation plans are built via reflection and cached
- Errors are typed objects with structured paths
- Validator is the main entry point
