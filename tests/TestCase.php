<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Pki\Facades\Pki;
use HiTechCloud\Laravel\Pki\PkiServiceProvider;
use HiTechCloud\Pki\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Pki\PkiClient::class);
        Pki::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, PkiServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudPki' => Pki::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-pki.base_url', 'https://api.example.test/v1');
    }
}
