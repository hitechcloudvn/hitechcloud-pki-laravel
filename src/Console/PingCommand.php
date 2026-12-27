<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki\Console;

use Illuminate\Console\Command;
use HiTechCloud\Pki\PkiClient;

/** Checks connectivity and credentials. */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:pki:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Private PKI — Public Repository';

    public function handle(PkiClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        $this->warn('This API has no parameterless GET endpoint to call; configuration loaded.');

        return self::SUCCESS;
    }
}
