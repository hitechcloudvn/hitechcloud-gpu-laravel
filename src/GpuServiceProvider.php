<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Gpu;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Gpu\GpuClient;
use HiTechCloud\Gpu\HttpSender;

/** Registers the HiTechCloud Cloud GPU client, facade alias, commands. */
final class GpuServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-gpu';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-gpu.php';
    }

    protected function clientClass(): string
    {
        return GpuClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/gpu-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new GpuClient($options);
    }
}
