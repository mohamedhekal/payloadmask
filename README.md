# PayloadMask


[![CI](https://github.com/mohamedmohamedhekal/payloadmask/actions/workflows/tests.yml/badge.svg)](https://github.com/mohamedmohamedhekal/payloadmask/actions)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4.svg)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-11%2F12-FF2D20.svg)](https://laravel.com/)

**Search terms:** laravel, redaction, pii, logging, security, gdpr, pci, php, laravel-package, secrets, masking, privacy.


Recursive redaction of secrets and PII for Laravel logs, audits, and webhook payloads.

## Problem

Card numbers, passwords, and tokens leak into logs and stored webhook bodies. Manual `Arr::except` does not scale across nested payloads.

## Installation

```bash
composer require mohamedhekal/payloadmask
php artisan vendor:publish --tag=payloadmask-config
```

## Quick start

```php
use Hekal\PayloadMask\Facades\PayloadMask;

$safe = PayloadMask::mask([
    'user' => ['email' => 'a@b.com', 'password' => 'secret'],
    'authorization' => 'Bearer abc.def',
]);
```

When `payloadmask.logging.enabled` is true, a Monolog processor redacts context/extra/message on the default logger.

## Features

- Key-based redaction (case-insensitive)
- Dot-path redaction
- Regex value patterns
- Presets: `auth`, `pci`
- Max depth guard
- Facade + Monolog processor

## Testing

```bash
composer install
composer test
```

## License

MIT
