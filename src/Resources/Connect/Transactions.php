<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect transaction operations.
 */
class Transactions
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch the credits of a linked account.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function credits(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/credits', $query);
    }

    /**
     * Fetch the debits of a linked account.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function debits(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/debits', $query);
    }

    /**
     * Fetch all transactions of a linked account.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function transactions(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/transactions', $query);
    }
}
