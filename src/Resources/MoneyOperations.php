<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Money operations (payouts and refunds) API operations.
 *
 * Amounts are in minor currency units.
 */
class MoneyOperations
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Create a payout sub-account.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createASubaccount(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/payments/payout/sub-account', [], $params);
    }

    /**
     * Fetch all payout sub-accounts.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllSubaccounts(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/payments/payout/sub-accounts', $query);
    }

    /**
     * Fetch all payouts.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function payouts(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/payments/payouts', $query);
    }

    /**
     * Fetch the transactions of a payout.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function payoutTransactions(string $payout, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/payments/payout/'.$payout.'/transactions', $query);
    }

    /**
     * Initiate a refund.
     *
     * The amount is in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function refund(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/payments/refund', [], $params);
    }
}
