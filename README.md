# semvergate

Experimental. A dependency-free way to ask "does 1.4.2 fit ^1.2?" in deploy scripts and plugin loaders, without pulling in a full package manager.

Status: experimental, written as a small learning project. The API may change; pin a version if you use it.

## Install

```
composer require gomyx/semvergate
```

Requires PHP 8.1 or newer. No other dependencies.

## Usage

```php
use SemverGate\Range;

Range::satisfies('1.4.2', '^1.2');            // true
Range::satisfies('2.5.0', '^1.2 || >=2.0 <3'); // true
```

## Tests

```
composer test
```

The test script exits non-zero on failure, so it can run in CI as is.

## License

MIT
