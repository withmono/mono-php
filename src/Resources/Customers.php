<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Customer API operations.
 */
class Customers
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Create a business customer.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createACustomerBusiness(array $params): array
    {
        return $this->transport->request('POST', '/v2/customers', [], $params);
    }

    /**
     * Create an individual customer.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createACustomerIndividual(array $params): array
    {
        return $this->transport->request('POST', '/v2/customers', [], $params);
    }

    /**
     * Delete a customer.
     *
     * @return array<string, mixed>
     */
    public function deleteACustomer(string $id): array
    {
        return $this->transport->request('DELETE', '/v2/customers/'.$id);
    }

    /**
     * Fetch all linked accounts.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllLinkedAccounts(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts', $query);
    }

    /**
     * Get all transactions for a customer.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function getAllCustomerTransactions(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/customers/'.$id.'/transactions', $query);
    }

    /**
     * List all customers.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function listAllCustomers(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/customers', $query);
    }

    /**
     * Retrieve a customer.
     *
     * @return array<string, mixed>
     */
    public function retrieveACustomer(string $id): array
    {
        return $this->transport->request('GET', '/v2/customers/'.$id);
    }

    /**
     * Update a customer.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function updateACustomer(string $id, array $params): array
    {
        return $this->transport->request('PATCH', '/v2/customers/'.$id, [], $params);
    }
}
