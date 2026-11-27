<?php

declare(strict_types=1);

namespace Mono\Resources\Connect;

use Mono\Http\Transport;

/**
 * Connect account operations.
 */
class Accounts
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get the balance of a linked account.
     *
     * @return array<string, mixed>
     */
    public function accountBalance(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/balance');
    }

    /**
     * Assess the credit worthiness of a linked account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function creditWorthiness(string $id, array $params): array
    {
        return $this->transport->request('POST', '/v2/accounts/'.$id.'/creditworthiness', [], $params);
    }

    /**
     * Retrieve the details of a linked account.
     *
     * @return array<string, mixed>
     */
    public function accountDetails(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id);
    }

    /**
     * List all linked accounts for a customer.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function getCustomerAccounts(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/accounts', $query);
    }

    /**
     * Retrieve the identity of a linked account.
     *
     * @return array<string, mixed>
     */
    public function accountIdentity(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/identity');
    }

    /**
     * Fetch the income of a linked account.
     *
     * @return array<string, mixed>
     */
    public function income(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/income');
    }

    /**
     * Fetch the income records of a linked account.
     *
     * @return array<string, mixed>
     */
    public function incomeRecords(string $id): array
    {
        return $this->transport->request('GET', '/v2/accounts/'.$id.'/income-records');
    }

    /**
     * Unlink a bank account from a customer.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function unlink(string $id, array $params): array
    {
        return $this->transport->request('POST', '/v2/accounts/'.$id.'/unlink', [], $params);
    }
}
