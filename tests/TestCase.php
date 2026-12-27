<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Gpu\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Gpu\Facades\Gpu;
use HiTechCloud\Laravel\Gpu\GpuServiceProvider;
use HiTechCloud\Gpu\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Gpu\GpuClient::class);
        Gpu::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, GpuServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudGpu' => Gpu::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-gpu.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-gpu.key', 'test_key');
    }
}
