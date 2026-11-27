<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * Direct debit (mandate) API operations.
 *
 * Amounts are in minor currency units.
 */
class DirectDebit
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch the balance of a mandate's linked account.
     *
     * @return array<string, mixed>
     */
    public function balanceInquiry(string $id): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/'.$id.'/balance-inquiry');
    }

    /**
     * Debit a mandate's linked account.
     *
     * The amount is in minor currency units.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function debitAccount(string $id, array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/mandates/'.$id.'/debit', [], $params);
    }

    /**
     * Retrieve all debit transactions across mandates.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function retrieveAllDebits(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/debits', $query);
    }

    /**
     * Retrieve a single debit transaction for a mandate.
     *
     * @return array<string, mixed>
     */
    public function retrieveADebit(string $id, string $reference): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/'.$id.'/debits/'.$reference);
    }

    /**
     * Fetch all debit transactions for a mandate.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function fetchAllDebitsForAMandate(string $id, array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/'.$id.'/debits', $query);
    }

    /**
     * Cancel a mandate.
     *
     * @return array<string, mixed>
     */
    public function cancelAMandate(string $id): array
    {
        return $this->transport->request('PATCH', '/v3/payments/mandates/'.$id.'/cancel');
    }

    /**
     * Create a mandate.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function createAMandate(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/mandates', [], $params);
    }

    /**
     * Get all mandates.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function getAllMandates(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates', $query);
    }

    /**
     * Get the list of supported banks.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function getBanks(array $query = []): array
    {
        return $this->transport->request('GET', '/v3/banks/list', $query);
    }

    /**
     * Initiate mandate authorisation (signed mandate flow).
     *
     * Distinct from Payments::initiateOnetimePayment, which targets the same
     * route for one-time payments.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateMandateAuthorisation(array $params = []): array
    {
        return $this->transport->request('POST', '/v2/payments/initiate', [], $params);
    }

    /**
     * Pause a mandate.
     *
     * @return array<string, mixed>
     */
    public function pauseAMandate(string $id): array
    {
        return $this->transport->request('PATCH', '/v3/payments/mandates/'.$id.'/pause');
    }

    /**
     * Reinstate a paused mandate.
     *
     * @return array<string, mixed>
     */
    public function reinstateAMandate(string $id): array
    {
        return $this->transport->request('PATCH', '/v3/payments/mandates/'.$id.'/reinstate');
    }

    /**
     * Retrieve a mandate.
     *
     * @return array<string, mixed>
     */
    public function retrieveAMandate(string $id): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/'.$id);
    }

    /**
     * Retrieve a mandate via its reference.
     *
     * @return array<string, mixed>
     */
    public function retrieveAMandateViaReference(string $id, string $reference): array
    {
        return $this->transport->request('GET', '/v3/payments/mandates/'.$id, [
            'reference' => $reference,
        ]);
    }

    /**
     * Create a mandate (signed mandate API reference, deprecated).
     *
     * @deprecated Use createAMandate() instead.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function signedMandateApiReferenceDeprecated(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/payments/mandates', [], $params);
    }

    /**
     * Toggle the partial sweep setting of a mandate.
     *
     * @return array<string, mixed>
     */
    public function togglePartialSweep(string $id): array
    {
        return $this->transport->request('PATCH', '/v3/payments/mandates/'.$id.'/partial-sweep/toggle');
    }
}
