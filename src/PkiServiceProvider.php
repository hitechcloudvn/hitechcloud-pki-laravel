<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Pki\PkiClient;
use HiTechCloud\Pki\HttpSender;

/** Registers the HiTechCloud Private PKI — Public Repository client, facade alias, commands. */
final class PkiServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-pki';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-pki.php';
    }

    protected function clientClass(): string
    {
        return PkiClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/pki-laravel';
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

        return new PkiClient($options);
    }
}
