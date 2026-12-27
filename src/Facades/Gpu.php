<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Gpu\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Gpu\GpuClient.
 *
 * @property-read \HiTechCloud\Gpu\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Gpu\Resources\CloudGpuResource $cloudGpu
 * @property-read \HiTechCloud\Gpu\Resources\HiTechCloudAiFactoryResource $hiTechCloudAiFactory
 * @property-read \HiTechCloud\Gpu\Resources\ShadeformResource $shadeform
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Gpu\GpuClient
 */
final class Gpu extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-gpu';
    }

    /** The underlying client, for resource access: Gpu::client()->services->... */
    public static function client(): \HiTechCloud\Gpu\GpuClient
    {
        /** @var \HiTechCloud\Gpu\GpuClient */
        return static::getFacadeRoot();
    }
}
