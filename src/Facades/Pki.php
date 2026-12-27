<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pki\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Pki\PkiClient.
 *
 * @property-read \HiTechCloud\Pki\Resources\RepositoryResource $repository
 * @property-read \HiTechCloud\Pki\Resources\OcspResource $ocsp
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Pki\PkiClient
 */
final class Pki extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-pki';
    }

    /** The underlying client, for resource access: Pki::client()->repository->... */
    public static function client(): \HiTechCloud\Pki\PkiClient
    {
        /** @var \HiTechCloud\Pki\PkiClient */
        return static::getFacadeRoot();
    }
}
