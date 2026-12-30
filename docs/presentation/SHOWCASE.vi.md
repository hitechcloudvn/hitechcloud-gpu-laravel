<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Cloud GPU cho Laravel"></p>

# Showcase: HiTechCloud Cloud GPU cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Bật tắt dịch vụ GPU từ job và trang quản trị Laravel.

Tải về: [PowerPoint](hitechcloud-gpu-laravel-vi.pptx) · [PDF](hitechcloud-gpu-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Có người phải bật GPU bằng tay trước mỗi lô xử lý | Job trong hàng đợi bật máy, chạy lô rồi tắt |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:gpu:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Điều khiển Cloud GPU; Instance AI Factory; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/gpu-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/gpu-sdk | Client PHP với 53 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-gpu.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/gpu-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-gpu-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:gpu:ping
php artisan hitechcloud:gpu:endpoints
```

## Trước khi triển khai

- **Tạo instance là tốn tiền.** Hãy thử trên OTE: thao tác ghi ở đó là mô phỏng, không tính phí
- **Xoá volume là mất dữ liệu.** Sao chép dữ liệu ra trước khi gọi các hàm xoá
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-gpu-laravel-vi.pdf)
