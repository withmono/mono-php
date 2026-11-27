<?php

declare(strict_types=1);

namespace Mono\Resources\Lookup;

use Mono\Http\Transport;

class Bvn
{
    public function __construct(private readonly Transport $transport) {}

    /**
     * Fetch BVN details.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function fetchBvnDetails(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn/details', [], $params);
    }

    /**
     * Fetch BVN details (legacy route; the API mapping lists both /v3/lookup/bvn and /v3/lookup/bvn/details under the same "Fetch BVN Details" operation — this is the legacy variant).
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function fetchBvnDetailsLegacy(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn', [], $params);
    }

    /**
     * Initiate a BVN lookup.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function initiateBvnLookup(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn/initiate', [], $params);
    }

    /**
     * Verify a BVN OTP.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function verifyBvnOtp(array $params = []): array
    {
        return $this->transport->request('POST', '/v3/lookup/bvn/verify', [], $params);
    }
}
