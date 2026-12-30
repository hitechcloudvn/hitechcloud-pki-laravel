<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Private PKI cho Laravel: Chuỗi chứng thư và dữ liệu thu hồi của CA riêng trong Laravel"></p>

# HiTechCloud Private PKI cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Private PKI. Gói đăng ký client PHP `hitechcloud/pki-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12; bản thân API không cần khoá.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-pki-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-pki-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Có gì sau lệnh composer require: Chứng thư CA; Tệp chuỗi; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-pki-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-pki-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/pki-laravel)](https://packagist.org/packages/hitechcloud/pki-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/pki-sdk`](https://github.com/hitechcloudvn/hitechcloud-pki-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/pki-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-pki.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Pki\PkiClient;
use HiTechCloud\Laravel\Pki\Facades\Pki;

$client = app(PkiClient::class);
```

Lỗi là lớp con của `HiTechCloud\Pki\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `repository` | 5 | Chứng thư CA gốc; Chứng thư CA phát hành; Chuỗi chứng thư phát hành + gốc; CRL của CA gốc |
| `ocsp` | 2 | Yêu cầu OCSP; OCSP GET với yêu cầu DER mã hoá base64/base64url |

Mỗi nhóm là một thuộc tính của client, ví dụ `Pki::client()->repository`. `php artisan hitechcloud:pki:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-pki-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Pki\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
