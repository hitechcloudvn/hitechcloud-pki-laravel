<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki\Tests;

use HiTechCloud\Laravel\Pki\Console\EndpointsCommand;
use HiTechCloud\Laravel\Pki\Facades\Pki;
use HiTechCloud\Pki\PkiClient;
use HiTechCloud\Pki\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(PkiClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-pki'));
        self::assertSame($client, Pki::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Pki::request('GET', '/anything');
        self::assertSame('/v1/anything', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Pki::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(7, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:pki:endpoints')
            ->expectsOutputToContain('/{slug}/root.crt')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:pki:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/pki-laravel')->assertExitCode(0);
    }
}
