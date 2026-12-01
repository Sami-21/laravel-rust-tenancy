<?php

declare(strict_types=1);

namespace LaravelRustTenancy\Tests;

use LaravelRustTenancy\TenancyServiceProvider;
use Orchestra\Testbench\TestCase;

final class PackageDiscoveryTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [TenancyServiceProvider::class];
    }

    public function test_the_provider_is_registered(): void
    {
        self::assertInstanceOf(
            TenancyServiceProvider::class,
            $this->app->getProvider(TenancyServiceProvider::class),
        );
    }

    public function test_composer_declares_the_provider_for_laravel_discovery(): void
    {
        $manifest = json_decode(
            file_get_contents(dirname(__DIR__).'/composer.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        self::assertContains(TenancyServiceProvider::class, $manifest['extra']['laravel']['providers']);
    }
}
