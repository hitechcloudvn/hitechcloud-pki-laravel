# HiTechCloud Private PKI — Public Repository cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud Private PKI — Public Repository](https://github.com/hitechcloudvn/hitechcloud-pki-sdk) (`hitechcloud/pki-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudPki` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_PKI_URL` | Địa chỉ API (mặc định `https://pki-repo.hitechcloud.vn`) |
| `HITECHCLOUD_PKI_TIMEOUT`, `HITECHCLOUD_PKI_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Pki\Facades\Pki;

$client = Pki::client();
```

Lỗi là lớp con của `HiTechCloud\Pki\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:pki:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:pki:endpoints   # liệt kê 7 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
