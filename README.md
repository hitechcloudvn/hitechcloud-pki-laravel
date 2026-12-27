# HiTechCloud Private PKI — Public Repository for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Private PKI — Public Repository PHP SDK](https://github.com/hitechcloudvn/hitechcloud-pki-sdk) (`hitechcloud/pki-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-pki-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-pki-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Pki\PkiClient;
use HiTechCloud\Laravel\Pki\Facades\Pki;

$client = app(PkiClient::class);
```

Errors are `HiTechCloud\Pki\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
