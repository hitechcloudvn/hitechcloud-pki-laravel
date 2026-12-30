<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Private PKI for Laravel: Certificate chains and revocation data of your private CA in Laravel"></p>

# HiTechCloud Private PKI for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Private PKI. It registers the PHP client `hitechcloud/pki-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12; the API itself needs no key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-pki-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-pki-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What you get after composer require: CA certificates; Chain file; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-pki-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-pki-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/pki-laravel)](https://packagist.org/packages/hitechcloud/pki-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/pki-sdk`](https://github.com/hitechcloudvn/hitechcloud-pki-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/pki-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/pki-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pki-config
```

The service provider and the `HiTechCloudPki` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_PKI_URL` | API base URL (default `https://pki-repo.hitechcloud.vn`) |
| `HITECHCLOUD_PKI_TIMEOUT`, `HITECHCLOUD_PKI_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-pki.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Pki\PkiClient;
use HiTechCloud\Laravel\Pki\Facades\Pki;

$client = app(PkiClient::class);
```

Errors are `HiTechCloud\Pki\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `repository` | 5 | Root CA certificate; Issuing CA certificate; Issuing + root certificates; Root CRL |
| `ocsp` | 2 | OCSP request; OCSP GET with base64-encoded DER request |

Each group is a property of the client, for example `Pki::client()->repository`. `php artisan hitechcloud:pki:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-pki-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:pki:ping        # check configuration and connectivity
php artisan hitechcloud:pki:endpoints   # list the 7 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Pki\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
