<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Cloud GPU for Laravel: Start and stop GPU services from Laravel jobs and admin screens"></p>

# HiTechCloud Cloud GPU for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Cloud GPU. It registers the PHP client `hitechcloud/gpu-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus a my.hitechcloud.vn token.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-gpu-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-gpu-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: Cloud GPU control; AI Factory instances; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-gpu-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/gpu-laravel)](https://packagist.org/packages/hitechcloud/gpu-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/gpu-sdk`](https://github.com/hitechcloudvn/hitechcloud-gpu-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/gpu-laravel) and is discovered automatically by Laravel:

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

Set `HITECHCLOUD_API_URL=ote` to use the OTE sandbox: reads return your real data, writes are simulated.

Other keys in `config/hitechcloud-gpu.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Gpu\GpuClient;
use HiTechCloud\Laravel\Gpu\Facades\Gpu;

$result = Gpu::client()->services->service();

// or inject the client
public function show(GpuClient $client) { return $client->services->service(); }
```

Errors are `HiTechCloud\Gpu\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `services` | 9 | List services; Service details; List service methods; Cancel Service |
| `cloudGpu` | 6 | Reboot VM; Stop VM; Start VM; Get firewall rules |
| `hiTechCloudAiFactory` | 36 | List Templates; Save Template; Get Provisioning Mode; Get JSON Examples |
| `shadeform` | 2 | Instance Status; Power Action |

Each group is a property of the client, for example `Gpu::client()->services`. `php artisan hitechcloud:gpu:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-gpu-sdk#readme).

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
