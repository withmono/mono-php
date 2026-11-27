<?php

declare(strict_types=1);

namespace Mono\Resources;

use Mono\Http\Transport;

/**
 * WhatsApp Payments API operations.
 */
class WhatsAppPayments
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Get all linked beneficiaries.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function getAllBeneficiaries(array $query = []): array
    {
        return $this->transport->request('GET', '/owo/v1/beneficiaries', $query);
    }

    /**
     * Get a beneficiary by ID.
     *
     * @return array<string, mixed>
     */
    public function getBeneficiary(string $id): array
    {
        return $this->transport->request('GET', '/owo/v1/beneficiaries/'.$id);
    }

    /**
     * Link a beneficiary.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function link(array $params = []): array
    {
        return $this->transport->request('POST', '/owo/v1/beneficiaries/link', [], $params);
    }

    /**
     * Unlink a beneficiary.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function unlink(array $params = []): array
    {
        return $this->transport->request('POST', '/owo/v1/beneficiaries/unlink', [], $params);
    }

    /**
     * Get all fund requests.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function allFundRequests(array $query = []): array
    {
        return $this->transport->request('GET', '/owo/v1/fund-requests', $query);
    }

    /**
     * Get a fund request by ID.
     *
     * @return array<string, mixed>
     */
    public function getFundingRequestById(string $id): array
    {
        return $this->transport->request('GET', '/owo/v1/fund-requests/'.$id);
    }

    /**
     * Initiate a one-time fund request.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateOneTimeFundRequest(array $params = []): array
    {
        return $this->transport->request('POST', '/owo/v1/fund-requests', [], $params);
    }

    /**
     * Initiate a recurring fund request.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateRecurringFundRequest(array $params = []): array
    {
        return $this->transport->request('POST', '/owo/v1/fund-requests', [], $params);
    }

    /**
     * Get all payments for a fund request.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function allFundRequestPayments(string $fundRequestId, array $query = []): array
    {
        return $this->transport->request('GET', '/owo/v1/fund-requests/'.$fundRequestId.'/payments', $query);
    }

    /**
     * Get a specific payment detail for a fund request.
     *
     * @return array<string, mixed>
     */
    public function getASpecificPaymentDetail(string $fundRequestId, string $paymentId): array
    {
        return $this->transport->request('GET', '/owo/v1/fund-requests/'.$fundRequestId.'/payments/'.$paymentId);
    }

    /**
     * Check a user's WhatsApp Payments status.
     *
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    public function checkUserStatus(array $query = []): array
    {
        return $this->transport->request('GET', '/owo/v1/users/status', $query);
    }
}
