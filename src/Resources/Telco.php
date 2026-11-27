<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Telco API operations.
 */
class Telco
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get the telco account balances for a user.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function telcoBalances(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/balances', $query);
    }

    /**
     * Get the details of a telco account.
     *
     * @return array<string, mixed>
     */
    public function telcoDetails(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id);
    }

    /**
     * Get the identity details for a telco account.
     *
     * @return array<string, mixed>
     */
    public function telcoIdentity(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/identity');
    }

    /**
     * Authenticate a telco account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function telcoLogin(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/telecom/auth', [], $params);
    }

    /**
     * Verify a telco OTP.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function telcoOtpVerification(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/telecom/verify', [], $params);
    }

    /**
     * Exchange a telco account token.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function telcoTokenExchange(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/accounts/auth', [], $params);
    }

    /**
     * Get the telco account transactions for a user.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function telcoTransactions(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/transactions', $query);
    }
}
