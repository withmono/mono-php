<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect account authentication operations.
 */
class Auth
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Exchange a bank token for a Mono account token.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function exchangeToken(array $params): array
    {
        return $this->transport->request('POST', '/v2/accounts/auth', [], $params);
    }

    /**
     * Initiate account linking for a new bank account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateAccountLinking(array $params): array
    {
        return $this->transport->request('POST', '/v2/accounts/initiate', [], $params);
    }

    /**
     * Reauthorise an existing linked bank account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function accountReauthorisation(array $params): array
    {
        return $this->transport->request('POST', '/v2/accounts/initiate', [], $params);
    }
}
