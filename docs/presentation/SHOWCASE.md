<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Cloud GPU for Laravel"></p>

# HiTechCloud Cloud GPU for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Start and stop GPU services from Laravel jobs and admin screens.

Download: [PowerPoint](hitechcloud-gpu-laravel-en.pptx) · [PDF](hitechcloud-gpu-laravel-en.pdf)

## From loose scripts into the application

| Before | With this project |
| --- | --- |
| Someone starts the GPU by hand before each batch | A queued job starts it, runs the batch and stops it again |
| Nobody knows if the settings on the new server are right | hitechcloud:gpu:ping checks configuration and connection |
| Tests call the real API or are skipped | Bind your own HttpSender and the client runs without a network |

## Laravel pieces around the PHP client

<img src="images/features-en.png" alt="Cloud GPU control; AI Factory instances; Client from the container; One config file; Typed exceptions; Artisan commands">

## Four steps to a working client

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## What is installed

| Part | What it does |
| --- | --- |
| hitechcloud/gpu-laravel | This package: provider, facade, config file and commands |
| hitechcloud/gpu-sdk | PHP client with 53 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-gpu.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Set it up

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/gpu-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-gpu-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:gpu:ping
php artisan hitechcloud:gpu:endpoints
```

## Before you deploy

- **Creating instances costs money.** Use OTE for tests: writes there are simulated and not billed
- **Deleting a volume is final.** Copy the data off before you call the delete methods
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-gpu-laravel-en.pdf)
