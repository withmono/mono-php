<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Payments API operations.
 *
 * Amounts are in minor currency units.
 */
class Payments
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch all payment transactions.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllPayments(array $query = []): array
    {
        return $this->transport->request('GET', '/v2/payments/transactions', $query);
    }

    /**
     * Initiate a one-time payment.
     *
     * This is a mutating payment operation and is never retried
     * automatically.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateOnetimePayment(array $params): array
    {
        return $this->transport->request('POST', '/v2/payments/initiate', [], $params);
    }

    /**
     * Verify the status of a payment by reference.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function verifyPaymentStatus(string $reference, array $query = []): array
    {
        return $this->transport->request('GET', '/v2/payments/verify/'.$reference, $query);
    }
}
