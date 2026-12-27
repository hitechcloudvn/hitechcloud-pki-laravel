<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Private PKI — Public Repository endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/{slug}/root.crt', 'repository->getRootCertificate()', 'public'],
        ['GET', '/{slug}/issuing.crt', 'repository->getIssuingCertificate()', 'public'],
        ['GET', '/{slug}/chain.pem', 'repository->getChainPem()', 'public'],
        ['GET', '/{slug}/root.crl', 'repository->getRootCrl()', 'public'],
        ['GET', '/{slug}/issuing.crl', 'repository->getIssuingCrl()', 'public'],
        ['POST', '/{slug}/ocsp', 'ocsp->ocspPost()', 'public'],
        ['GET', '/{slug}/ocsp/{request_b64}', 'ocsp->ocspGet()', 'public'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:pki:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Private PKI — Public Repository API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudPki::client()->...');

        return self::SUCCESS;
    }
}
