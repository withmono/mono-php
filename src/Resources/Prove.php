<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Prove API operations.
 */
class Prove
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Blacklist a customer from data sharing.
     *
     * @param  array<string, mixed>  $params
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function blacklistCustomer(array $params = [], array $query = []): array
    {
        if (isset($params['output']) && is_string($params['output']) && ! isset($query['output'])) {
            $query['output'] = $params['output'];
            unset($params['output']);
        }

        return $this->transport->request('POST', '/v1/prove/customers/blacklist', $query, $params);
    }

    /**
     * Fetch all shared customer details.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllSharedCustomersDetails(array $query = []): array
    {
        return $this->transport->request('GET', '/v1/prove/customers', $query);
    }

    /**
     * Fetch a shared customer's details by reference.
     *
     * @return array<string, mixed>
     */
    public function fetchCustomerDetails(string $reference): array
    {
        return $this->transport->request('GET', '/v1/prove/customers/'.$reference);
    }

    /**
     * Initiate a Prove data-sharing request.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateProve(array $params = []): array
    {
        return $this->transport->request('POST', '/v1/prove/initiate', [], $params);
    }

    /**
     * Revoke a customer's data access.
     *
     * @return array<string, mixed>
     */
    public function revokeDataAccess(string $reference): array
    {
        return $this->transport->request('DELETE', '/v1/prove/customers/'.$reference);
    }

    /**
     * Whitelist a customer for data sharing.
     *
     * @param  array<string, mixed>  $params
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function whitelistCustomer(array $params = [], array $query = []): array
    {
        if (isset($params['output']) && is_string($params['output']) && ! isset($query['output'])) {
            $query['output'] = $params['output'];
            unset($params['output']);
        }

        return $this->transport->request('POST', '/v1/prove/customers/whitelist', $query, $params);
    }
}
