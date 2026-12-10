<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect partner operations (bank-partner account linking).
 */
class Partners
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Commit a partner account linking session.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function commitSession(array $params): array
    {
        return $this->transport->request('POST', '/v2/connect/commit', [], $params);
    }

    /**
     * Create a partner account linking session.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createAccountLinkingSession(array $params): array
    {
        return $this->transport->request('POST', '/v2/connect/session', [], $params);
    }

    /**
     * Authenticate a partner (bank) user.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function login(array $params): array
    {
        return $this->transport->request('POST', '/v2/connect/login', [], $params);
    }

    /**
     * Reauthenticate a partner (bank) user.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function reauthLogin(array $params): array
    {
        return $this->transport->request('POST', '/v2/connect/reauth/login', [], $params);
    }

    /**
     * Create a partner reauthorisation session.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function reauthSession(array $params): array
    {
        return $this->transport->request('POST', '/v2/connect/reauth/session', [], $params);
    }

    /**
     * Retrieve sandbox credentials for a partner integration.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function retrieveSandboxCredentials(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/connect/sandbox', [], $params === [] ? null : $params);
    }
}
