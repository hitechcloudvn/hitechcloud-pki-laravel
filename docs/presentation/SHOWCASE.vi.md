<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Private PKI cho Laravel"></p>

# Showcase: HiTechCloud Private PKI cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Chuỗi chứng thư và dữ liệu thu hồi của CA riêng trong Laravel.

Tải về: [PowerPoint](hitechcloud-pki-laravel-vi.pptx) · [PDF](hitechcloud-pki-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Tệp CRL được tải bằng một script cron riêng | Lệnh theo lịch của Laravel tải về và lưu lại |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="Chứng thư CA; Tệp chuỗi; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/pki-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/pki-sdk | Client PHP với 7 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-pki.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Chạy lệnh ping
3. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/pki-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-pki-config

# .env needs nothing: the API is public

php artisan hitechcloud:pki:ping
php artisan hitechcloud:pki:endpoints
```

## Giới hạn cần tính trước

- **Chỉ truyền dữ liệu thô.** SDK chuyển dữ liệu DER, PEM; việc phân tích do thư viện mật mã của bạn đảm nhận
- **Chỉ đọc.** Cấp và thu hồi chứng thư thực hiện trong cổng quản lý
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-pki-laravel-vi.pdf)
