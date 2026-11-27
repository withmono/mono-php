<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect investment operations.
 */
class Investments
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch the assets of a linked account.
     *
     * @return array<string, mixed>
     */
    public function assets(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/assets');
    }

    /**
     * Fetch the earnings of a linked account.
     *
     * @return array<string, mixed>
     */
    public function earnings(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/earnings');
    }

    /**
     * Fetch the liabilities of a linked account.
     *
     * @return array<string, mixed>
     */
    public function liabilities(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/liabilities');
    }
}
