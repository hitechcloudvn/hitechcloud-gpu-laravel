<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Cloud GPU cho Laravel: Bật tắt dịch vụ GPU từ job và trang quản trị Laravel"></p>

# HiTechCloud Cloud GPU cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Cloud GPU. Gói đăng ký client PHP `hitechcloud/gpu-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng token my.hitechcloud.vn.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-gpu-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-gpu-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Điều khiển Cloud GPU; Instance AI Factory; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/gpu-laravel)](https://packagist.org/packages/hitechcloud/gpu-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/gpu-sdk`](https://github.com/hitechcloudvn/hitechcloud-gpu-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/gpu-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/gpu-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-gpu-config
```

Service provider và facade `HiTechCloudGpu` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_API_URL` | Địa chỉ API (mặc định `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | Khoá API |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Đặt `HITECHCLOUD_API_URL=ote` để dùng sandbox OTE: đọc trả dữ liệu thật của bạn, ghi chỉ là mô phỏng.

Các mục khác trong `config/hitechcloud-gpu.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Gpu\GpuClient;
use HiTechCloud\Laravel\Gpu\Facades\Gpu;

$result = Gpu::client()->services->service();

// hoặc inject client
public function show(GpuClient $client) { return $client->services->service(); }
```

Lỗi là lớp con của `HiTechCloud\Gpu\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `services` | 9 | Liệt kê dịch vụ; Chi tiết dịch vụ; Liệt kê thao tác mà dịch vụ hỗ trợ; Huỷ dịch vụ |
| `cloudGpu` | 6 | Khởi động lại máy ảo; Dừng máy ảo; Bật máy ảo; Xem luật tường lửa |
| `hiTechCloudAiFactory` | 36 | Liệt kê template; Lưu template; Xem chế độ cấp phát; Xem ví dụ JSON |
| `shadeform` | 2 | Trạng thái instance; Thao tác nguồn |

Mỗi nhóm là một thuộc tính của client, ví dụ `Gpu::client()->services`. `php artisan hitechcloud:gpu:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-gpu-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:gpu:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:gpu:endpoints   # liệt kê 53 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Gpu\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
