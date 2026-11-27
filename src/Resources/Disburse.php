<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Disburse (payout batch) API operations.
 *
 * Amounts are in minor currency units.
 */
class Disburse
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Add distributions to a disbursement batch.
     *
     * Amounts are in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function addDistributionsToBatch(string $batchId, array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/disburse/disbursements/'.$batchId.'/distributions', [], $params);
    }

    /**
     * Create an instant disbursement.
     *
     * Amounts are in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createInstantDisbursement(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/disburse/disbursements', [], $params);
    }

    /**
     * Create a scheduled disbursement.
     *
     * Amounts are in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createScheduledDisbursement(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/disburse/disbursements', [], $params);
    }

    /**
     * Create a disburse source account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createSourceAccount(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/disburse/source-accounts', [], $params);
    }

    /**
     * Delete a distribution from a disbursement batch.
     *
     * @return array<string, mixed>
     */
    public function deleteDistributionInBatch(string $batchId, string $distributionId): array
    {
        return $this->transport->request('DELETE', '/v3/payments/disburse/disbursements/'.$batchId.'/distributions/'.$distributionId);
    }

    /**
     * Fetch a disbursement batch.
     *
     * @return array<string, mixed>
     */
    public function fetchADisbursement(string $batchId): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/disbursements/'.$batchId);
    }

    /**
     * Fetch a single distribution from a disbursement batch.
     *
     * @return array<string, mixed>
     */
    public function fetchASingleDistribution(string $batchId, string $distributionId): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/disbursements/'.$batchId.'/distributions/'.$distributionId);
    }

    /**
     * Fetch all disbursement batches.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllDisbursements(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/disbursements', $query);
    }

    /**
     * Fetch all distributions in a disbursement batch.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllDistributionsInBatch(string $batchId, array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/disbursements/'.$batchId.'/distributions', $query);
    }

    /**
     * Fetch all disburse source accounts.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllSourceAccounts(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/source-accounts', $query);
    }

    /**
     * Fetch a disburse source account.
     *
     * @return array<string, mixed>
     */
    public function fetchSourceAccount(string $accountId): array
    {
        return $this->transport->request('GET', '/v3/payments/disburse/source-accounts/'.$accountId);
    }

    /**
     * Transition a disbursement batch to a new status.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function transitionDisbursement(string $batchId, array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/disburse/disbursements/'.$batchId.'/transition', [], $params);
    }

    /**
     * Update a distribution in a disbursement batch.
     *
     * Amounts are in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function updateDistributionInBatch(string $batchId, string $distributionId, array $params = []): array
    {
        return $this->transport->request('PATCH', '/v3/payments/disburse/disbursements/'.$batchId.'/distributions/'.$distributionId, [], $params);
    }

    /**
     * Update the status of a disburse source account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function updateSourceAccount(string $accountId, array $params = []): array
    {
        return $this->transport->request('PUT', '/v3/payments/disburse/source-accounts/'.$accountId.'/status', [], $params);
    }
}
