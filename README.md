# HiTechCloud Cloud GPU for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Cloud GPU PHP SDK](https://github.com/hitechcloudvn/hitechcloud-gpu-sdk) (`hitechcloud/gpu-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-gpu-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-gpu-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/gpu-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-gpu-config
```

The service provider and the `HiTechCloudGpu` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_API_URL` | API base URL (default `https://api.hitechcloud.vn/api`) |
| `HITECHCLOUD_TOKEN` | API key |
| `HITECHCLOUD_TIMEOUT`, `HITECHCLOUD_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Gpu\GpuClient;
use HiTechCloud\Laravel\Gpu\Facades\Gpu;

$result = Gpu::client()->services->service();

// or inject the client
public function show(GpuClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\Gpu\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:gpu:ping        # check configuration and connectivity
php artisan hitechcloud:gpu:endpoints   # list the 53 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Gpu\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
