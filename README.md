# php-pathhelper

Cross-platform path helpers for PHP 8.4+.

This package provides a tiny, dependency-free utility surface for normalizing,
comparing, and resolving path-like strings across Unix and Windows.

## Installation

```bash
composer require carmelosantana/php-pathhelper
```

## API

- `PathHelper::trimTrailingSlash(string): string`
- `PathHelper::normalizeForComparison(string): string`
- `PathHelper::isAbsolutePath(string): bool`
- `PathHelper::isWithinBasePath(string, string): bool`
- `PathHelper::fileUrlToPath(string): ?string`

## Development

```bash
composer install
composer test
composer analyse
```

## License

MIT