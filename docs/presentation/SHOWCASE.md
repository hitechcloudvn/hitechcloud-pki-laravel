<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Private PKI for Laravel"></p>

# HiTechCloud Private PKI for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Certificate chains and revocation data of your private CA in Laravel.

Download: [PowerPoint](hitechcloud-pki-laravel-en.pptx) · [PDF](hitechcloud-pki-laravel-en.pdf)

## One place for the API client

| Before | With this project |
| --- | --- |
| CRL files are refreshed by a separate cron script | A scheduled Laravel command downloads and stores them |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |

## What you get after composer require

<img src="images/features-en.png" alt="CA certificates; Chain file; Client from the container; One config file; Typed exceptions; Artisan commands">

## How the package fits in

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## The pieces and their jobs

| Part | What it does |
| --- | --- |
| hitechcloud/pki-laravel | This package: provider, facade, config file and commands |
| hitechcloud/pki-sdk | PHP client with 7 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-pki.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Get it running

1. Require the package with Composer and publish the config file
2. Run the ping command
3. Inject the client where you need it

```bash
composer require hitechcloud/pki-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pki-config

# .env needs nothing: the API is public

php artisan hitechcloud:pki:ping
php artisan hitechcloud:pki:endpoints
```

## Limits to plan for

- **Raw bytes in and out.** The SDK transports DER and PEM data; parsing it is up to your crypto library
- **Read only.** Issuing or revoking certificates happens in the portal
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-pki-laravel-en.pdf)
